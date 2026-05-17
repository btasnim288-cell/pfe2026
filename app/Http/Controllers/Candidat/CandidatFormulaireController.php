<?php

namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use App\Models\Candidat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidatFormulaireController extends Controller
{
    // Afficher le formulaire
    public function afficherFormulaire()
    {
        return view('candidat.formulaire');
    }

    // Enregistrer le formulaire
    public function enregistrerFormulaire(Request $request)
    {
        $request->validate([
            'Nom'               => 'required|string|max:100',
            'Prenom'            => 'required|string|max:100',
            'Ville'             => 'required|string|max:100',
            'Niveau_Etude'      => 'required|string',
            'Experience_Annees' => 'required|integer',
            'Competences'       => 'required|string',
            'contrat'           => 'required|string',
            'remote'            => 'required|string',
        ]);

        Auth::guard('candidat')->user()->update([
            'Nom'               => $request->Nom,
            'Prenom'            => $request->Prenom,
            'Ville'             => $request->Ville,
            'Niveau_Etude'      => $request->Niveau_Etude,
            'Experience_Annees' => $request->Experience_Annees,
            'Competences'       => $request->Competences,
            'contrat'           => $request->contrat,
            'remote'            => $request->remote,
            'profile_completed' => true,
        ]);

        return redirect()->route('candidat.dashboard')
                         ->with('success', 'Bienvenue ! 🎉');
    }

    // Upload CV
public function uploadCV(Request $request)
{
    $request->validate([
        'cv' => 'required|file|mimes:pdf,doc,docx|max:5120'
    ]);

    $candidat = Auth::guard('candidat')->user();
    $file     = $request->file('cv');

    $candidat->update([
        'cv_path' => $file->store('cvs', 'public'),
        'cv_nom'  => $file->getClientOriginalName(),
    ]);

    return redirect()->route('candidat.dashboard')  // ← était candidat.dashboard
                     ->with('success', '✅ CV téléchargé !');
}

   

    // ✅ NOUVEAU : Afficher le CV directement via PHP (sans storage:link)
public function voirCV()
{
    $candidat = Auth::guard('candidat')->user(); // ← plus besoin de $candidatId

    if (!$candidat->cv_path) {
        abort(404, 'Aucun CV trouvé.');
    }

    $path = storage_path('app/public/' . $candidat->cv_path);

    if (!file_exists($path)) {
        abort(404, 'Fichier introuvable sur le serveur.');
    }

    return response()->file($path, [
        'Content-Type'        => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . ($candidat->cv_nom ?? 'cv.pdf') . '"',
    ]);
}



public function telechargerCV()
{
    $candidat = Auth::guard('candidat')->user();

    if (!$candidat->cv_path) {
        abort(404, 'Aucun CV trouvé.');
    }

    $path = storage_path('app/public/' . $candidat->cv_path);

    if (!file_exists($path)) {
        abort(404, 'Fichier introuvable sur le serveur.');
    }

    return response()->download($path, $candidat->cv_nom ?? 'cv.pdf');
}
}
