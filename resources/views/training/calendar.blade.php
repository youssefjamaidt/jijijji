@extends('layouts.app')

@section('title', 'Calendrier - Planification d\'Entraînement')

@section('content')
<div class="tab-content active" id="calendar">
    <div class="card">
        <h3>Calendrier Annuel d'Entraînement</h3>
        <div class="scrollable-table">
            <table id="calendar-table">
                <!-- Le tableau sera généré par JavaScript -->
            </table>
        </div>
        <div class="legend">
            <div class="legend-item">
                <div class="legend-color" style="background-color: #fff3e0;"></div>
                <span>Compétitions</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background-color: #e8f5e9;"></div>
                <span>Périodes</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background-color: #f3e5f5;"></div>
                <span>Phases</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background-color: #e0f2f1;"></div>
                <span>Mésocycles</span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Données du plan d'entraînement
    const trainingData = @json($trainingPlan->training_data);

    // Fonction pour générer le tableau du calendrier
    function generateCalendarTable() {
        const table = document.getElementById('calendar-table');
        table.innerHTML = '';
        
        // En-tête avec les mois
        let headerRow = document.createElement('tr');
        headerRow.innerHTML = '<th>Élément</th>';
        trainingData.months.forEach(month => {
            // Compter le nombre de semaines par mois (approximatif)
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
        
        // Ligne des semaines
        let weekRow = document.createElement('tr');
        weekRow.innerHTML = '<td>Semaines</td>';
        trainingData.weeks.forEach(week => {
            weekRow.innerHTML += `<td>${week}</td>`;
        });
        table.appendChild(weekRow);
        
        // Ligne des compétitions
        let competitionRow = document.createElement('tr');
        competitionRow.innerHTML = '<td>Compétitions</td>';
        trainingData.competitions.forEach(competition => {
            if (competition) {
                competitionRow.innerHTML += `<td class="competition-cell">${competition}</td>`;
            } else {
                competitionRow.innerHTML += '<td></td>';
            }
        });
        table.appendChild(competitionRow);
        
        // Ligne des périodes
        let periodRow = document.createElement('tr');
        periodRow.innerHTML = '<td>Périodes</td>';
        trainingData.periods.forEach(period => {
            if (period) {
                periodRow.innerHTML += `<td class="period-cell">${period}</td>`;
            } else {
                periodRow.innerHTML += '<td></td>';
            }
        });
        table.appendChild(periodRow);
        
        // Ligne des phases
        let phaseRow = document.createElement('tr');
        phaseRow.innerHTML = '<td>Phases</td>';
        trainingData.phases.forEach(phase => {
            if (phase) {
                phaseRow.innerHTML += `<td class="phase-cell">${phase}</td>`;
            } else {
                phaseRow.innerHTML += '<td></td>';
            }
        });
        table.appendChild(phaseRow);
        
        // Ligne des mésocycles
        let mesocycleRow = document.createElement('tr');
        mesocycleRow.innerHTML = '<td>Mésocycles</td>';
        trainingData.mesocycles.forEach(mesocycle => {
            if (mesocycle) {
                mesocycleRow.innerHTML += `<td class="mesocycle-cell">${mesocycle}</td>`;
            } else {
                mesocycleRow.innerHTML += '<td></td>';
            }
        });
        table.appendChild(mesocycleRow);
    }

    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        generateCalendarTable();
    });
</script>
@endpush
@endsection