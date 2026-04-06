<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Models\ChatMessage;
use App\Services\CrmChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $sessions = ChatSession::where('tenant_id', Auth::user()->tenant_id)
            ->where('user_id', Auth::id())
            ->orderByDesc('last_activity_at')
            ->orderByDesc('id')
            ->get(['id', 'title', 'last_activity_at']);

        return inertia('Chat/Index', [
            'sessions' => $sessions,
        ]);
    }

    public function sessions()
    {
        $sessions = ChatSession::where('tenant_id', Auth::user()->tenant_id)
            ->where('user_id', Auth::id())
            ->orderByDesc('last_activity_at')
            ->orderByDesc('id')
            ->get(['id', 'title', 'last_activity_at']);

        return response()->json($sessions);
    }

    public function createSession(Request $request)
    {
        $session = ChatSession::create([
            'tenant_id' => Auth::user()->tenant_id,
            'user_id' => Auth::id(),
            'title' => $request->input('title'),
            'last_activity_at' => now(),
        ]);

        return response()->json($session);
    }

    public function showSession(ChatSession $session)
    {
        if ($session->tenant_id !== Auth::user()->tenant_id || $session->user_id !== Auth::id()) {
            abort(403);
        }

        $messages = $session->messages()->orderBy('id')->get();

        return response()->json([
            'session' => $session,
            'messages' => $messages,
        ]);
    }

    public function sendMessage(Request $request, ChatSession $session, CrmChatService $service)
    {
        if ($session->tenant_id !== Auth::user()->tenant_id || $session->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $userMsg = ChatMessage::create([
            'chat_session_id' => $session->id,
            'role' => 'user',
            'content' => $data['message'],
        ]);

        try {
            $result = $service->handle($session, $data['message']);
        } catch (\Throwable $e) {
            \Log::error('Chat Gemini error', [
                'message' => $e->getMessage(),
            ]);
            $result = [
                'response' => [
                    'text' => 'Erro ao consultar Gemini. Verifica a configuracao/SSL.',
                    'items' => [],
                    'actions' => [],
                ],
            ];
        }

        $assistantMsg = ChatMessage::create([
            'chat_session_id' => $session->id,
            'role' => 'assistant',
            'content' => $result['response']['text'] ?? 'Sem resposta',
            'data' => $result['response'],
        ]);

        $session->last_activity_at = now();
        if (!$session->title) {
            $session->title = substr($data['message'], 0, 60);
        }
        $session->save();

        return response()->json([
            'user' => $userMsg,
            'assistant' => $assistantMsg,
        ]);
    }

    public function sendMessageStream(Request $request, ChatSession $session, CrmChatService $service)
    {
        if ($session->tenant_id !== Auth::user()->tenant_id || $session->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $userMsg = ChatMessage::create([
            'chat_session_id' => $session->id,
            'role' => 'user',
            'content' => $data['message'],
        ]);

        $session->last_activity_at = now();
        if (!$session->title) {
            $session->title = substr($data['message'], 0, 60);
        }
        $session->save();

        return response()->stream(function () use ($service, $session, $data, $userMsg) {
            $send = function (string $event, array $payload) {
                echo "event: {$event}\n";
                echo 'data: ' . json_encode($payload) . "\n\n";
                if (function_exists('ob_flush')) {
                    @ob_flush();
                }
                if (function_exists('flush')) {
                    @flush();
                }
            };

            try {
                $result = $service->handle($session, $data['message']);
            } catch (\Throwable $e) {
                \Log::error('Chat Gemini error', ['message' => $e->getMessage()]);
                $send('error', ['message' => 'Erro ao consultar Gemini.']);
                return;
            }

            $text = $result['response']['text'] ?? '';
            $chunks = str_split($text, 40);
            $accum = '';
            foreach ($chunks as $chunk) {
                $accum .= $chunk;
                $send('chunk', ['delta' => $chunk]);
            }

            $assistantMsg = ChatMessage::create([
                'chat_session_id' => $session->id,
                'role' => 'assistant',
                'content' => $accum ?: 'Sem resposta',
                'data' => $result['response'] ?? null,
            ]);

            $send('done', [
                'user' => $userMsg,
                'assistant' => $assistantMsg,
            ]);
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
