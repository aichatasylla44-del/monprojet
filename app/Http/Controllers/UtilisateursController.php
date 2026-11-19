<?php

namespace App\Http\Controllers;

use App\Models\UtilisateursModel;
use App\Models\RolesModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UtilisateursController extends Controller
{
    public function index()
    {
        // Charger la relation manager + role
        $utilisateurs = UtilisateursModel::with(['manager', 'role'])->get();

        // Charger les rôles
        $roles = RolesModel::all();

        $managers = UtilisateursModel::where('role_id', 2)->get(); // Managers

        return view('template.PageUtilisateur', compact('utilisateurs', 'roles','managers'));
    }

    public function create()
    {
        $managers = UtilisateursModel::where('role_id', 2)->get(); // Rôle manager
        $roles = RolesModel::all();

        return view('template.UtilisateurCreer', compact('managers', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'      => 'required',
            'prenom'   => 'required',
            'email'    => 'required|email|unique:utilisateurs',
            'password' => 'required|min:6',
            'role_id'  => 'required',
            'code_ge'  => 'required|max:3'
        ]);

        $managerId = null;

        if ($request->role_id == 1) { 
            $managerId = $request->manager_id;
        }

        UtilisateursModel::create([
            'nom'        => $request->nom,
            'prenom'     => $request->prenom,
            'code_ge'    => $request->code_ge,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role_id'    => $request->role_id,
            'manager_id' => $request->manager_id
        ]);

        return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur ajouté avec succès');
    }

    public function edit($id)
    {
        $utilisateur = UtilisateursModel::findOrFail($id);
        $managers = UtilisateursModel::where('role_id', 2)->get();
        $roles = RolesModel::all();

        return view('template.UtilisateurModifier', compact('utilisateur', 'managers', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $utilisateur = UtilisateursModel::findOrFail($id);

        $managerId = null;

if ($request->role_id == 1) {
    $managerId = $request->manager_id;
}


        $utilisateur->update([
            'nom'        => $request->nom,
            'prenom'     => $request->prenom,
            'code_ge'    => $request->code_ge,
            'email'      => $request->email,
            'role_id'    => $request->role_id,
            'manager_id' => $request->manager_id
        ]);

        return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur modifié avec succès');
    }

// Suppression
// public function destroy($id)
// {
// UtilisateursModel::destroy($id);
// return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur supprimé avec succès');
// }
}
