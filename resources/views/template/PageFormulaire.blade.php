@extends('template.include')

@section('title','Soumission des formulaires')

@section('content')
<style>
body {
    background: #f5f5f5;
    font-family: "Poppins", sans-serif;
}

/* BANDEAU */
.brand-header {
    background: linear-gradient(90deg, #d00000, #ffba08);
    padding: 20px;
    font-size: 26px;
    font-weight: bold;
    color: white;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

/* TABLE */
.table thead {
    background: #d00000;
    color: white;
}
.card {
    border: 2px solid #ffba08;
}

/* BOUTONS */
.btn-add {
    background: #d00000;
    color: white;
    font-weight: 600;
}
.btn-edit {
    background: #ffba08;
    color: black;
    font-weight: 600;
}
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
    color: black;
    font-weight: bold;
}

/* ALERT */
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

<div class="brand-header">
    <i class="fa fa-file-alt"></i> Gestion des formulaires
</div>

<div class="container py-5">

@if(session('success'))
<div class="alert alert-custom mt-2 shadow">
    <i class="fa fa-check-circle"></i> {{ session('success') }}
</div>
@endif

<button class="btn btn-add mb-3" data-bs-toggle="modal" data-bs-target="#addForm">
    <i class="fa fa-plus"></i> Nouveau formulaire
</button>

<div class="card shadow-lg">
<div class="card-body">

<h4 class="mb-3">
    <i class="fa fa-file-alt"></i> Liste des formulaires
</h4>

<table class="table table-hover text-center align-middle">
<thead>
<tr>
    <th>Date</th>
    <th>Nom & Prénoms</th>
    <th>Montant</th>
    <th>Statut</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
@foreach($formulaires as $f)
<tr>
    <td>{{ $f->date }}</td>
    <td>{{ $f->noms_prenoms }}</td>
    <td>{{ number_format($f->montant) }} FCFA</td>
    <td>{{ $f->statut }}</td>
    <td>
        <button class="btn btn-sm btn-edit" data-bs-toggle="modal" data-bs-target="#edit{{ $f->id }}">
            <i class="fa fa-edit"></i>
        </button>
    </td>
</tr>
@endforeach
</tbody>
</table>

</div>
</div>

</div>

<div class="modal fade" id="addForm">
     <div class="modal-dialog modal-xl"> 
        <div class="modal-content">
             <div class="modal-header bg-warning">
                 <h5><i class="fa fa-file-circle-plus"></i> Soumission formulaire</h5>
                  <button class="btn-close" data-bs-dismiss="modal"></button>
                 </div> 

                 <form method="POST" action="{{ route('formulaires.store') }}">
                     @csrf 
                     <div class="modal-body"> <div class="row g-3">

                         <div class="col-md-4"> <label>Date</label> 
                         <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}">
                         </div> 
                         <div class="col-md-4">
                             <label>Ordonnateur</label> 
                             <select name="ordonnanceur" class="form-select"> 
                                <option>Directeur</option> 
                                <option>Manager</option> 
                                <option>Agent</option> 
                            </select>
                         </div> 

                         <div class="col-md-4"> 
                            <label>Code GE</label>
                             <input type="number" max="999" class="form-control" name="code_ge"> 
                         </div> 

                            <div class="col-md-6">
                                 <label>Nom & Prénoms</label>
                                  <input type="text" class="form-control" name="noms_prenoms">
                            </div>
                                  <div class="col-md-6">
                                    <label>Indice</label><br>
                                     <input type="radio" name="indice" value="1" onclick="showIndice(true)"> Oui
                                      <input type="radio" name="indice" value="0" onclick="showIndice(false)" checked> Non 
                                    </div> 

                                    <div id="indiceBox" class="col-md-6 d-none">
                                         <label>Indice valeur</label>
                                         <input type="number" max="999999" class="form-control">
                                    </div>
                                    
                                    <div class="col-md-6">
                                             <label>Montant</label>
                                              <input type="number" name="montant" class="form-control">
                                    </div>

                                    <div class="col-md-6">
                                         <label>Taux (%)</label>
                                         <input type="number" step="0.1" min="6" max="11" name="taux" id="taux" class="form-control">
                                    </div>

                                        <div class="col-md-6">
                                             <label>Durée</label>
                                              <select name="duree" id="duree" class="form-select" onchange="calcProbable()">
                                                 <option value="12">1-24 mois</option>
                                                  <option value="60">25-120 mois</option>
                                                   <option value="180">121-240 mois</option>
                                                 </select>
                                        </div> 

                                        <div class="col-md-6">
                                             <label>Probabilité probable</label> 
                                             <input type="text" readonly name="probabilite_probable" id="probable" class="form-control">
                                        </div>

                                        <div class="col-md-12">
                                             <label>Descriptif</label> 
                                             <textarea class="form-control" name="descriptif"></textarea>
                                        </div>
                                     </div>
                                     </div> 
                                     <div class="modal-footer">
                                         <button class="btn btn-add">Enregitrer</button>
                                         </div>

                                            </form>
                                                </div>
                                                 </div>
                                                    </div>
<script>
function showIndice(show){
    document.getElementById('indiceBox').classList.toggle('d-none', !show);
}

function calcProbable(){
    let montant = document.querySelector('[name=montant]')?.value || 0;
    let duree = document.getElementById('duree').value;
    let taux = document.getElementById('taux')?.value || 0;

    let result = ((montant * duree * taux) / 12).toFixed(2);
    document.getElementById('probable').value = result;
}
</script>

@endsection