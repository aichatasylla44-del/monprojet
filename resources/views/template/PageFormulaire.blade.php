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
    background: #ff0000ff;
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

.duree-slider {
    accent-color: #d00000;
    transition: all 0.3s ease;
}

#dureeValue {
    transition: transform 0.3s ease, background 0.3s ease;
}

.range-animate {
    transform: scale(1.1);
}
</style>

<div class="brand-header">
    <i class="fa fa-file-alt"></i> Gestion des formulaires
</div>

<div class="container py-5">

<button class="btn btn-add mb-3" data-bs-toggle="modal" data-bs-target="#addForm">
    <i class="fa fa-plus"></i> Nouveau formulaire
</button>

<div class="card shadow-lg">
<div class="card-body">

<h4 class="mb-3">
    <i class="fa fa-file-alt"></i> Liste des formulaires
</h4>

<table class="table table-hover text-center align-middle" id="formulairesTable">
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
    <td>{{ $f->date ? \Carbon\Carbon::parse($f->date)->format('d/m/Y') : '-' }}</td>
    <td>{{ $f->utilisateur->nom }} {{ $f->utilisateur->prenom }}</td>
    <td>{{ number_format($f->montant) }} FCFA</td>
    <td>{{ $f->statut }}</td>
    <td>
        @if(Auth::id() === $f->utilisateur_id)
        <button class="btn btn-sm btn-edit" data-bs-toggle="modal" data-bs-target="#edit{{ $f->id }}" 
        title="modifier">
            <i class="fa fa-edit"></i>
        </button>
        @endif

        <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#detail{{ $f->id }}"
        title="détailler">
            <i class="fa fa-eye"></i>
        </button>
    </td>
</tr>
@endforeach
</tbody>
</table>

</div>
</div>

</div>

@foreach($formulaires as $f)
 <!-- MODAL DETAIL -->
<div class="modal fade" id="detail{{ $f->id }}" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fa fa-file-alt"></i> Détail du formulaire
                </h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- BODY -->
            <div class="modal-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <strong>Date :</strong>
                        {{ \Carbon\Carbon::parse($f->date)->format('d/m/Y') }}
                    </div>

                    <div class="col-md-6">
                        <strong>Ordonnateur :</strong>
                        {{ $f->utilisateur->nom }} {{ $f->utilisateur->prenom }}
                    </div>

                    <div class="col-md-6">
                        <strong>Code GE :</strong> {{ $f->code_ge }}
                    </div>

                    <div class="col-md-6">
                        <strong>Nom & Prénoms :</strong> {{ $f->noms_prenoms }}
                    </div>

                    <div class="col-md-6">
                        <strong>Montant :</strong>
                        {{ number_format($f->montant) }} FCFA
                    </div>

                    <div class="col-md-6">
                        <strong>Taux :</strong> {{ $f->taux }} %
                    </div>

                    <div class="col-md-6">
                        <strong>Durée :</strong> {{ $f->duree }} mois
                    </div>

                    <div class="col-md-6">
                        <strong>Indice :</strong>
                        {{ $f->indice ? 'Oui' : 'Non' }}
                    </div>

                    <div class="col-md-6">
                        <strong>Probabilité réalisation :</strong>
                        {{ $f->probabilite_realisation }} %
                    </div>

                    <div class="col-md-6">
                        <strong>Probabilité probable :</strong>
                        {{ number_format($f->probabilite_probable, 2) }}
                    </div>

                    <div class="col-md-6">
                        <strong>Type de crédit :</strong>
                        {{ $f->type_credit }}
                    </div>

                    <div class="col-md-6">
                        <strong>Statut :</strong>
                        <span class="badge bg-warning text-dark">
                            {{ $f->statut }}
                        </span>
                    </div>

                    <div class="col-md-6">
                        <strong>Sort de l’opération :</strong>
                        {{ $f->sort_operation }}
                    </div>

                    <div class="col-md-12">
                        <strong>Descriptif :</strong>
                        <div class="border rounded p-2 bg-light mt-1">
                            {{ $f->descriptif ?? '—' }}
                        </div>
                    </div>

                </div>
            </div>

            <!-- FOOTER -->
            <div class="modal-footer justify-content-between">

                <!-- PDF -->
                <a href="{{ route('formulaires.pdf', $f->id) }}"
                    class="btn btn-danger">
                    <i class="fa fa-file-pdf"></i> Générer PDF
                </a>

                <!--EXCEL -->
                <a href="{{ route('formulaires.excel', $f->id) }}"
                class="btn btn-success">
                    <i class="fa fa-file-excel"></i> Export Excel
                </a>

            </div>

        </div>
    </div>
</div>
@endforeach


