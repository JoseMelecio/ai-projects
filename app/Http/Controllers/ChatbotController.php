<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use OpenAI\Laravel\Facades\OpenAI;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'mensaje' => 'required|string|max:1000',
            'session_id' => 'required|string',
        ]);

        // Busca o crea la conversación
        $conversation = Conversation::firstOrCreate([
            'session_id' => $request->session_id
        ]);

        // Guarda el mensaje del usuario
        $conversation->messages()->create([
            'role' => 'user',
            'content' => $request->mensaje,
        ]);

        // Construye el historial completo para OpenAI
        $historial = $conversation->messages()
            ->orderBy('created_at')
            ->get()
            ->map(fn($m) => [
                'role' => $m->role,
                'content' => $m->content,
            ])->toArray();

        // Llama a OpenAI con todo el historial
        $respuesta = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'Eres un asistente útil que responde siempre en español.'],
                ...$historial,
            ],
        ])->choices[0]->message->content;

        // Guarda la respuesta del asistente
        $conversation->messages()->create([
            'role' => 'assistant',
            'content' => $respuesta,
        ]);

        return response()->json([
            'respuesta' => $respuesta,
            'session_id' => $conversation->session_id,
        ]);
    }
}