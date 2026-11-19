<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RolesModel;

class AuthController extends Controller
{

    public function index()
    {
        return view('template.Login');
    }

    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::attempt($credentials, true)) {
    $request->session()->regenerate();
    

    $role = strtolower(Auth::user()->role->role_nom);

return match ($role) {
    'agent' => redirect()->route('template.PageFormulaire')->with('success', 'Connexion réussie. Bienvenue !'),
    'manager' => redirect()->route('template.PageAccueil')->with('success', 'Connexion réussie. Bienvenue !'),
    'directeur' => redirect()->route('utilisateurs.index')->with('success', 'Connexion réussie. Bienvenue !'),
    default => abort(403, 'Rôle non autorisé'),
};


}


    return back()->withErrors([
        'email' => 'Identifiants incorrects'
    ]);
}
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('template.login');
    }
}

