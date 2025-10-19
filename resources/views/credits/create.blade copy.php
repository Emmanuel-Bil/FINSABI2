@extends('adminlte::page')

@section('content')
<div class="container">
    <h2>Créer un nouveau crédit</h2>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('credits.store') }}" method="POST">
        @csrf

        {{-- Emprunteur : Membre ou Membre Moral --}}
        <div class="card mb-3 p-3">
            <h5>Emprunteur</h5>
            <div class="row">
                <div class="col-md-6">
                    <label for="membre_id">Membre (physique)</label>
                    <select name="membre_id" id="membre_id" class="form-control">
                        <option value="">-- Sélectionner un membre --</option>
                        @foreach($membres as $membre)
                            <option value="{{ $membre->id }}" {{ old('membre_id') == $membre->id ? 'selected' : '' }}>
                                {{ $membre->nom }} {{ $membre->prenom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="membre_moral_id">Membre Moral (personne morale)</label>
                    <select name="membre_moral_id" id="membre_moral_id" class="form-control">
                        <option value="">-- Sélectionner un membre moral --</option>
                        @foreach($membresMoraux as $moral)
                            <option value="{{ $moral->id }}" {{ old('membre_moral_id') == $moral->id ? 'selected' : '' }}>
                                {{ $moral->raison_sociale }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <small class="text-muted">⚠️ Choisissez soit un membre physique, soit un membre moral (pas les deux).</small>
        </div>

        {{-- Informations financières --}}
        <div class="card mb-3 p-3">
            <h5>Détails du crédit</h5>

            <div class="row">
                <div class="col-md-6">
                    <label>Montant demandé</label>
                    <input type="number" name="montant_demande" value="{{ old('montant_demande') }}" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Taux d’intérêt (%)</label>
                    <input type="number" step="0.01" name="taux_interet" value="{{ old('taux_interet') }}" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Durée (en mois)</label>
                    <input type="number" name="duree" value="{{ old('duree') }}" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Périodicité</label>
                    <select name="periodicite" class="form-control" required>
                        <option value="">-- Sélectionner --</option>
                        <option value="hebdomadaire" {{ old('periodicite') == 'hebdomadaire' ? 'selected' : '' }}>Hebdomadaire</option>
                        <option value="mensuel" {{ old('periodicite') == 'mensuel' ? 'selected' : '' }}>Mensuel</option>
                        <option value="trimestriel" {{ old('periodicite') == 'trimestriel' ? 'selected' : '' }}>Trimestriel</option>
                        <option value="semestriel" {{ old('periodicite') == 'semestriel' ? 'selected' : '' }}>Semestriel</option>
                        <option value="unique" {{ old('periodicite') == 'unique' ? 'selected' : '' }}>Unique</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Type d’intérêt</label>
                    <select name="type_interet" class="form-control" required>
                        <option value="degressif" {{ old('type_interet') == 'degressif' ? 'selected' : '' }}>Dégressif</option>
                        <option value="lineaire" {{ old('type_interet') == 'lineaire' ? 'selected' : '' }}>Linéaire</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Informations diverses --}}
        <div class="card mb-3 p-3">
            <h5>Autres informations</h5>

            <div class="row">
                <div class="col-md-6">
                    <label>Objet du crédit</label>
                    <input type="text" name="objet_credit" value="{{ old('objet_credit') }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Frais de dossier</label>
                    <input type="number" step="0.01" name="frais_dossier" value="{{ old('frais_dossier', 0) }}" class="form-control">
                </div>

                <div class="col-md-6 mt-2">
                    <label>Épargne nantie</label>
                    <input type="number" step="0.01" name="epargne_nantie" value="{{ old('epargne_nantie', 0) }}" class="form-control">
                </div>

                <div class="col-md-6 mt-2">
                    <label>Date de déblocage</label>
                    <input type="date" name="date_deblocage" value="{{ old('date_deblocage') }}" class="form-control">
                </div>
            </div>
        </div>

        {{-- Bouton --}}
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('credits.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