<!--FORMULAIRE DE MODIFICATION -->
@foreach($formulaires as $f)
<div class="modal fade" id="edit{{ $f->id }}" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header bg-warning">
                <h5>
                    <i class="fa fa-edit"></i> Modifier le formulaire
                </h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('formulaires.update', $f->id) }}">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-4">
                            <label>Date</label>
                            <input type="date" name="date"
                                   value="{{ $f->date }}"
                                   class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label>Code GE</label>
                            <input type="number" name="code_ge"
                                   value="{{ $f->code_ge }}"
                                   class="form-control">
                        </div>


                        <div class="col-md-6">
                            <label>Nom & Prénoms</label>
                            <input type="text" name="noms_prenoms"
                                value="{{ $f->noms_prenoms }}"
                                class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label>Indice</label><br>
                            <input type="radio" name="indice" value="1"
                                onclick="toggleIndiceEdit({{ $f->id }}, true)"
                                {{ $f->indice ? 'checked' : '' }}> Oui

                                <input type="radio" name="indice" value="0"
                                onclick="toggleIndiceEdit({{ $f->id }}, false)"
                                {{ !$f->indice ? 'checked' : '' }}> Non
                        </div>

                        <div id="indiceBox{{ $f->id }}"
                            class="col-md-6 {{ $f->indice ? '' : 'd-none' }}">
                            <label>Indice valeur</label>
                            <input type="number" class="form-control"
                                name="indice_valeur"
                                value="{{ $f->indice_valeur ?? '' }}">
                        </div>


                        <div class="col-md-12">
                            <label>Descriptif</label>
                            <textarea name="descriptif" class="form-control">{{ $f->descriptif }}</textarea>
                        </div>

                        <div class="col-md-4">
                            <label>Taux (%)</label>
                            <input type="number" step="0.1" min="6" max="11"
                            name="taux"
                            id="taux{{ $f->id }}"
                            value="{{ $f->taux }}"
                            class="form-control"
                            oninput="calcProbableEdit({{ $f->id }})">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">
                                Durée (en mois) :
                                <span id="dureeValue{{ $f->id }}" class="badge bg-success">
                                    {{ $f->duree }} mois
                                </span>
                            </label>

                            <input type="range"
                                class="form-range"
                                id="duree{{ $f->id }}"
                                name="duree"
                                min="1"
                                max="240"
                                value="{{ $f->duree }}"
                                oninput="updateDureeEdit({{ $f->id }}, this.value); calcProbableEdit({{ $f->id }})">
                        </div>

                        <div class="progress mt-2" style="height:12px">
                            <div id="dureeProgress{{ $f->id }}"
                                class="progress-bar bg-success"
                                style="width: {{ ($f->duree/240)*100 }}%">
                            </div>
                        </div>


                        <div class="col-md-4">
                            <label>Probabilité probable</label>
                           <input type="text"
                            readonly
                            name="probabilite_probable"
                            id="probable{{ $f->id }}"
                            value="{{ $f->probabilite_probable }}"
                            class="form-control">

                        </div>

                        <div class="col-md-6">
                            <label>Probabilité réalisation (%)</label>
                            <input type="number" min="50" max="100" step="0.1"
                                name="probabilite_realisation"
                                value="{{ $f->probabilite_realisation }}"
                                class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label>Sort de l'opération</label>
                            <select name="sort_operation" class="form-select">
                                <option {{ $f->sort_operation=='Accord partiel'?'selected':'' }}>Accord partiel</option>
                                <option {{ $f->sort_operation=='Accord total'?'selected':'' }}>Accord total</option>
                                <option {{ $f->sort_operation=='Refus'?'selected':'' }}>Refus</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label>Montant</label>
                            <input type="number"
                            name="montant"
                            id="montant{{ $f->id }}"
                            value="{{ $f->montant }}"
                            class="form-control"
                            oninput="calcProbableEdit({{ $f->id }})">

                        </div>

                        <div class="col-md-6">
                            <label>Statut</label>
                            <select name="statut" class="form-select">
                                <option {{ $f->statut=='En cours'?'selected':'' }}>En cours</option>
                                <option {{ $f->statut=='Traité'?'selected':'' }}>Traité</option>
                                <option {{ $f->statut=='Validé'?'selected':'' }}>Validé</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label>Type de crédit</label>
                            <select name="type_credit" class="form-select">
                                <option {{ $f->type_credit=='Court terme'?'selected':'' }}>Court terme</option>
                                <option {{ $f->type_credit=='Moyen terme'?'selected':'' }}>Moyen terme</option>
                                <option {{ $f->type_credit=='Long terme'?'selected':'' }}>Long terme</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-warning">
                        <i class="fa fa-save"></i> Mettre à jour
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endforeach

