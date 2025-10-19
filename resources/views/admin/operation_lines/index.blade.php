@extends('adminlte::page')

@section('title', "Configuration des lignes d'opérations")

@section('content_header')
    <h1>⚙️ Configuration des Lignes d'Opérations</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header bg-gradient-primary text-white">
            <h4 class="mb-0">Liste des types d'opérations</h4>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-hover m-0">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Code</th>
                        <th>Libellé</th>
                        <th>Journal</th>
                        <th>Lignes configurées</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($types as $type)
                        <tr>
                            <td>{{ $type->id }}</td>
                            <td><span class="badge bg-secondary">{{ $type->code }}</span></td>
                            <td>{{ $type->label }}</td>
                            <td>{{ $type->journal->name ?? '—' }}</td>
                            <td>
                                @if($type->lines->isNotEmpty())
                                    <ul class="m-0 ps-3">
                                        @foreach($type->lines as $line)
                                            <li>
                                                <strong>{{ $line->sens }}</strong> →
                                                {{ $line->compte->code ?? '???' }} 
                                                ({{ $line->montant_source }})
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">Aucune ligne</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('operation-lines.edit', $type->id) }}" 
                                   class="btn btn-sm btn-warning">
                                    ✏️ Modifier
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Aucun type d'opération trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
