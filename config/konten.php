<?php

return [
    'ai' => [
        // Isi di .env, jangan tulis langsung di sini
        'api_key' => env('GROQ_API_KEY'),
        'model' => env('GROQ_MODEL', 'openai/gpt-oss-20b'),
    ],
];
