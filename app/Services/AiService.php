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
            'q' => 'raccoon attic exclusion fort collins',
            'a' => 'Trailmark inspects entry points, installs humane exclusion when appropriate, then seals after activity clears. Call (970) 555-0168.',
        ],
        [
            'q' => 'bat colony cleanup timing colorado',
            'a' => 'Bat work follows seasonal best practice. We explain windows and monitoring so pups are not trapped.',
        ],
        [
            'q' => 'squirrel chew vent screen proofing',
            'a' => 'We repair and screen vents with materials suited to Front Range weather, not temporary foam alone.',
        ],
        [
            'q' => 'attic cleanup insulation odor',
            'a' => 'Cleanup scopes cover droppings, insulation decisions, and odor treatment with photo notes for your records.',
        ],
        [
            'q' => 'emergency board up same day',
            'a' => 'Active openings can be boarded same day, then scheduled for proper exclusion and sealing.',
        ],
        [
            'q' => 'cost price inspection quote',
            'a' => 'Most jobs start with a paid inspection that becomes a written exclusion plan. Cleanup is scoped separately.',
        ],
        [
            'q' => 'loveland greeley windsor service area',
            'a' => 'We serve Fort Collins, Loveland, Greeley, Windsor, and nearby Northern Colorado communities.',
        ],
        [
            'q' => 'humane wildlife control methods',
            'a' => 'Trailmark emphasizes exclusion and structural proofing. We focus on lasting entry fixes rather than temporary trap-only visits.',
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
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Trailmark Wildlife Control. We provide humane exclusion and attic cleanup across Northern Colorado. Ask about inspections or sealing — or call (970) 555-0168.';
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
                        'content' => 'You are the Trailmark Wildlife Control assistant for a Fort Collins, CO wildlife exclusion company. Be concise about inspections, exclusion, and cleanup. Never invent illegal wildlife methods.',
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
                            ['text' => "You are the Trailmark Wildlife Control assistant for a Fort Collins, CO wildlife exclusion company. Be concise about inspections, exclusion, and cleanup. Never invent illegal wildlife methods.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
