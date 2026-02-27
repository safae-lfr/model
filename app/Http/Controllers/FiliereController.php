<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Récupérer toutes les filieres depuis la table 'filieres'= select* from filieres
        $data=Filiere::all();
        return View('filieres.index',compact('data'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('filieres.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'nom' => 'required|string|max:100',
            'nbr_groupe' => 'required|integer',
        ]);

        // Enregistrement
        Filiere::create([
            'nom' => $request->nom,
            'nbr_groupe' => $request->nbr_groupe,
        ]);

        return redirect()->route('filieres.index');    }

    /**
     * Display the specified resource.
     */
    //$filiere contient toutes les infos de la ligne correspondante dans la DB
    public function show(Filiere $filiere)
    {
    return view('filieres.show', compact('filiere'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Filiere $filiere)
    {
         // Envoie la filière à la vue pour remplir le formulaire
    return view('filieres.edit', compact('filiere'));
    }

    /**
     * Update the specified resource in storage.
     */
    /*Request $request pour récupérer les données du formulaire envoyé par l’utilisateur.*/
    public function update(Request $request, Filiere $filiere)
    {
         // Validation
    $request->validate([
        'nom' => 'required|string|max:255',
        'nbr_groupe' => 'required|integer',
    ]);

    // Mise à jour
    $filiere->update([
        'nom' => $request->nom,
        'nbr_groupe' => $request->nbr_groupe,
    ]);

    return redirect()->route('filieres.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Filiere $filiere)
    {
        //
        $filiere->delete();
// Redirige vers la liste avec un message optionnel
    return redirect()->route('filieres.index');       
    }
}
