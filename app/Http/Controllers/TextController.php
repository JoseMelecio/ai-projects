<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OpenAI\Laravel\Facades\OpenAI;

class TextController extends Controller
{
    private array $instructions = [
        'resumir'   => 'Resume el siguiente texto en máximo 3 oraciones cortas y claras.',
        'corregir'  => 'Corrige los errores ortográficos y gramaticales del siguiente texto. Devuelve solo el texto corregido.',
        'traducir'  => 'Traduce el siguiente texto al inglés. Devuelve solo la traducción.',
    ];

    public function analize(Request $request)
    {
        $request->validate([
            'text'  => 'required|string|max:3000',
            'action' => 'required|in:resumir,corregir,traducir',
        ]);

        $instruction = $this->instructions[$request->action];

        $response = OpenAI::chat()->create([
            'model'    => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => $instruction],
                ['role' => 'user',   'content' => $request->text],
            ],
        ])->choices[0]->message->content;

        return response()->json([
            'action'    => $request->accion,
            'original'  => $request->texto,
            'result' => $response,
        ]);
    }
}