@extends('layouts.app')

@section('title', 'Tableau de Bord - Suivi des Nageurs')

@section('content')
<div class="container-fluid py-4">
    <!-- Navigation entre les pages -->
    <div class="nav-tabs">
        <div class="nav-tab active" data-page="dashboard-page">Tableau de Bord</div>
        <div class="nav-tab" data-page="form-page">Saisie des Données</div>
    </div>

    <!-- Page Tableau de Bord -->
    <div id="dashboard-page" class="page active">
        <header class="mb-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="athlete-name" id="current-swimmer-name">Chargement...</h1>
                    <p class="dashboard-title">Tableau de Bord de Performance Athlétique</p>
                </div>
                <div class="col-md-6">
                    <div class="header-controls">
                        <div class="swimmer-selector">
                            <label for="swimmer-select">Nageur:</label>
                            <select id="swimmer-select">
                                @foreach($swimmers as $swimmer)
                                    <option value="{{ $swimmer->id }}" {{ $selectedSwimmer && $selectedSwimmer->id == $swimmer->id ? 'selected' : '' }}>
                                        {{ $swimmer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn" id="new-swimmer-btn">
                            <i class="fas fa-user-plus"></i> Nouveau Nageur
                        </button>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Grille des cartes -->
        <div class="dashboard-grid" id="dashboard-cards">
            <!-- Le contenu sera chargé dynamiquement par JavaScript -->
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2">Chargement des données...</p>
            </div>
        </div>
        
        <!-- Section des Graphiques -->
        <div class="section mt-4">
            <h2 class="section-title"><i class="fas fa-chart-bar"></i> Évolution des Performances</h2>
            <div class="tabs">
                <div class="tab active" data-tab="wellness">Bien-être</div>
                <div class="tab" data-tab="training">Charge d'Entraînement</div>
            </div>
            
            <div class="tab-content active" id="wellness-tab">
                <div class="card">
                    <div class="chart-container">
                        <canvas id="wellnessChart"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="tab-content" id="training-tab">
                <div class="card">
                    <div class="chart-container">
                        <canvas id="trainingChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Formulaire de Saisie -->
    <div id="form-page" class="page">
        <header class="mb-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="athlete-name" id="form-swimmer-name">Saisie des Données Quotidiennes</h1>
                    <p class="dashboard-title">Renseignez les données d'entraînement et de bien-être</p>
                </div>
                <div class="col-md-6">
                    <div class="header-controls">
                        <div class="swimmer-selector">
                            <label for="form-swimmer-select">Nageur:</label>
                            <select id="form-swimmer-select">
                                @foreach($swimmers as $swimmer)
                                    <option value="{{ $swimmer->id }}">{{ $swimmer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="date-selector">
                            <label for="entry-date">Date:</label>
                            <input type="date" id="entry-date" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="card">
            <form id="daily-data-form">
                @csrf
                
                <!-- Section Coach -->
                <div class="form-section">
                    <h3 class="form-section-title"><i class="fas fa-clipboard-check"></i> Données du Coach</h3>
                    
                    <div class="form-group">
                        <label for="session-type">Type de séance</label>
                        <select id="session-type" required>
                            <option value="">Sélectionner le type de séance</option>
                            <option value="natation">Natation</option>
                            <option value="musculation">Musculation</option>
                            <option value="cardio">Cardio</option>
                            <option value="technique">Technique</option>
                            <option value="recuperation">Récupération</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="session-volume">Volume d'entraînement (minutes)</label>
                        <input type="number" id="session-volume" min="0" max="300" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="session-intensity">Intensité perçue (RPE) - Échelle 1-10</label>
                        <div class="rating-scale" id="rpe-scale">
                            @for($i = 1; $i <= 10; $i++)
                                <div class="rating-option" data-value="{{ $i }}">{{ $i }}</div>
                            @endfor
                        </div>
                        <input type="hidden" id="session-rpe" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="session-load">Charge d'entraînement (calculée automatiquement)</label>
                        <input type="number" id="session-load" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="coach-notes">Observations du coach</label>
                        <textarea id="coach-notes" rows="3" placeholder="Notes sur la séance, technique, comportement..."></textarea>
                    </div>
                </div>
                
                <!-- Section Bien-être -->
                <div class="form-section">
                    <h3 class="form-section-title"><i class="fas fa-heartbeat"></i> Questionnaire de Bien-être</h3>
                    
                    @php
                        $scales = [
                            'sleep' => 'Qualité du sommeil (1 = très mauvaise, 10 = excellente)',
                            'fatigue' => 'Niveau de fatigue (1 = pas fatigué, 10 = épuisé)',
                            'pain' => 'Douleur musculaire (1 = aucune douleur, 10 = douleur intense)',
                            'stress' => 'Niveau de stress (1 = très détendu, 10 = très stressé)',
                            'mood' => 'Moral général (1 = très mauvais, 10 = excellent)'
                        ];
                    @endphp
                    
                    @foreach($scales as $key => $label)
                    <div class="form-group">
                        <label>{{ $label }}</label>
                        <div class="rating-scale" id="{{ $key }}-scale">
                            @for($i = 1; $i <= 10; $i++)
                                <div class="rating-option" data-value="{{ $i }}">{{ $i }}</div>
                            @endfor
                        </div>
                        <input type="hidden" id="{{ $key }}-level" required>
                    </div>
                    @endforeach
                    
                    <div class="form-group">
                        <label for="swimmer-notes">Commentaires du nageur</label>
                        <textarea id="swimmer-notes" rows="3" placeholder="Commentaires sur l'état général, motivation, problèmes spécifiques..."></textarea>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" id="cancel-form">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer les données</button>
                </div>
            </form>
        </div>
        
        <!-- Graphiques d'évolution du bien-être -->
        <div class="section mt-4">
            <h2 class="section-title"><i class="fas fa-chart-line"></i> Évolution du Bien-être</h2>
            <div class="card">
                <div class="chart-container">
                    <canvas id="wellnessEvolutionChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour ajouter un nouveau nageur -->
<div class="modal" id="new-swimmer-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Ajouter un nouveau nageur</h3>
            <button class="close-modal" id="close-modal">&times;</button>
        </div>
        <form id="new-swimmer-form">
            @csrf
            <div class="form-group">
                <label for="swimmer-name">Nom complet</label>
                <input type="text" id="swimmer-name" required>
            </div>
            <div class="form-group">
                <label for="swimmer-birthdate">Date de naissance</label>
                <input type="date" id="swimmer-birthdate" required>
            </div>
            <div class="form-group">
                <label for="swimmer-category">Catégorie</label>
                <select id="swimmer-category" required>
                    <option value="">Sélectionner une catégorie</option>
                    <option value="junior">Junior</option>
                    <option value="senior">Senior</option>
                    <option value="elite">Élite</option>
                </select>
            </div>
            <div class="form-group">
                <label for="swimmer-specialty">Spécialité</label>
                <select id="swimmer-specialty" required>
                    <option value="">Sélectionner une spécialité</option>
                    <option value="sprint">Sprint</option>
                    <option value="middle">Mi-distance</option>
                    <option value="long">Longue distance</option>
                    <option value="multiple">Multiple</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" id="cancel-swimmer">Annuler</button>
                <button type="submit" class="btn">Ajouter le nageur</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Copiez tout le CSS de votre fichier HTML ici */
    /* Je vais raccourcir pour la démo, mais vous devriez copier tout le CSS */
    :root {
        --primary: #2c3e50;
        --secondary: #3498db;
        --light: #ecf0f1;
        --dark: #34495e;
        --success: #2ecc71;
        --warning: #f39c12;
        --danger: #e74c3c;
        --info: #1abc9c;
    }
    
    .nav-tabs {
        display: flex;
        margin-bottom: 20px;
        background: white;
        border-radius: 10px;
        padding: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .nav-tab {
        padding: 12px 20px;
        cursor: pointer;
        border-radius: 5px;
        margin-right: 5px;
        transition: all 0.3s;
    }
    
    .nav-tab.active {
        background: var(--secondary);
        color: white;
    }
    
    .page {
        display: none;
    }
    
    .page.active {
        display: block;
    }
    
    /* Ajoutez tout le reste de votre CSS ici */
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Le JavaScript complet de votre fichier HTML
    // Je vais l'adapter pour Laravel
    const apiBaseUrl = '{{ url("/") }}';
    
    // Éléments du DOM
    const swimmerSelect = document.getElementById('swimmer-select');
    const formSwimmerSelect = document.getElementById('form-swimmer-select');
    const currentSwimmerName = document.getElementById('current-swimmer-name');
    const formSwimmerName = document.getElementById('form-swimmer-name');
    
    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        // Charger les données du nageur sélectionné
        loadSwimmerData(swimmerSelect.value);
        
        // Écouteurs d'événements
        swimmerSelect.addEventListener('change', function() {
            loadSwimmerData(this.value);
        });
        
        formSwimmerSelect.addEventListener('change', function() {
            updateFormSwimmer(this.value);
        });
        
        // Initialiser les autres fonctionnalités...
        initDashboard();
    });
    
    function loadSwimmerData(swimmerId) {
        fetch(`${apiBaseUrl}/dashboard/swimmer/${swimmerId}`)
            .then(response => response.json())
            .then(data => {
                updateDashboard(data);
                updateCharts(data);
            })
            .catch(error => {
                console.error('Erreur:', error);
            });
    }
    
    function updateDashboard(data) {
        // Mettre à jour l'interface avec les données
        currentSwimmerName.textContent = data.swimmer.name;
        
        // Mettre à jour les cartes de métriques
        updateMetricsCards(data);
    }
    
    function updateMetricsCards(data) {
        const cardsContainer = document.getElementById('dashboard-cards');
        
        // Générer le HTML des cartes avec les données
        cardsContainer.innerHTML = `
            <!-- Carte Bien-être -->
            <div class="card">
                <h2 class="card-title"><i class="fas fa-heartbeat"></i> Bien-être</h2>
                ${generateWellnessMetrics(data.wellness)}
            </div>
            
            <!-- Carte Charge d'Entraînement -->
            <div class="card">
                <h2 class="card-title"><i class="fas fa-chart-line"></i> Charge d'Entraînement</h2>
                ${generateTrainingMetrics(data.training)}
            </div>
        `;
    }
    
    function generateWellnessMetrics(wellness) {
        return `
            <div class="metric">
                <span class="metric-name">Sommeil</span>
                <span class="metric-value">${wellness.sleep ? wellness.sleep.toFixed(1) : 'N/A'}/10</span>
            </div>
            <div class="progress-bar">
                <div class="progress progress-success" style="width: ${(wellness.sleep || 0) * 10}%"></div>
            </div>
            
            <div class="metric">
                <span class="metric-name">Fatigue</span>
                <span class="metric-value">${wellness.fatigue ? wellness.fatigue.toFixed(1) : 'N/A'}/10</span>
            </div>
            <div class="progress-bar">
                <div class="progress progress-warning" style="width: ${(wellness.fatigue || 0) * 10}%"></div>
            </div>
            
            <!-- Ajoutez les autres métriques... -->
        `;
    }
    
    // Ajoutez toutes les autres fonctions JavaScript de votre fichier HTML
    // en les adaptant pour utiliser les API Laravel
</script>
@endpush