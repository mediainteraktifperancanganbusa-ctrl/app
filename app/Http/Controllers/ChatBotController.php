<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\ChatMessage;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {

        ChatMessage::where('created_at', '<', now()->subHours(24))->delete();

        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $sessionId = $request->session()->getId();
        $message   = strtolower(trim($request->message));

        ChatMessage::create([
            'user_id'    => auth()->id(),
            'session_id' => $sessionId,
            'sender'     => 'user',
            'message'    => $request->message,
        ]);

        $faqs = [
            [
                'keywords' => ['cara daftar', 'daftar course', 'registrasi'],
                'answer'   => 'Daftar akun, pilih course, lalu klik tombol daftar di halaman course.',
            ],
            [
                'keywords' => ['sertifikat', 'certificate'],
                'answer'   => 'Ya, setiap course yang diselesaikan akan mendapatkan sertifikat.',
            ],
            [
                'keywords' => ['belajar online', 'akses course'],
                'answer'   => 'Course dapat diakses secara online setelah mendaftar.',
            ],
            [
                'keywords' => ['gratis', 'biaya', 'harga'],
                'answer'   => 'Semua course dan learning path dapat diakses secara gratis.',
            ],
            [
                'keywords' => ['kontak', 'admin', 'hubungi'],
                'answer'   => 'Silakan hubungi admin melalui halaman kontak di website.',
            ],
        ];

        foreach ($faqs as $faq) {
            foreach ($faq['keywords'] as $keyword) {
                if (str_contains($message, $keyword)) {
                    ChatMessage::create([
                        'user_id'    => auth()->id(),
                        'session_id' => $sessionId,
                        'sender'     => 'bot',
                        'message'    => $faq['answer'],
                    ]);

                    return response()->json([
                        'reply' => $faq['answer']
                    ]);
                }
            }
        }

        $history = ChatMessage::where('session_id', $sessionId)
            ->latest()
            ->limit(4)
            ->get()
            ->reverse()
            ->map(fn ($m) => ucfirst($m->sender) . ': ' . $m->message)
            ->implode("\n");

        $prompt = <<<PROMPT
AI customer service {$this->appName()}.
Jawab singkat, jelas, tanpa pembuka dan penutup.
Bahasa Indonesia.

Percakapan:
$history

Pertanyaan:
{$request->message}
PROMPT;

        $response = Http::withHeaders([
            'Content-Type'   => 'application/json',
            'x-goog-api-key' => config('services.gemini.key'),
        ])->post(
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent',
            [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]
        );

        $reply = data_get(
            $response->json(),
            'candidates.0.content.parts.0.text'
        ) ?? 'AI sedang bermasalah. Coba lagi nanti';

        $reply = trim($reply);

        ChatMessage::create([
            'user_id'    => auth()->id(),
            'session_id' => $sessionId,
            'sender'     => 'bot',
            'message'    => $reply,
        ]);

        return response()->json([
            'reply' => $reply
        ]);
    }

    private function appName(): string
    {
        return config('app.name', 'Media Interaktif Perancangan Busana');
    }

    public function history(Request $request)
    {
        $sessionId = $request->session()->getId();

        $messages = ChatMessage::where('session_id', $sessionId)
            ->orderBy('id')
            ->limit(20)
            ->get(['sender', 'message'])
            ->map(fn ($m) => [
                'from' => $m->sender,
                'text' => $m->message,
            ]);

        return response()->json($messages);
    }

}
