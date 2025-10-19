@extends('adminlte::page')

@section('title', "Lignes de l'opération : $type->libelle")

@section('content_header')
    <h1>🧾 Lignes comptables : {{ $type->libelle }}</h1>
@stop

@section('content')
    <form action="{{ route('operation-lines.update', $type) }}" method="POST">
        @csrf @method('PUT')
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Sens</th>
                    <th>Compte comptable</th>
                    <th>Source Montant</th>
                    <th>Pourcentage (%)</th>
                </tr>
            </thead>
            <tbody id="lignes-container">
                @foreach($lignes as $i => $ligne)
                    <tr>
                        <td>
                            <select name="lignes[{{ $i }}][sens]" class="form-control">
                                <option value="D" @selected($ligne->sens == 'D')>Débit</option>
                                <option value="C" @selected($ligne->sens == 'C')>Crédit</option>
                            </select>
                        </td>
                        <td>
                            <select name="lignes[{{ $i }}][compte_comptable_id]" class="form-control">
                                @foreach($comptes as $compte)
                                    <option value="{{ $compte->id }}" @selected($ligne->compte_comptable_id == $compte->id)>
                                        {{ $compte->code }} - {{ $compte->intitule }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="text" name="lignes[{{ $i }}][source_montant]" class="form-control"
                                   value="{{ $ligne->source_montant }}" placeholder="montant, frais, interet...">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="lignes[{{ $i }}][pourcentage]" class="form-control"
                                   value="{{ $ligne->pourcentage }}">
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-end">
            <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
        </div>
    </form>
@stop
