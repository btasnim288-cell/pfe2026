<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offre;

class AdminOffreController extends Controller
{
    public function index()
    {
        $offresEnAttente = Offre::with('employeur')
            ->where('statut_admin', 'en_attente')
            ->orderByDesc('ID')
            ->get();

        return view('admin.offres.validation', compact('offresEnAttente'));
    }

    public function approuver($id)
    {
        $offre = Offre::findOrFail($id);
        $offre->statut_admin = 'approuvee';
        $offre->save();

        return back()->with('success', '✅ Offre approuvée et visible aux candidats.');
    }

    public function rejeter($id)
    {
        $offre = Offre::findOrFail($id);
        $offre->statut_admin = 'rejetee';
        $offre->save();

        return back()->with('error', '❌ Offre rejetée.');
    }
}