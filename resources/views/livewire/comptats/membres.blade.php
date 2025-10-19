@extends('adminlte::page')

@section('title', 'Gestion des membres')

@section('content')
    <livewire:styles />
    <livewire:scripts />

<div>
    <x-adminlte-card title="Gestion des membres" theme="primary" icon="fas fa-users">
        {{-- Onglets --}}
        <ul class="nav nav-tabs" id="membreTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="liste-tab" data-toggle="tab" href="#liste" role="tab">📋 Liste</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="form-tab" data-toggle="tab" href="#form" role="tab">
                    {{ $editMode ? '✏️ Modifier un membre' : '➕ Ajouter un membre' }}
                </a>
            </li>
        </ul>

        {{-- Contenu des onglets --}}
        <div class="tab-content p-3" id="membreTabsContent">

            {{-- Onglet Liste --}}
            <div class="tab-pane fade show active" id="liste" role="tabpanel">
                <div class="mb-3">
                    <input type="text" wire:model.debounce.500ms="search" class="form-control"
                        placeholder="🔍 Rechercher par nom ou prénom...">
                </div>

                @if (session()->has('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table table-bordered table-hover table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>Photo</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>Quartier</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($membres as $membre)
                            <tr>
                                <td>
                                    @if($membre->photo)
                                        <img src="{{ asset('storage/'.$membre->photo) }}" width="40" height="40" class="rounded-circle">
                                    @else
                                        <span class="text-muted">Aucune</span>
                                    @endif
                                </td>
                                <td>{{ $membre->nom }}</td>
                                <td>{{ $membre->prenom }}</td>
                                <td>{{ $membre->contact1 }}</td>
                                <td>{{ $membre->email }}</td>
                                <td>{{ $membre->quartier?->nom }}</td>
                                <td>
                                    <button wire:click="edit({{ $membre->id }})" class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button wire:click="delete({{ $membre->id }})" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Supprimer ce membre ?')" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Aucun membre trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $membres->links() }}
            </div>

            {{-- Onglet Formulaire --}}
            <div class="tab-pane fade" id="form" role="tabpanel">
                <form wire:submit.prevent="{{ $editMode ? 'update' : 'store' }}" class="row g-3">

                    {{-- Exemple d'un champ --}}
                    <div class="form-group col-md-6">
                        <label>Nom</label>
                        <input type="text" wire:model="nom" class="form-control">
                        @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label>Prénom</label>
                        <input type="text" wire:model="prenom" class="form-control">
                        @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Ajoute ici les autres champs comme date_naissance, contact1, etc. --}}

                    {{-- Champ photo --}}
                    <div class="form-group col-md-6">
                        <label>Photo</label>
                        <input type="file" wire:model="photo_tmp" class="form-control">
                        @error('photo_tmp') <span class="text-danger">{{ $message }}</span> @enderror
                        @if ($photo_tmp)
                            <img src="{{ $photo_tmp->temporaryUrl() }}" width="80" class="mt-2 rounded">
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-{{ $editMode ? 'warning' : 'primary' }}">
                            {{ $editMode ? '✅ Mettre à jour' : '💾 Enregistrer' }}
                        </button>

                        @if ($editMode)
                            <button type="button" wire:click="resetForm" class="btn btn-secondary">
                                ❌ Annuler
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </x-adminlte-card>
</div>
