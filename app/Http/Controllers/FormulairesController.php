<?php

namespace App\Http\Controllers;

use App\Models\FormulairesModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\ExcelExportService;

class FormulairesController extends Controller
{
    /**
     * Afficher la liste des formulaires
     */
    public function index()
{
    $user = Auth::user();

    if ($user->isDirecteur()) {
        // Directeur : tous les formulaires
        $formulaires = FormulairesModel::with('utilisateur')->get();

    } elseif ($user->isManager()) {
        // Manager : ses formulaires + ceux de ses agents
        $agentIds = $user->agents()->pluck('id');

        $formulaires = FormulairesModel::with('utilisateur')
            ->where('utilisateur_id', $user->id)
            ->orWhereIn('utilisateur_id', $agentIds)
            ->get();

    } else {
        // Agent : uniquement ses formulaires
        $formulaires = FormulairesModel::with('utilisateur')
            ->where('utilisateur_id', $user->id)
            ->get();
    }

    return view('template.PageFormulaire', compact('formulaires'));
}
    /**
     * Enregistrer un formulaire
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'code_ge' => 'required|digits:3',
            'noms_prenoms' => 'required|string',
            'indice' => 'required|boolean',
            'montant' => 'required|integer',
            'descriptif' => 'nullable|string',
            'statut' => 'required|string',
            'type_credit' => 'required|string',
            'duree' => 'required|string',
            'taux' => 'required|numeric|min:6|max:11',
            'probabilite_realisation' => 'required|numeric|min:50',
            'probabilite_probable' => 'required|numeric',
            'sort_operation' => 'required|string',
        ]);

       // L’ordonnateur = utilisateur connecté
        $data['utilisateur_id'] = Auth::id();
 try {
        FormulairesModel::create($data);
        return back()->with('success', 'Formulaire soumis avec succès');
    } catch (\Exception $e) {
        return back()->withInput()->withErrors(['error' => 'Erreur BDD : ' . $e->getMessage()]);
    }
}

    /**
     * Modifier un formulaire
     */
    public function update(Request $request, $id)
    {
        $formulaire = FormulairesModel::findOrFail($id);
        
    if ($formulaire->utilisateur_id !== Auth::id()) {
        return back()->with('error', 'Vous n’êtes pas autorisé à modifier ce formulaire.');
    }

        $formulaire->update($request->validate([
            'date' => 'required|date',
            'code_ge' => 'required|digits:3',
            'noms_prenoms' => 'required|string',
            'indice' => 'required|boolean',
            'montant' => 'required|integer',
            'descriptif' => 'nullable|string',
            'statut' => 'required|string',
            'type_credit' => 'required|string',
            'duree' => 'required|string',
            'taux' => 'required|numeric|min:6|max:11',
            'probabilite_realisation' => 'required|numeric|min:50',
            'probabilite_probable' => 'required|numeric',
            'sort_operation' => 'required|string',
        ]));

        return back()->with('success', 'Formulaire modifié avec succès');
    }

/**
 * détailler un formulaire
 */
    public function show($id)
    {
        $formulaire = FormulairesModel::with('utilisateur')->findOrFail($id);

        return view('template.FormulaireDetail', compact('formulaire'));
    }

    /**
     * Supprimer un formulaire
     */
    public function destroy($id)
    {
        FormulairesModel::destroy($id);

        return back()->with('success', 'Formulaire supprimé avec succès');
    }

    /* générer un formulaire en pdf */
    public function pdf($id)
{
    $formulaire = FormulairesModel::with('utilisateur')->findOrFail($id);

    $pdf = Pdf::loadView('template.pdf', compact('formulaire'))
              ->setPaper('A4', 'portrait');

    return $pdf->download('formulaire_'.$formulaire->id.'.pdf');
}

//exporter un fichier excel 
public function exportExcel($id, ExcelExportService $excelService)
{
    $formulaire = FormulairesModel::with('utilisateur')->findOrFail($id);

    return $excelService->exportFormulaire($formulaire);
}
}
