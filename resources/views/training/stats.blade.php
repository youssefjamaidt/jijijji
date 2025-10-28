@extends('layouts.app')

@section('content')
<div class="tab-content active" id="stats">
    <div class="card">
        <h3>Statistiques d'Entraînement</h3>
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-title">Volume Total d'Entraînement</div>
                <div class="stat-value">{{ $trainingPlan->total_distance }} KM</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Heures Hors de l'Eau</div>
                <div class="stat-value">130 H</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Séances de Force</div>
                <div class="stat-value">104</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Séances de Flexibilité</div>
                <div class="stat-value">26</div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <h3>Répartition des Nages</h3>
        <div class="stats-container">
            @foreach($trainingPlan->stroke_distribution as $stroke)
            <div class="stat-card">
                <div class="stat-title">{{ $stroke['name'] }}</div>
                <div class="stat-value">{{ $stroke['percentage'] }}%</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $stroke['percentage'] }}%;"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection