@extends('layouts.app')

@section('content')
<div class="tab-content active" id="training">
    <div class="card">
        <h3>Détails du Plan d'Entraînement</h3>
        <div class="scrollable-table">
            <table id="training-table">
                <!-- Le tableau sera généré par JavaScript -->
            </table>
        </div>
    </div>
    
    <div class="card">
        <h3>Répartition des Types d'Entraînement</h3>
        <div class="stats-container">
            @foreach($trainingPlan->training_types as $type)
            <div class="stat-card">
                <div class="stat-title">{{ $type['name'] }}</div>
                <div class="stat-value">{{ $type['percentage'] }}%</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $type['percentage'] }}%;"></div>
                </div>
                <div>{{ $type['distance'] }} KM</div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const trainingData = @json($trainingPlan->training_data);

    function generateTrainingTable() {
        const table = document.getElementById('training-table');
        table.innerHTML = '';
        
        // En-tête avec les mois
        let headerRow = document.createElement('tr');
        headerRow.innerHTML = '<th>Élément</th>';
        trainingData.months.forEach(month => {
            let monthWeeks = 0;
            if (month === "SEPT") monthWeeks = 5;
            else if (month === "OCT") monthWeeks = 4;
            else if (month === "NOV") monthWeeks = 4;
            else if (month === "DÉC") monthWeeks = 5;
            else if (month === "JAN") monthWeeks = 5;
            else if (month === "FÉV") monthWeeks = 4;
            else if (month === "MARS") monthWeeks = 5;
            else if (month === "AVR") monthWeeks = 4;
            else if (month === "MAI") monthWeeks = 5;
            else if (month === "JUIN") monthWeeks = 4;
            else if (month === "JUIL") monthWeeks = 5;
            else if (month === "AOÛT") monthWeeks = 4;
            
            headerRow.innerHTML += `<th colspan="${monthWeeks}">${month}</th>`;
        });
        table.appendChild(headerRow);
        
        // Ligne des jours d'entraînement
        let trainingDaysRow = document.createElement('tr');
        trainingDaysRow.innerHTML = '<td>Jours d\'entraînement</td>';
        trainingData.trainingDays.forEach(days => {
            trainingDaysRow.innerHTML += `<td class="training-days-cell">${days}</td>`;
        });
        table.appendChild(trainingDaysRow);
        
        // Ligne des séances d'entraînement
        let trainingSessionsRow = document.createElement('tr');
        trainingSessionsRow.innerHTML = '<td>Séances d\'entraînement</td>';
        trainingData.trainingSessions.forEach(sessions => {
            trainingSessionsRow.innerHTML += `<td>${sessions}</td>`;
        });
        table.appendChild(trainingSessionsRow);
        
        // Ligne des jours de compétition
        let competitionDaysRow = document.createElement('tr');
        competitionDaysRow.innerHTML = '<td>Jours de compétition</td>';
        trainingData.competitionDays.forEach(days => {
            if (days > 0) {
                competitionDaysRow.innerHTML += `<td class="competition-cell">${days}</td>`;
            } else {
                competitionDaysRow.innerHTML += '<td></td>';
            }
        });
        table.appendChild(competitionDaysRow);
    }

    document.addEventListener('DOMContentLoaded', function() {
        generateTrainingTable();
    });
</script>
@endsection