<?php

namespace App\Http\Controllers;

use App\Jobs\NotifyChatInteraction;
use App\Services\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OnCallController extends Controller
{
    public function ask(Request $request, ChatbotService $chatbot): JsonResponse
    {
        $data = $request->validate([
            'message'           => ['required', 'string', 'max:500'],
            'history'           => ['nullable', 'array', 'max:12'],
            'history.*.role'    => ['required_with:history', 'in:user,assistant'],
            'history.*.content' => ['required_with:history', 'string', 'max:1500'],
            'signals'           => ['nullable', 'array', 'max:10'],
            'signals.*'         => ['string', 'max:120'],
        ]);

        if (! config('openai.api_key')) {
            return response()->json([
                'reply'  => 'The assistant is offline right now. Email '.config('portfolio.owner.email').' instead.',
                'action' => null,
            ]);
        }

        $history = collect($data['history'] ?? [])
            ->map(fn ($m) => ['role' => $m['role'], 'content' => $m['content']])
            ->values()->all();

        $signals = collect($data['signals'] ?? [])
            ->map(fn ($s) => trim(preg_replace('/[^A-Za-z0-9 ,.:\'()\/-]/', '', $s)))
            ->filter()->take(8)->values()->all();

        $result = $chatbot->chat(trim($data['message']), $history, $signals);

        NotifyChatInteraction::dispatch($data['message'], $result['reply'], $request->ip());

        return response()->json($result);
    }
}