<!--FORMULAIRE D'AJOUT -->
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
                            <input type="text"
                                class="form-control"
                                value="{{ Auth::user()->nom }} {{ Auth::user()->prenom }}"
                                readonly>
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
                                              <input type="number" name="montant" class="form-control" oninput="calcProbable()">
                                    </div>

                                     <div class="col-md-12">
                                             <label>Descriptif</label> 
                                             <textarea class="form-control" name="descriptif"></textarea>
                                    </div>

                                    <div class="col-md-6">
                                         <label>Taux (%)</label>
                                         <input type="number" step="0.1" min="6" max="11" name="taux" id="taux" class="form-control"
                                         oninput="calcProbable()">
                                    </div>

                                       <div class="col-md-12">
                                    <label class="form-label fw-bold">
                                        Durée (en mois) :
                                        <span id="dureeValue" class="badge bg-success">12 mois</span>
                                    </label>

                                    <input type="range"
                                        class="form-range"
                                        id="duree"
                                        name="duree"
                                        min="1"
                                        max="240"
                                        value="12"
                                        oninput="updateDuree(this.value); calcProbable();">
                                </div>

                                <!-- BARRE DE PROGRESSION -->
                                <div class="progress mt-2" style="height: 12px; border-radius: 10px;">
                                    <div id="dureeProgress" class="progress-bar bg-success" style="width: 5%"></div>
                                </div>

                                <div class="d-flex justify-content-between small text-muted mt-1">
                                    <span>1–24</span>
                                    <span>25–120</span>
                                    <span>121–240</span>
                                </div>

                                        <div class="col-md-6">
                                             <label>Probabilité probable</label> 
                                             <input type="text" readonly name="probabilite_probable" id="probable" class="form-control">
                                        </div>

                                        <div class="col-md-6">
                                             <label>Probabilité réalisation</label> 
                                             <input type="number" name="probabilite_realisation" placeholder="A partir de 50%" step="0.1" min="50" max="100"
                                                 class="form-control">
                                        </div>

                                        <div class="col-md-6">
                                             <label>Statut</label> 
                                             <select class="form-select" name="statut">
                                                <option value="">Selectionnez le statut</option>
                                                <option value="En cours">En cours</option>
                                                <option value="Traité">Traité</option>
                                                <option value="Validé">Validé</option>
                                             </select>
                                        </div>

                                        <div class="col-md-6">
                                             <label>Type de crédit</label> 
                                             <select class="form-select" name="type_credit">
                                                <option value="">Déterminez le type de crédit</option>
                                                <option value="Court terme">Court terme</option>
                                                <option value="Moyen terme">Moyen terme</option>
                                                <option value="Long terme">Long terme</option>
                                             </select>
                                        </div>

                                        <div class="col-md-6">
                                             <label>Sort de l'opération</label> 
                                             <select class="form-select" name="sort_operation">
                                                <option value="">Selectionnez le sort de l'opération</option>
                                                <option value="Accord partiel">Accord partiel</option>
                                                <option value="Accord total">Accord total</option>
                                                <option value="Refus">Refus</option>
                                             </select>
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
    // ********* animation slider ***********
function updateDuree(value) {
    const badge = document.getElementById('dureeValue');
    const progress = document.getElementById('dureeProgress');

    badge.innerText = value + ' mois';

    // POURCENTAGE DE PROGRESSION
    let percent = (value / 240) * 100;
    progress.style.width = percent + '%';

    // ZONES + COULEURS
    if (value <= 24) {
        badge.className = 'badge bg-success';
        progress.className = 'progress-bar bg-success';
    } 
    else if (value <= 120) {
        badge.className = 'badge bg-warning text-dark';
        progress.className = 'progress-bar bg-warning';
    } 
    else {
        badge.className = 'badge bg-danger';
        progress.className = 'progress-bar bg-danger';
    }
}
    // ********** indice box **************
function showIndice(show){
    document.getElementById('indiceBox').classList.toggle('d-none', !show);
}
// ********** calcul probable *************
function calcProbable(){
    let montant = document.querySelector('[name=montant]')?.value || 0;
    let duree = document.getElementById('duree').value;
    let taux = document.getElementById('taux')?.value || 0;

    let result = ((montant * duree * taux) / 12).toFixed(2);
    document.getElementById('probable').value = result;
}
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('montant')?.addEventListener('input', calcProbable);
    document.getElementById('taux')?.addEventListener('input', calcProbable);
});

 // filtrage par la barre de recherche qui se trouve dans include.blade.php
document.getElementById("searchInput").addEventListener("keyup", function () {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#formulairesTable tbody tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});

//***** POUR LE FORMULAIRE DE MODIFICATION */
function updateDureeEdit(id, value){
    const badge = document.getElementById('dureeValue'+id);
    const progress = document.getElementById('dureeProgress'+id);

    badge.innerText = value + ' mois';

    let percent = (value / 240) * 100;
    progress.style.width = percent + '%';

    if (value <= 24) {
        badge.className = 'badge bg-success';
        progress.className = 'progress-bar bg-success';
    } else if (value <= 120) {
        badge.className = 'badge bg-warning text-dark';
        progress.className = 'progress-bar bg-warning';
    } else {
        badge.className = 'badge bg-danger';
        progress.className = 'progress-bar bg-danger';
    }
}

function toggleIndiceEdit(id, show){
    document.getElementById('indiceBox'+id)
        .classList.toggle('d-none', !show);
}

function calcProbableEdit(id){
    let montant = document.getElementById('montant'+id)?.value || 0;
    let duree   = document.getElementById('duree'+id)?.value || 0;
    let taux    = document.getElementById('taux'+id)?.value || 0;

    let result = ((montant * duree * taux) / 12).toFixed(2);
    document.getElementById('probable'+id).value = result;
}
</script>
@endsection