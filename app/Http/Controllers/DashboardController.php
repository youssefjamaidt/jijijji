<?php

namespace App\Http\Controllers;

use App\Models\Swimmer;
use App\Models\DailyData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $swimmers = $user->swimmers ?? collect(); // ← CORRECTION ICI
        $selectedSwimmer = $swimmers->first();
        
        return view('dashboard.index', compact('swimmers', 'selectedSwimmer'));
    }

    public function getSwimmerData($swimmerId)
    {
        $swimmer = Swimmer::where('user_id', Auth::id())->findOrFail($swimmerId);
        
        // Données de bien-être moyennes sur 7 jours
        $wellnessData = DailyData::where('swimmer_id', $swimmerId)
            ->where('date', '>=', now()->subDays(7))
            ->selectRaw('
                AVG(sleep_quality) as sleep,
                AVG(fatigue_level) as fatigue,
                AVG(pain_level) as pain,
                AVG(stress_level) as stress,
                AVG(mood_level) as mood
            ')
            ->first();

        // Données d'entraînement
        $trainingData = DailyData::where('swimmer_id', $swimmerId)
            ->where('date', '>=', now()->subDays(7))
            ->selectRaw('
                SUM(session_volume) as volume,
                AVG(session_rpe) as rpe,
                SUM(training_load) as load7
            ')
            ->first();

        $trainingData28 = DailyData::where('swimmer_id', $swimmerId)
            ->where('date', '>=', now()->subDays(28))
            ->sum('training_load');

        // Données historiques pour les graphiques
        $historicalData = DailyData::where('swimmer_id', $swimmerId)
            ->where('date', '>=', now()->subDays(15))
            ->orderBy('date')
            ->get(['date', 'sleep_quality', 'fatigue_level', 'pain_level', 'stress_level', 'mood_level']);

        return response()->json([
            'swimmer' => $swimmer,
            'wellness' => $wellnessData,
            'training' => [
                'volume' => $trainingData->volume ?? 0,
                'rpe' => round($trainingData->rpe ?? 0, 1),
                'load7' => $trainingData->load7 ?? 0,
                'load28' => $trainingData28
            ],
            'historical' => $historicalData
        ]);
    }

    public function storeDailyData(Request $request)
    {
        $request->validate([
            'swimmer_id' => 'required|exists:swimmers,id',
            'date' => 'required|date',
            'session_type' => 'required|string',
            'session_volume' => 'required|integer|min:0',
            'session_rpe' => 'required|integer|min:1|max:10',
            'sleep_quality' => 'required|integer|min:1|max:10',
            'fatigue_level' => 'required|integer|min:1|max:10',
            'pain_level' => 'required|integer|min:1|max:10',
            'stress_level' => 'required|integer|min:1|max:10',
            'mood_level' => 'required|integer|min:1|max:10',
        ]);

        // Vérifier que le nageur appartient à l'utilisateur
        $swimmer = Swimmer::where('user_id', Auth::id())->findOrFail($request->swimmer_id);

        // Calculer la charge d'entraînement
        $trainingLoad = $request->session_volume * $request->session_rpe;

        $dailyData = DailyData::updateOrCreate(
            [
                'swimmer_id' => $request->swimmer_id,
                'date' => $request->date
            ],
            [
                'session_type' => $request->session_type,
                'session_volume' => $request->session_volume,
                'session_rpe' => $request->session_rpe,
                'training_load' => $trainingLoad,
                'sleep_quality' => $request->sleep_quality,
                'fatigue_level' => $request->fatigue_level,
                'pain_level' => $request->pain_level,
                'stress_level' => $request->stress_level,
                'mood_level' => $request->mood_level,
                'coach_notes' => $request->coach_notes,
                'swimmer_notes' => $request->swimmer_notes
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Données enregistrées avec succès!',
            'data' => $dailyData
        ]);
    }

    public function storeSwimmer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'category' => 'required|string',
            'specialty' => 'required|string',
        ]);

        $swimmer = Swimmer::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'birth_date' => $request->birth_date,
            'category' => $request->category,
            'specialty' => $request->specialty,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nageur ajouté avec succès!',
            'swimmer' => $swimmer
        ]);
    }
}