<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class NotifyContactSubmission implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $backoff = 10;

    public function __construct(
        private readonly string $name,
        private readonly string $email,
        private readonly string $subject,
        private readonly string $message,
    ) {
        $this->queue = 'notifications';
    }

    public function handle(): void
    {
        $this->notifyEmail();
        $this->notifyTelegram();
    }

    private function notifyEmail(): void
    {
        $to = config('portfolio.owner.email');
        if (! $to) {
            return;
        }

        $name    = e($this->name);
        $email   = e($this->email);
        $subject = e($this->subject);
        $body    = nl2br(e($this->message));
        $time    = now()->toDateTimeString();

        $html = <<<HTML
        <div style="font-family:sans-serif;max-width:560px;margin:0 auto;padding:24px;color:#1a1a1a;">
            <h2 style="margin:0 0 20px;font-size:16px;font-weight:600;color:#555;">
                📬 New Portfolio Contact
            </h2>
            <table style="width:100%;border-collapse:collapse;margin-bottom:20px;font-size:14px;">
                <tr>
                    <td style="padding:8px 0;color:#888;width:80px;vertical-align:top;">Name</td>
                    <td style="padding:8px 0;font-weight:600;">{$name}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0;color:#888;vertical-align:top;">Email</td>
                    <td style="padding:8px 0;">
                        <a href="mailto:{$email}" style="color:#2563eb;text-decoration:none;">{$email}</a>
                    </td>
                </tr>
                <tr>
                    <td style="padding:8px 0;color:#888;vertical-align:top;">Subject</td>
                    <td style="padding:8px 0;">{$subject}</td>
                </tr>
            </table>
            <div style="background:#f5f5f5;border-radius:8px;padding:16px;margin-bottom:16px;font-size:14px;line-height:1.7;">
                {$body}
            </div>
            <div style="font-size:11px;color:#aaa;">{$time}</div>
        </div>
        HTML;

        Mail::html(
            $html,
            fn ($mail) => $mail
                ->to($to)
                ->replyTo($this->email, $this->name) // one-click reply to sender
                ->subject("Contact: {$this->subject}"),
        );
    }

    private function notifyTelegram(): void
    {
        $token  = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (! $token || ! $chatId) {
            return;
        }

        $e = fn (string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_HTML5);

        // Truncate long messages so we don't hit Telegram's 4096-char limit
        $body = mb_substr($this->message, 0, 2500)
            . (mb_strlen($this->message) > 2500 ? ' ...' : '');

        $text = implode("\n", [
            '📬 <b>New Contact Submission</b>',
            '',
            '👤 <b>Name:</b> ' . $e($this->name),
            '📧 <b>Email:</b> ' . $e($this->email),
            '📌 <b>Subject:</b> ' . $e($this->subject),
            '',
            '💬 <b>Message:</b>',
            $e($body),
            '',
            '🕐 ' . now()->format('Y-m-d H:i:s T'),
        ]);

        Http::timeout(10)->post(
            "https://api.telegram.org/bot{$token}/sendMessage",
            [
                'chat_id'    => $chatId,
                'text'       => $text,
                'parse_mode' => 'HTML',
            ],
        );
    }
}