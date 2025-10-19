@extends('adminlte::page')

@section('title', 'Utilisateurs')

@section('content_header')
    <h1 class="text-center">👥 Liste des Utilisateurs</h1>
@stop

@section('content')
    <table class="table table-bordered table-hover">
        <thead class="bg-primary text-white">
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôles</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @foreach ($user->getRoleNames() as $role)
                            <span class="badge bg-info">{{ $role }}</span>
                        @endforeach
                    </td>
                    <td>
                        <a href="{{ route('users.roles.edit', $user) }}" class="btn btn-sm btn-warning">
                            ⚙️ Gérer les rôles
                        </a>
                        <a href="{{ route('affectations.index', ['user' => $user->id]) }}" class="btn btn-sm btn-primary mt-1">
                            📍 Affecter une zone
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Aucun utilisateur trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@stop
