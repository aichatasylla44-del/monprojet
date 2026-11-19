@extends('template.include')

@section('title','Gestion des utilisateurs')

@section('content')

    <style>
        body {
            background: #f5f5f5;
            font-family: "Poppins", sans-serif;
        }

        /* BANDEAU HAUT */
        .brand-header {
            background: linear-gradient(90deg, #d00000, #ffba08);
            padding: 20px;
            font-size: 26px;
            font-weight: bold;
            color: white;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        /* TABLEAU */
        .table thead {
            background: #d00000;
            color: white;
        }
        .card {
            border: 2px solid #ffba08;
        }

        /* BOUTONS */
        .btn-add { background: #d00000; color: white; font-weight: 600; }
        .btn-edit { background: #ffba08; color: black; font-weight: 600; }
        .btn-delete { background: #111; color: white; }
        .btn-add:hover { background: #9e0000; }
        .btn-edit:hover { background: #ffd447; }

        /* MODALS */
        .modal-content {
            background: white !important;
            color: black !important;
            border-radius: 10px;
        }
        .modal-header {
            background: #ffba08;
            color: black !important;
            font-weight: bold;
        }

        /* MESSAGES SESSION */
        .alert-custom {
            animation: fadeInDown 0.8s ease;
            border-left: 5px solid #ffba08;
            background: #fff3cd;
            font-weight: 600;
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

    <!-- BANNIÈRE -->
    <div class="brand-header">
        <i class="fa fa-users"></i> Gestion des Utilisateurs
    </div>

    <div class="container py-5">

        <!-- BOUTON AJOUT -->
        <button class="btn btn-add mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fa fa-user-plus"></i> Ajouter un utilisateur
        </button>

        <!-- TABLEAU -->
        <div class="card shadow-lg">
            <div class="card-body">

                <h4 class="mb-3">
                    <i class="fa fa-list"></i> Liste des utilisateurs
                </h4>

                <table class="table table-hover text-center align-middle" id="utilisateursTable">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Email</th>
                            <th>Code GE</th>
                            <th>Rôle</th>
                            <th>Manager</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($utilisateurs as $u)
                            <tr>
                                <td>{{ $u->nom }}</td>
                                <td>{{ $u->prenom }}</td>
                                <td>{{ $u->email }}</td>
                                <td>{{ $u->code_ge }}</td>
                                <td>{{ $u->role->role_nom }}</td>
                                <td>{{ $u->manager ? $u->manager->prenom . ' ' . $u->manager->nom : 'Aucun' }}</td>

                                <td>
                                    <button class="btn btn-sm btn-edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal{{ $u->id }}">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- MODAL EDIT -->
                            <div class="modal fade" id="editModal{{ $u->id }}">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5><i class="fa fa-edit"></i> Modifier utilisateur</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <form method="POST" action="{{ route('utilisateurs.update', $u->id) }}">
                                            @csrf
                                            @method('PUT')

                                            <div class="modal-body">
                                                <div class="row g-3">

                                                    <div class="col-md-6">
                                                        <label>Nom</label>
                                                        <input type="text" name="nom" class="form-control" value="{{ $u->nom }}">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>Prénom</label>
                                                        <input type="text" name="prenom" class="form-control" value="{{ $u->prenom }}">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>Email</label>
                                                        <input type="email" name="email" class="form-control" value="{{ $u->email }}">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>Mot de passe</label>
                                                       <input type="password" name="password" class="form-control" placeholder="Nouveau mot de passe ">
                                                    </div>


                                                    <div class="col-md-6">
                                                        <label>Code GE</label>
                                                        <input type="number" name="code_ge" class="form-control" value="{{ $u->code_ge }}" max="999">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>Rôle</label>
                                                        <select name="role_id" class="form-select">
                                                            @foreach($roles as $r)
                                                                <option value="{{ $r->id }}" {{ $u->role_id == $r->id ? 'selected' : '' }}>
                                                                    {{ $r->role_nom }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>Manager</label>
                                                        <select name="manager_id" class="form-select">
                                                            <option value="">Aucun</option>
                                                            @foreach($managers as $m)
                                                                <option value="{{ $m->id }}" {{ $u->manager_id == $m->id ? 'selected' : '' }}>
                                                                   {{ $m->prenom }} {{ $m->nom }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button class="btn btn-edit">Enregistrer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL AJOUT -->
    <div class="modal fade" id="addModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5><i class="fa fa-user-plus"></i> Ajouter un utilisateur</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form method="POST" action="{{ route('utilisateurs.store') }}">
                    @csrf

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label>Nom</label>
                                <input type="text" name="nom" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label>Prénom</label>
                                <input type="text" name="prenom" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label>Mot de passe</label>
                                <input type="password" name="password" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label>Code GE</label>
                                <input type="number" name="code_ge" class="form-control" max="999">
                            </div>

                            <div class="col-md-6">
                                <label>Rôle</label>
                                <select class="form-select" name="role_id">
                                    @foreach($roles as $r)
                                        <option value="{{ $r->id }}">{{ $r->role_nom }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label>Manager</label>
                                <select class="form-select" name="manager_id">
                                    <option value="">Aucun</option>
                                    @foreach($managers as $m)
                                        <option value="{{ $m->id }}">{{ $m->prenom }} {{ $m->nom }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-add">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        // filtrage par la barre de recherche qui se trouve dans include.blade.php
document.getElementById("searchInput").addEventListener("keyup", function () {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#utilisateursTable tbody tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
    </script>
@endsection
