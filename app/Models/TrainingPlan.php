<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category',
        'coach',
        'age_group',
        'season',
        'training_days_per_week',
        'sessions_per_week',
        'total_training_days',
        'total_sessions',
        'competition_days',
        'total_distance',
        'training_data',
        'training_types',
        'stroke_distribution'
    ];

    protected $casts = [
        'training_data' => 'array',
        'training_types' => 'array',
        'stroke_distribution' => 'array'
    ];

    public static function getDefaultData()
    {
        return [
            'category' => 'BENJAMINS - MINIMES (2013 - 2014)',
            'coach' => 'AMRI JAMAI YOUSSEF',
            'age_group' => '12 - 15 ans',
            'season' => '2025 - 2026',
            'training_days_per_week' => 5,
            'sessions_per_week' => 1,
            'total_training_days' => 260,
            'total_sessions' => 52,
            'competition_days' => 15,
            'total_distance' => 1542,
            'training_data' => [
                'months' => ["SEPT", "OCT", "NOV", "DÉC", "JAN", "FÉV", "MARS", "AVR", "MAI", "JUIN", "JUIL", "AOÛT"],
                'weeks' => range(1, 52),
                'competitions' => [
                    "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", 
                    "INTERCLUB REGIONAL 1 (J1-2)", "", "", "", "", "Championnats D'Hiver Natation", "", 
                    "CIRCUIT DE JEUNE NAGEUR 1", "", "", "", "", "", "", "", "INTERCLUB REGIONAL 2-1", 
                    "INTERCLUB REGIONAL 2-2", "", "", "Coupe Du Trône – Natation -", 
                    "CIRCUIT DE JEUNE NAGEUR 2", "", "", "", "", "", "", "", "", 
                    "Trophée du PRINCE HERITER MOULAY EL HASSAN", "", "CIRCUIT DE JEUNE NAGEUR 2", 
                    "Championnat d'été", "", "", "", "", ""
                ],
                // ... (gardez le reste de vos données existantes)
            ],
            'training_types' => [
                ['name' => 'Aérobie (FC 130-159)', 'percentage' => 17, 'distance' => 255],
                ['name' => 'Aérobie (FC 160-184)', 'percentage' => 48, 'distance' => 747],
                // ... (gardez le reste)
            ],
            'stroke_distribution' => [
                ['name' => 'Nage Complète', 'percentage' => 70],
                // ... (gardez le reste)
            ]
        ];
    }

    public static function createDefaultForUser($userId)
    {
        $defaultData = self::getDefaultData();
        $defaultData['user_id'] = $userId;
        
        return self::create($defaultData);
    }
}