<?php

namespace App\Http\Controllers;

use App\Models\TrainingPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrainingController extends Controller
{
    /**
     * Récupérer le plan d'entraînement de l'utilisateur connecté
     */
    private function getUserTrainingPlan()
    {
        $trainingPlan = TrainingPlan::where('user_id', Auth::id())->first();
        
        if (!$trainingPlan) {
            $trainingPlan = TrainingPlan::createDefaultForUser(Auth::id());
        }

        return $trainingPlan;
    }

    /**
     * Afficher la vue d'ensemble
     */
    public function index()
    {
        $trainingPlan = $this->getUserTrainingPlan();
        return view('training.overview', compact('trainingPlan'));
    }

    /**
     * Afficher le calendrier
     */
    public function calendar()
    {
        $trainingPlan = $this->getUserTrainingPlan();
        return view('training.calendar', compact('trainingPlan'));
    }

    /**
     * Afficher le plan d'entraînement
     */
    public function plan()
    {
        $trainingPlan = $this->getUserTrainingPlan();
        return view('training.plan', compact('trainingPlan'));
    }

    /**
     * Afficher les statistiques
     */
    public function stats()
    {
        $trainingPlan = $this->getUserTrainingPlan();
        return view('training.stats', compact('trainingPlan'));
    }

    /**
     * Afficher les paramètres
     */
    public function settings()
    {
        $trainingPlan = $this->getUserTrainingPlan();
        return view('training.settings', compact('trainingPlan'));
    }

    /**
     * Mettre à jour les paramètres
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'coach' => 'required|string|max:255',
            'age_group' => 'required|string|max:255',
            'season' => 'required|string|max:255',
            'training_days_per_week' => 'required|integer|min:1|max:7',
            'sessions_per_week' => 'required|integer|min:1|max:5',
        ]);

        $trainingPlan = $this->getUserTrainingPlan();
        $trainingPlan->fill($validated);
        $trainingPlan->save();

        return redirect()->route('training.settings')
            ->with('success', 'Paramètres mis à jour avec succès!');
    }

    /**
     * Réinitialiser les données
     */
    public function reset(Request $request)
    {
        $trainingPlan = $this->getUserTrainingPlan();
        
        // Réinitialiser aux valeurs par défaut
        $defaultData = TrainingPlan::getDefaultData();
        $trainingPlan->fill($defaultData);
        $trainingPlan->save();

        return redirect()->route('training.settings')
            ->with('success', 'Données réinitialisées avec succès!');
    }

    /**
     * Exporter le plan
     */
    public function export(Request $request)
    {
        return response()->json(['message' => 'Fonctionnalité d\'export à implémenter']);
    }
}