<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OpenAI\Laravel\Facades\OpenAI;

class AIController extends Controller
{
    /**
     * Validates and processes the provided text input through an AI-based chat service.
     *
     * The input 'texto' is analyzed by an AI model, which generates a response based
     * on predefined contextual instructions. The analysis is conducted in Spanish,
     * and the resulting output is returned as a JSON response.
     *
     * @param Request $request Incoming HTTP request containing the 'texto' parameter.
     * @return \Illuminate\Http\JsonResponse JSON response containing the analysis result.
     * @throws \Illuminate\Validation\ValidationException If validation for 'texto' fails.
     */
    public function analyze(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:1000',
        ]);

        $respuesta = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'Eres un asistente que analiza textos en español. Responde siempre en español.'],
                ['role' => 'user', 'content' => $request->text],
            ],
        ])->choices[0]->message->content;

        return response()->json([
            'resultado' => $respuesta
        ]);
    }
}
