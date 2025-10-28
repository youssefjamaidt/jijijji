@extends('layouts.app')

@section('title', 'Vue d\'ensemble - Planification d\'Entraînement')

@section('content')
<div class="tab-content active" id="overview">
    <div class="card">
        <h3>Informations Générales</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div>Catégorie</div>
                <div class="summary-value">{{ $trainingPlan->category }}</div>
                <div>(2013 - 2014)</div>
            </div>
            <div class="summary-item">
                <div>Âge</div>
                <div class="summary-value">{{ $trainingPlan->age_group }}</div>
            </div>
            <div class="summary-item">
                <div>Entraîneur</div>
                <div class="summary-value">{{ $trainingPlan->coach }}</div>
            </div>
            <div class="summary-item">
                <div>Période d'entraînement</div>
                <div class="summary-value">Sept 2025 - Août 2026</div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <h3>Compétitions Principales</h3>
        <ul style="padding-left: 20px;">
            <li>Interclub Régional 1 (Décembre)</li>
            <li>Championnats d'Hiver Natation (Janvier)</li>
            <li>Circuit de Jeune Nageur 1 (Février)</li>
            <li>Interclub Régional 2 (Avril)</li>
            <li>Coupe du Trône - Natation (Mai)</li>
            <li>Circuit de Jeune Nageur 2 (Juin)</li>
            <li>Trophée du Prince Héritier Moulay El Hassan (Juillet)</li>
            <li>Championnat d'Été (Août)</li>
        </ul>
    </div>
    
    <div class="card">
        <h3>Résumé de la Saison</h3>
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-title">Jours d'entraînement</div>
                <div class="stat-value">{{ $trainingPlan->total_training_days }}</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 100%;"></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Séances d'entraînement</div>
                <div class="stat-value">{{ $trainingPlan->total_sessions }}</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 100%;"></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Jours de compétition</div>
                <div class="stat-value">{{ $trainingPlan->competition_days }}</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 60%;"></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Distance totale (KM)</div>
                <div class="stat-value">{{ $trainingPlan->total_distance }}</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Scripts spécifiques à la page overview
    console.log('Overview page loaded');
</script>
@endpush
@endsection