@extends('adminlte::page')

@section('title', 'Configuration des lignes d\'opérations')

@section('content_header')
    <h1>Configuration des lignes d'opérations</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Types d'opérations</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Libellé</th>
                        <th>Journal</th>
                        <th>Lignes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($types as $type)
                        <tr>
                            <td>{{ $type->code }}</td>
                            <td>{{ $type->label }}</td>
                            <td>{{ $type->journal->name ?? '-' }}</td>
                            <td>
                                <ul>
                                    @foreach ($type->lines as $line)
                                        <li>
                                            {{ $line->sens }} 
                                            → {{ $line->compte_comptable_id }} 
                                            ({{ $line->montant_source }})
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                                <a href="{{ route('operation-lines.edit', $type->id) }}" class="btn btn-sm btn-warning">
                                    Modifier
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Aucun type d'opération trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
