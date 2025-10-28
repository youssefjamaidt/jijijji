@extends('layouts.app')

@section('content')
<div class="tab-content active" id="settings">
    <div class="card">
        <h3>Paramètres du Plan d'Entraînement</h3>
        <form id="settings-form" action="{{ route('training.updateSettings') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="category">Catégorie</label>
                <input type="text" id="category" name="category" value="{{ $trainingPlan->category }}" readonly class="form-control">
            </div>
            
            <div class="form-group">
                <label for="coach">Entraîneur</label>
                <input type="text" id="coach" name="coach" value="{{ $trainingPlan->coach }}" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="age_group">Groupe d'âge</label>
                <input type="text" id="age_group" name="age_group" value="{{ $trainingPlan->age_group }}" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="season">Saison</label>
                <input type="text" id="season" name="season" value="{{ $trainingPlan->season }}" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="training_days_per_week">Jours d'entraînement par semaine</label>
                <input type="number" id="training_days_per_week" name="training_days_per_week" value="{{ $trainingPlan->training_days_per_week }}" min="1" max="7" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="sessions_per_week">Séances d'entraînement par semaine</label>
                <input type="number" id="sessions_per_week" name="sessions_per_week" value="{{ $trainingPlan->sessions_per_week }}" min="1" max="5" class="form-control">
            </div>
            
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        </form>
    </div>
    
    <div class="card">
        <h3>Actions</h3>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button class="btn btn-primary" id="printBtn">Imprimer le Plan</button>
            <button class="btn btn-secondary" id="resetBtn">Réinitialiser</button>
            <button class="btn btn-primary" id="importBtn">Importer des Données</button>
            <form id="export-form" action="{{ route('training.export') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-primary">Exporter le Plan</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('printBtn').addEventListener('click', function() {
        window.print();
    });

    document.getElementById('resetBtn').addEventListener('click', function() {
        if (confirm('Êtes-vous sûr de vouloir réinitialiser toutes les données?')) {
            // Implémenter la réinitialisation
            fetch('{{ route("training.reset") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).then(response => {
                if (response.ok) {
                    location.reload();
                }
            });
        }
    });

    document.getElementById('importBtn').addEventListener('click', function() {
        alert('Fonctionnalité d\'import à implémenter');
    });
</script>
@endsection