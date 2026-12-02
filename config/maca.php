<?php

return [
    // 'mock' = jawaban tiruan di Laravel, 'live' = panggil API A/B (FastAPI)
    'mode' => env('MACA_MODE', 'mock'),
    'base_url' => env('MACA_BASE_URL', 'http://127.0.0.1:8001'),

    // Pemetaan pedagogical action -> avatar (Avatar Controller versi sederhana).
    // Dipakai kalau API tidak mengirim blok "avatar" sendiri.
    'avatar_map' => [
        'EXPLAIN_CONCEPT'     => ['state' => 'EXPLAIN',   'gesture' => 'open_hand', 'expression' => 'neutral'],
        'SHOW_EXAMPLE'        => ['state' => 'EXPLAIN',   'gesture' => 'point',     'expression' => 'neutral'],
        'GIVE_HINT'           => ['state' => 'EXPLAIN',   'gesture' => 'point',     'expression' => 'supportive'],
        'REQUEST_REVISION'    => ['state' => 'EXPLAIN',   'gesture' => 'point',     'expression' => 'supportive'],
        'ASK_QUESTION'        => ['state' => 'QUESTION',  'gesture' => 'none',      'expression' => 'curious'],
        'ASK_REFLECTION'      => ['state' => 'QUESTION',  'gesture' => 'none',      'expression' => 'curious'],
        'INCREASE_DIFFICULTY' => ['state' => 'ENCOURAGE', 'gesture' => 'open_hand', 'expression' => 'happy'],
        'DECREASE_DIFFICULTY' => ['state' => 'ENCOURAGE', 'gesture' => 'open_hand', 'expression' => 'supportive'],
    ],
];
