<?php
// ═══════════════════════════════════════════════════════
// app/Http/Controllers/Employeur/OffreController.php
// ═══════════════════════════════════════════════════════
namespace App\Http\Controllers\Employeur;

use App\Http\Controllers\Controller;
use App\Models\Offre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OffreController extends Controller
{
    private function eid(): int
    {
        return Auth::guard('employeur')->id();
    }

    public function index()
    {
        $offres = Offre::where('Entreprise_ID', $this->eid())
                       ->where('statut_admin', '!=', 'archivee')
                       ->orderByDesc('ID')
                       ->get();
        return view('employeur.offres.index', compact('offres'));
    }

    public function create()
    {
        return view('employeur.offres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Titre_Poste'            => 'required|string|max:100',
            'Ville'                  => 'required|string|max:100',
            'Competences_Requises'   => 'required|array|min:1',
            'Competences_Requises.*' => 'string|max:100',
            'Experience_Min'         => 'required|integer|min:0',
            'Salaire_Estime'         => 'nullable|integer|min:0',
        ], [
            'Titre_Poste.required'          => 'Le titre du poste est obligatoire.',
            'Ville.required'                => 'La ville est obligatoire.',
            'Competences_Requises.required' => 'Ajoutez au moins une compétence.',
            'Competences_Requises.min'      => 'Ajoutez au moins une compétence.',
            'Experience_Min.required'       => "L'expérience minimale est obligatoire.",
        ]);

        Offre::create([
            'Titre_Poste'          => $request->Titre_Poste,
            'Ville'                => $request->Ville,
            'Competences_Requises' => implode(', ', $request->Competences_Requises),
            'Experience_Min'       => $request->Experience_Min,
            'Salaire_Estime'       => $request->Salaire_Estime,
            'Entreprise_ID'        => $this->eid(),
            'statut_admin'         => 'en_attente',
        ]);

        return redirect()->route('employeur.offres.index')
            ->with('success', '✅ Offre soumise ! En attente de validation par l\'admin.');
    }

    public function edit($id)
    {
        $offre = Offre::where('ID', $id)->where('Entreprise_ID', $this->eid())->firstOrFail();
        return view('employeur.offres.edit', compact('offre'));
    }

    public function update(Request $request, $id)
    {
        $offre = Offre::where('ID', $id)->where('Entreprise_ID', $this->eid())->firstOrFail();

        $request->validate([
            'Titre_Poste'            => 'required|string|max:100',
            'Ville'                  => 'required|string|max:100',
            'Competences_Requises'   => 'required|array|min:1',
            'Competences_Requises.*' => 'string|max:100',
            'Experience_Min'         => 'required|integer|min:0',
            'Salaire_Estime'         => 'nullable|integer|min:0',
        ]);

        $offre->update([
            'Titre_Poste'          => $request->Titre_Poste,
            'Ville'                => $request->Ville,
            'Competences_Requises' => implode(', ', $request->Competences_Requises),
            'Experience_Min'       => $request->Experience_Min,
            'Salaire_Estime'       => $request->Salaire_Estime,
        ]);

        return redirect()->route('employeur.offres.index')
            ->with('success', '✅ Offre mise à jour !');
    }

    // ✅ NOUVEAU : Archiver une offre (remplace destroy)
    public function archiver($id)
    {
        Offre::where('ID', $id)
             ->where('Entreprise_ID', $this->eid())
             ->firstOrFail()
             ->update(['statut_admin' => 'archivee']);

        return redirect()->route('employeur.offres.index')
            ->with('success', '📦 Offre archivée avec succès.');
    }

    public function destroy($id)
    {
        Offre::where('ID', $id)->where('Entreprise_ID', $this->eid())->firstOrFail()->delete();
        return redirect()->route('employeur.offres.index')
            ->with('success', '✅ Offre supprimée !');
    }
}
