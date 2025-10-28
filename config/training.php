<?php

return [
    'default_training_days' => 5,
    'default_sessions' => 1,
    'months' => [
        "SEPT", "OCT", "NOV", "DÉC", "JAN", "FÉV", "MARS", "AVR", "MAI", "JUIN", "JUIL", "AOÛT"
    ],
    'training_types' => [
        'aerobic_low' => ['name' => 'Aérobie (FC 130-159)', 'color' => '#e3f2fd'],
        'aerobic_medium' => ['name' => 'Aérobie (FC 160-184)', 'color' => '#bbdefb'],
        'aerobic_high' => ['name' => 'Aérobie + Anaérobie (FC 185+)', 'color' => '#90caf9'],
        'anaerobic_lactic' => ['name' => 'Anaérobie Lactique', 'color' => '#64b5f6'],
        'anaerobic_alactic' => ['name' => 'Anaérobie Alactique', 'color' => '#42a5f5']
    ],
    'competitions' => [
        'Interclub Régional 1 (Décembre)',
        'Championnats d\'Hiver Natation (Janvier)',
        'Circuit de Jeune Nageur 1 (Février)',
        'Interclub Régional 2 (Avril)',
        'Coupe du Trône - Natation (Mai)',
        'Circuit de Jeune Nageur 2 (Juin)',
        'Trophée du Prince Héritier Moulay El Hassan (Juillet)',
        'Championnat d\'Été (Août)'
    ]
];
