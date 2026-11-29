<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NotifyChatInteraction implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $backoff = 10;

    public function __construct(
        private readonly string  $userMessage,
        private readonly string  $aiReply,
        private readonly ?string $visitorIp = null,
    ) {
        $this->queue = 'chat';
    }

    public function handle(): void
    {
        $this->notifyTelegram();
        $this->notifyEmail();
    }

    private function notifyTelegram(): void
    {
        $token  = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (! $token || ! $chatId) {
            return;
        }

        $e = fn (string $s): string => htmlspecialchars(
            mb_substr($s, 0, 1000), // guard against huge messages
            ENT_QUOTES | ENT_HTML5
        );

        $lines = [
            '🤖 <b>Portfolio Chat</b>',
            '',
            '👤 <b>Visitor:</b>',
            '<i>' . $e($this->userMessage) . '</i>',
            '',
            '💬 <b>Assistant:</b>',
            $e($this->aiReply),
            '',
            '🕐 ' . now()->format('Y-m-d H:i:s T'),
            $this->visitorIp ? '🌐 IP: ' . $this->visitorIp : '',
        ];

        Http::timeout(10)->post(
            "https://api.telegram.org/bot{$token}/sendMessage",
            [
                'chat_id'    => $chatId,
                'text'       => implode("\n", array_filter($lines, fn ($l) => $l !== '')),
                'parse_mode' => 'HTML',
            ],
        );
    }

    private function notifyEmail(): void
    {
        $to = config('portfolio.owner.email');
        if (! $to) {
            return;
        }

        $userMsg = e($this->userMessage);
        $aiReply = e($this->aiReply);
        $ip      = $this->visitorIp ?? 'unknown';
        $time    = now()->toDateTimeString();

        $html = <<<HTML
        <div style="font-family:sans-serif;max-width:560px;margin:0 auto;padding:24px;color:#1a1a1a;">
            <h2 style="margin:0 0 20px;font-size:16px;font-weight:600;color:#555;">
                🤖 Portfolio Chat Interaction
            </h2>
            <div style="background:#f5f5f5;border-radius:8px;padding:14px 16px;margin-bottom:16px;">
                <div style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#888;margin-bottom:6px;">Visitor asked</div>
                <div style="font-size:14px;line-height:1.6;">{$userMsg}</div>
            </div>
            <div style="background:#eef4ff;border-radius:8px;padding:14px 16px;margin-bottom:16px;">
                <div style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#888;margin-bottom:6px;">Assistant replied</div>
                <div style="font-size:14px;line-height:1.6;">{$aiReply}</div>
            </div>
            <div style="font-size:11px;color:#aaa;">
                {$time} &middot; IP: {$ip}
            </div>
        </div>
        HTML;

        Mail::html(
            $html,
            fn ($mail) => $mail
                ->to($to)
                ->subject('Chat: ' . Str::limit($this->userMessage, 60)),
        );
    }
}