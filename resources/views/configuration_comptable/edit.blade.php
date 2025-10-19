@extends('adminlte::page')

@section('title', 'Modifier Configuration Comptable')

@section('content_header')
    <h1>Modifier une configuration comptable</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('configuration_comptable.update', $config->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label for="operation_type_id">Type d'opération</label>
                <select name="operation_type_id" id="operation_type_id" class="form-control" required>
                    @foreach(\App\Models\OperationType::all() as $op)
                        <option value="{{ $op->id }}" {{ $config->operation_type_id == $op->id ? 'selected' : '' }}>
                            {{ $op->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="sens">Sens</label>
                <select name="sens" id="sens" class="form-control" required>
                    <option value="DEBIT" {{ $config->sens == 'DEBIT' ? 'selected' : '' }}>DEBIT</option>
                    <option value="CREDIT" {{ $config->sens == 'CREDIT' ? 'selected' : '' }}>CREDIT</option>
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="compte_comptable_id">Compte Comptable</label>
                <select name="compte_comptable_id" id="compte_comptable_id" class="form-control" required>
                    @foreach(\App\Models\CompteComptable::all() as $c)
                        <option value="{{ $c->id }}" {{ $config->compte_comptable_id == $c->id ? 'selected' : '' }}>
                            {{ $c->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="journal_id">Journal</label>
                <select name="journal_id" id="journal_id" class="form-control" required>
                    @foreach(\App\Models\Journal::all() as $j)
                        <option value="{{ $j->id }}" {{ $config->journal_id == $j->id ? 'selected' : '' }}>
                            {{ $j->intitule }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="formule">Formule</label>
                <input type="text" name="formule" id="formule" class="form-control" value="{{ $config->formule }}">
            </div>

            <div class="form-group mb-3">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="3" class="form-control">{{ $config->description }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Mettre à jour
            </button>
            <a href="{{ route('configuration_comptable.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </form>
    </div>
</div>
@stop
