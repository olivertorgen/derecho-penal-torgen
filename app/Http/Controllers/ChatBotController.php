<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    private $faq = [
        'detiene la policía' => 'Mantené la calma. Tenés derecho a guardar silencio y pedir un abogado. No firmes nada sin asesoría.',
        'hurto' => 'El hurto no implica violencia; el robo sí. Ambos están en el Código Penal Argentino.',
        'denuncia' => 'Podés denunciar en la comisaría o en la Fiscalía más cercana.',
        'violencia de género' => 'Llamá gratis al 144. Es una línea nacional, confidencial y disponible las 24 hs.',
        'abogado defensor' => 'Podés pedir asistencia de un defensor público en el Ministerio Público de tu provincia.',
    ];

    public function index() {
        return view('chatbot');
    }

    public function getResponse(Request $request) {
        $message = strtolower($request->input('message'));
        foreach ($this->faq as $keyword => $reply) {
            if (str_contains($message, $keyword)) {
                return response()->json(['reply' => $reply]);
            }
        }
        return response()->json(['reply' => 'No tengo esa información, pero te recomiendo comunicarte con un abogado o defensor público.']);
    }
}
