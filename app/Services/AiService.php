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
            'q' => 'outboard diagnostics tune idle compression spark',
            'a' => 'PropForge baselines compression, plugs, filters, and throttle response before recommending parts. Rough idle on Tampa Bay boats is often fuel delivery or a tired coil — we confirm with readings, not guesswork. Call (727) 555-0194 to book diagnostics.',
        ],
        [
            'q' => 'lower unit seal leak gear oil milky',
            'a' => 'Milky gear oil means water intrusion. Stop long runs and schedule a pressure test. We reseal housings, replace bearings when needed, and verify shift dogs before return delivery.',
        ],
        [
            'q' => 'impeller overheat cooling telltale water pump',
            'a' => 'Weak telltale or overheat alarms usually mean a chewed impeller or clogged intake. We replace pump kits, flush salt, and verify thermostats under load.',
        ],
        [
            'q' => 'winterization fog fuel stabilizer storage florida',
            'a' => 'Even in Florida, cold snaps and long sits wreck carbs and passages. We fog cylinders, stabilize fuel, drain as required, and tender batteries for storage.',
        ],
        [
            'q' => 'electrical charging battery stator regulator',
            'a' => 'We load-test batteries, measure charging output under RPM, and chase intermittent kill circuits so weekend starts stay reliable.',
        ],
        [
            'q' => 'dockside pickup marina trailer delivery',
            'a' => 'Cannot haul it yourself? PropForge coordinates marina pickup and return across Clearwater, St. Pete, and Tampa dry stacks for a flat logistics fee.',
        ],
        [
            'q' => 'cost estimate price labor hour',
            'a' => 'Shop labor is quoted from documented diagnostics. Typical tune visits start around a diagnostic hour; lower-unit reseals depend on parts and gear condition. Ask for a written path at (727) 555-0194.',
        ],
        [
            'q' => 'schedule appointment shop bay contact',
            'a' => 'Call or text (727) 555-0194, use the contact form, or WhatsApp us. Bay openings for Tampa Bay customers are usually available within a few business days — sooner for cooling emergencies.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a outboard motor repair shop about: {$prompt}",
            'description' => "Write a compelling service description for outboard motor repair: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a outboard motor repair SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this outboard repair shop operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching PropForge Marine Works. We provide outboard diagnostics, lower-unit rebuilds, cooling service, and dockside pickup across Tampa Bay. Ask about overheat alarms, gearcase leaks, winterization, or scheduling — or call (727) 555-0194.';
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
                        'content' => 'You are the PropForge Marine Works assistant for a Tampa Bay, FL outboard motor repair shop. Be concise and practical about diagnostics, lower units, cooling/impellers, winterization, electrical/charging, and dockside pickup. Never invent illegal or unsafe claims.',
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
                            ['text' => "You are PropForge assistant (Tampa Bay outboard motor repair). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
