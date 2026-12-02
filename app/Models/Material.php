<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = ['title', 'topic', 'keywords', 'action', 'content'];

    private const STOP = [
        'yang', 'dan', 'dari', 'untuk', 'pada', 'dengan', 'adalah', 'ini', 'itu', 'apa', 'bagaimana',
        'mengapa', 'kenapa', 'kapan', 'saya', 'aku', 'kamu', 'anda', 'dalam', 'atau', 'agar', 'bisa',
        'dapat', 'akan', 'cara', 'jelaskan', 'tentang', 'tolong', 'gimana', 'apakah', 'tidak', 'juga',
    ];

    /**
     * Pencocokan sederhana untuk prototipe: kata pertanyaan yang ada di judul materi bernilai 3,
     * yang ada di isi materi bernilai 1. Materi dengan skor tertinggi (minimal 2) dipakai.
     * Kata kunci dan topik dari data lama tetap dihitung kalau masih ada.
     */
    public static function bestMatch(string $question): ?self
    {
        $q = self::tokens($question);
        $lower = mb_strtolower($question);
        $best = null;
        $bestScore = 0;

        foreach (self::all() as $material) {
            $title = array_flip(self::tokens($material->title));
            $body = array_flip(self::tokens($material->content));
            $score = 0;

            foreach ($q as $t) {
                if (isset($title[$t])) {
                    $score += 3;
                } elseif (isset($body[$t])) {
                    $score += 1;
                }
            }

            foreach (array_filter(array_map('trim', explode(',', mb_strtolower((string) $material->keywords)))) as $keyword) {
                if (str_contains($lower, $keyword)) {
                    $score += 2;
                }
            }
            if ($material->topic !== null && $material->topic !== '' && str_contains($lower, mb_strtolower($material->topic))) {
                $score += 1;
            }

            if ($score > $bestScore) {
                $best = $material;
                $bestScore = $score;
            }
        }

        return $bestScore >= 2 ? $best : null;
    }

    private static function tokens(string $text): array
    {
        $out = [];
        foreach (preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) as $word) {
            if (mb_strlen($word) >= 4 && ! in_array($word, self::STOP, true)) {
                $out[$word] = true;
            }
        }

        return array_keys($out);
    }
}