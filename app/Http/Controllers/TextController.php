<?php

namespace App\Http\Controllers;

use App\Models\TextAnalysis;
use Illuminate\Http\Request;
use OpenAI\Laravel\Facades\OpenAI;

class TextController extends Controller
{
    private array $instructions = [
        'summarize' => 'Summarize the following text in maximum 3 short and clear sentences. Respond in Spanish.',
        'correct'   => 'Correct the spelling and grammar of the following text. Return only the corrected text in Spanish.',
        'translate' => 'Translate the following text to English. Return only the translation.',
    ];

    public function analyze(Request $request)
    {
        $request->validate([
            'text'   => 'required|string|max:3000',
            'action' => 'required|in:summarize,correct,translate',
        ]);

        $response = OpenAI::chat()->create([
            'model'    => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => $this->instructions[$request->action]],
                ['role' => 'user',   'content' => $request->text],
            ],
        ])->choices[0]->message->content;

        // Guardar en base de datos
        $analysis = TextAnalysis::create([
            'action'        => $request->action,
            'original_text' => $request->text,
            'result'        => $response,
        ]);

        return response()->json([
            'id'       => $analysis->id,
            'action'   => $request->action,
            'original' => $request->text,
            'result'   => $response,
        ]);
    }

    public function history()
    {
        $analyses = TextAnalysis::latest()->get();

        return response()->json($analyses);
    }
}