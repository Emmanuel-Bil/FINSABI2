@extends('adminlte::page')

@section('title', 'Configurations Comptables')

@section('content_header')
    <h1>Configurations Comptables</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Liste des configurations</span>
        <a href="{{ route('configuration_comptable.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Nouvelle configuration
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Opération</th>
                    <th>Sens</th>
                    <th>Compte Comptable</th>
                    <th>Journal</th>
                    <th>Formule</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($configs as $config)
                    <tr>
                        <td>{{ $config->id }}</td>
                        <td>{{ $config->operationType->libelle ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $config->sens == 'DEBIT' ? 'bg-danger' : 'bg-success' }}">
                                {{ $config->sens }}
                            </span>
                        </td>
                        <td>{{ $config->compteComptable->libelle ?? '-' }}</td>
                        <td>{{ $config->journal->intitule ?? '-' }}</td>
                        <td>{{ $config->formule }}</td>
                        <td>{{ $config->description }}</td>
                        <td class="text-center">
                            <a href="{{ route('configuration_comptable.edit', $config->id) }}" 
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('configuration_comptable.destroy', $config->id) }}" 
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette configuration ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Aucune configuration trouvée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
