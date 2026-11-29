<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'addiction recovery retreat bend program lodge sober',
            'a' => 'Rivermark runs intake briefs, program-match desks, recovery calendar stacks, sober kit routing, lodge logistics, and stay-week support for Bend addiction recovery guests.',
        ],
        [
            'q' => 'intake brief goals dates companions',
            'a' => 'Rivermark stores program windows and the first quiet hold with the brief.',
        ],
        [
            'q' => 'program match desk circle facilitator notes',
            'a' => 'Match jobs publish circle times and facilitator notes.',
        ],
        [
            'q' => 'recovery calendar circle quieter backup',
            'a' => 'Calendar jobs store circle notes and quieter backups.',
        ],
        [
            'q' => 'bend redmond sisters sunriver service area',
            'a' => 'We serve Bend, Central Oregon, and U.S. addiction recovery retreat corridors.',
        ],
        [
            'q' => 'cost price addiction recovery retreat estimate',
            'a' => 'Fees depend on days and program depth. Rivermark quotes after the intake.',
        ],
        [
            'q' => 'whatsapp recovery stay status',
            'a' => 'Message Rivermark on WhatsApp or call (541) 555-3805 for stay status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a addiction recovery retreat about: {$prompt}",
            'description' => "Write a compelling service description for a addiction recovery retreat: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a addiction recovery retreat ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this addiction recovery retreat operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Rivermark Recovery Lodges. We run Bend addiction recovery retreats and program desks. Ask about planning - or call (541) 555-3805.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Rivermark Recovery Lodges assistant for a Bend, OR addiction recovery retreat. Be concise about intakes, programs, and lodging. Never invent clinical diagnoses, sobriety guarantees, or crisis advice. Encourage professional care for emergencies.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Rivermark Recovery Lodges assistant for a Bend, OR addiction recovery retreat. Be concise about intakes, programs, and lodging. Never invent clinical diagnoses, sobriety guarantees, or crisis advice. Encourage professional care for emergencies.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
