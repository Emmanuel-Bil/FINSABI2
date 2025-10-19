@extends('adminlte::page')

@section('title', 'Répartition des utilisateurs par zones')

@section('content_header')
    <h1>📍 Répartition des utilisateurs</h1>
@stop

@section('content')
    <table class="table table-bordered">
        <thead class="bg-primary text-white">
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Zones affectées</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @foreach ($user->getRoleNames() as $role)
                            <span class="badge bg-info">{{ $role }}</span>
                        @endforeach
                    </td>
                    <td>
                        @forelse ($user->zones as $zone)
                            <span class="badge bg-secondary">{{ $zone->code_zone }} - {{ $zone->nom }}</span>
                        @empty
                            <span class="text-muted">Aucune zone affectée</span>
                        @endforelse
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@stop
