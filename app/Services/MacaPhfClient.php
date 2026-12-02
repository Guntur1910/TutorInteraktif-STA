<?php

namespace App\Services;

use App\Models\Material;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Satu-satunya pintu Laravel ke MACA-PHF (A -> B).
 * Kontrak JSON mengikuti dokumen: cognitive_state, gating, phf, knowledge, action, feedback.
 */
class MacaPhfClient
{
    public function interact(array $payload): array
    {
        $result = config('maca.mode') === 'live' ? $this->live($payload) : $this->mock($payload);

        $result['avatar'] ??= config("maca.avatar_map.{$result['action']}")
            ?? config('maca.avatar_map.EXPLAIN_CONCEPT');

        return $result;
    }

    private function live(array $payload): array
    {
        return Http::baseUrl(config('maca.base_url'))
            ->timeout(30)->acceptJson()
            ->post('/interact', $payload)   // sesuaikan dengan endpoint gateway A/B
            ->throw()->json();
    }

    private function mock(array $payload): array
    {
        $base = [
            'cognitive_state' => ['knowledge' => 0.71, 'engagement' => 0.78, 'cognitive_load' => 0.43, 'competence' => 0.69],
            'gating'          => ['text' => 0.36, 'visualization' => 0.31, 'behavior' => 0.14, 'time' => 0.07, 'context' => 0.12],
            'phf'             => ['bloom' => 'Apply', 'affective' => 'Engaged', 'reflective' => 0.64],
        ];

        // 1) Catatan manual dosen diprioritaskan (kata kunci eksplisit).
        try {
            $material = Material::bestMatch($payload['text']);
        } catch (Throwable $e) {
            $material = null;   // tabel belum dimigrasi: pakai jawaban bawaan di bawah
        }

        if ($material) {
            return $base + [
                'knowledge' => ['concept' => $material->title, 'source' => 'Materi dosen'],
                'action'    => $material->action,
                'feedback'  => $material->content,
            ];
        }

        // 2) Jawaban bawaan berbasis kata kunci (cadangan).
        $q = mb_strtolower($payload['text']);

        $rules = [
            ['warna|color', 'Color', 'GIVE_HINT',
             'Warna sebaiknya dipakai untuk menonjolkan hal yang penting saja. Coba pakai satu warna aksen untuk kategori yang ingin kamu tekankan, dan biarkan sisanya abu-abu.'],
            ['gridline|ramai|berantakan|banyak', 'Clutter', 'REQUEST_REVISION',
             'Sepertinya visualisasimu agak penuh. Coba hilangkan elemen yang tidak membantu pesan utama, misalnya gridline yang tebal atau label yang berulang, lalu lihat apakah grafiknya jadi lebih mudah dibaca.'],
            ['fokus|focus|sorot|highlight', 'Focus', 'EXPLAIN_CONCEPT',
             'Fokus berarti mengarahkan mata pembaca ke satu pesan utama. Caranya bisa lewat warna, ukuran, atau anotasi singkat pada bagian yang paling penting.'],
            ['jenis|pilih|bar|line|pie|grafik apa', 'Chart Selection', 'ASK_QUESTION',
             'Sebelum memilih jenis grafik, aku mau tanya dulu: pesan apa yang ingin kamu sampaikan, perbandingan antarkategori atau perubahan dari waktu ke waktu?'],
        ];

        $concept  = 'Data Visualization';
        $action   = 'EXPLAIN_CONCEPT';
        $feedback = 'Pertanyaan bagus. Dalam data visualization, tujuan utamanya adalah membantu pembaca memahami pesan data dengan cepat. Mau kita bahas dari sisi warna, fokus, atau pemilihan jenis grafik?';

        foreach ($rules as [$pattern, $c, $a, $f]) {
            if (preg_match("/($pattern)/u", $q)) {
                [$concept, $action, $feedback] = [$c, $a, $f];
                break;
            }
        }

        return $base + [
            'knowledge' => ['concept' => $concept, 'source' => 'Storytelling_with_Data'],
            'action'    => $action,
            'feedback'  => $feedback,
        ];
    }
}