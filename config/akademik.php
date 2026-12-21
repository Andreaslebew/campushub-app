<?php

return [
    'prodi' => [
        'Informatika',
        'Teknik Informatika',
        'Sistem Informasi',
        'Teknik Elektro',
        'Teknik Sipil',
        'Manajemen',
        'Akuntansi',
        'Administrasi Bisnis',
        'Ekonomi Pembangunan',
        'Ilmu Komunikasi',
        'Psikologi',
        'Hukum',
        'Pendidikan Matematika',
        'Pendidikan Seni Rupa',
        'Kedokteran',
    ],

    // Topik kehidupan kampus untuk pertanyaan dan diskusi. Nilai di sini adalah kunci;
    // label tampilan ada di file bahasa (lang/id dan lang/en) dengan awalan "tj_topik_".
    'topik' => [
        'akademik',
        'beasiswa',
        'keuangan',
        'kos',
        'magang',
        'organisasi',
        'lomba',
        'kesehatan',
        'kuliner',
        'transportasi',
        'lainnya',
    ],

    // Jumlah jawaban yang ditandai terbantu di satu topik untuk mendapat lencana "Ahli".
    'ambang_lencana_ahli' => 3,
];