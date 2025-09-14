<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EpargneController extends Controller
{
    public function index()
    {
        return view('epargne');
    }

    public function calculer(Request $request)
    {
        $montant_objectif = $request->input('montant_objectif');
        $capital_initial = $request->input('capital_initial');

        $resultats = [
            '1an' => ($montant_objectif - $capital_initial) / 12,
            '2ans' => ($montant_objectif - $capital_initial) / 24,
            '3ans' => ($montant_objectif - $capital_initial) / 36,
        ];

        return view('affichage_age', ['resultats' => $resultats]);
    }
}
