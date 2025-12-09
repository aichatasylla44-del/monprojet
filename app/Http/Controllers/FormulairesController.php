<?php

namespace App\Http\Controllers;

use App\Models\FormulairesModel;
use App\Models\UtilisateursModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FormulairesController extends Controller
{
    public function index()
    {
        $formulaires = Formulairesmodel::with('utilisateur')->latest()->get();
        return view('template.PageFormulaire', compact('formulaires'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'ordonnanceur' => 'required',
            'code_ge' => 'required|digits:3',
            'noms_prenoms' => 'required|string',
            'indice' => 'required|boolean',
            'montant' => 'required|integer',
            'descriptif' => 'nullable',
            'statut' => 'required',
            'type_credit' => 'required',
            'duree' => 'required',
            'taux' => 'required|numeric|min:6|max:11',
            'probabilite_realisation' => 'required|numeric|min:50',
            'probabilite_probable' => 'required|numeric',
            'sort_operation' => 'required'
        ]);

        $data['utilisateur_id'] = Auth::id();

        Formulaires::create($data);

        return back()->with('success', 'Formulaire soumis avec succès');
    }

    public function update(Request $request, $id)
    {
        $formulaire = Formulaires::findOrFail($id);

        $formulaire->update($request->all());

        return back()->with('success', 'Formulaire modifié avec succès');
    }

    public function destroy($id)
    {
        Formulaires::destroy($id);

        return back()->with('success', 'Formulaire supprimé avec succès');
    }
}
