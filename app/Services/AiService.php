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
            'q' => 'solo female travel agency austin safety lodging',
            'a' => 'Solevia runs solo travel briefs, women-welcoming lodging desks, safety-aware itineraries, meetup add-ons, destination workshops, and trip-week support across Central Texas.',
        ],
        [
            'q' => 'solo travel brief arrival windows',
            'a' => 'Solevia stores arrival windows, budget bands, and the first lodging hold with the brief.',
        ],
        [
            'q' => 'women welcoming lodging desk neighborhoods',
            'a' => 'Lodging jobs publish safety notes and cancellation windows.',
        ],
        [
            'q' => 'safety aware itinerary transit lighting',
            'a' => 'Itinerary jobs attach neighborhood guidance and rest blocks.',
        ],
        [
            'q' => 'austin round rock san marcos service area',
            'a' => 'We serve Austin, Round Rock, San Marcos, and Central Texas.',
        ],
        [
            'q' => 'cost price solo travel brief estimate',
            'a' => 'Fees depend on destinations and workshop needs. Solevia quotes after the brief.',
        ],
        [
            'q' => 'whatsapp solo female travel trip status',
            'a' => 'Message Solevia on WhatsApp or call (512) 555-0984 for trip status.',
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
            'blog' => "Write a concise blog post outline and intro for a solo female travel agency about: {$prompt}",
            'description' => "Write a compelling service description for a solo female travel agency: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a solo female travel agency ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this solo female travel agency operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Solevia Solo Travel. We run Austin solo itineraries and women-welcoming lodging desks. Ask about planning - or call (512) 555-0984.';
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
                        'content' => 'You are the Solevia Solo Travel assistant for an Austin, TX solo female travel agency. Be concise about safety-aware itineraries and lodging. Never invent safety or availability guarantees.',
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
                            ['text' => "You are the Solevia Solo Travel assistant for an Austin, TX solo female travel agency. Be concise about safety-aware itineraries and lodging. Never invent safety or availability guarantees.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
