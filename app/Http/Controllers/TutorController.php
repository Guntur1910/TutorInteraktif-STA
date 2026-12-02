<?php

namespace App\Http\Controllers;

use App\Services\MacaPhfClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Throwable;

class TutorController extends BaseController
{
    public function index()
    {
        return view('tutor');
    }

    public function ask(Request $request, MacaPhfClient $maca): JsonResponse
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:1000'],
            'ui_mode'  => ['required', 'in:avatar,text'],   // kontrol vs perlakuan (RQ-C)
        ]);

        $n = session('interaction_count', 0) + 1;
        session(['interaction_count' => $n]);

        $payload = [
            'session_id'     => $request->session()->getId(),
            'interaction_id' => sprintf('I%03d', $n),
            'text'           => $data['question'],
            'visualization'  => null,   // diisi nanti kalau chart editor ditambahkan
            'behavior'       => ['ui_mode' => $data['ui_mode'], 'interaction_count' => $n],
            'context'        => ['topic' => 'Data Visualization', 'difficulty' => 'Intermediate', 'task' => 'QA'],
        ];

        try {
            return response()->json($maca->interact($payload));
        } catch (Throwable $e) {
            report($e);
            return response()->json(['message' => 'Layanan MACA-PHF belum bisa dihubungi. Coba lagi sebentar.'], 502);
        }
    }
}
