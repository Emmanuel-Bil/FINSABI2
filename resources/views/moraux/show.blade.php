@extends('adminlte::page')

@section('content')
<div class="container">
    <div class="card card-info mb-4">
        <div class="card-header">
            <h3 class="card-title">Détails : {{ $moral->raison_sociale }}</h3>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6"><strong>Forme juridique :</strong> {{ $moral->forme_juridique ?? '-' }}</div>
                <div class="col-md-6"><strong>RCCM :</strong> {{ $moral->rccm ?? '-' }}</div>
                <div class="col-md-6"><strong>NIF :</strong> {{ $moral->nif ?? '-' }}</div>
                <div class="col-md-6"><strong>Email :</strong> {{ $moral->email ?? '-' }}</div>
                <div class="col-md-6"><strong>Siège social :</strong> {{ $moral->siege_social ?? '-' }}</div>
                <div class="col-md-6"><strong>Contact 1 :</strong> {{ $moral->contact1 ?? '-' }}</div>
                <div class="col-md-6"><strong>Contact 2 :</strong> {{ $moral->contact2 ?? '-' }}</div>
                <div class="col-md-6"><strong>Date de création :</strong> {{ $moral->date_creation ?? '-' }}</div>
            </div>
        </div>
    </div>

    <h4 class="mb-3">Personnes liées</h4>
    @if($moral->personnes && $moral->personnes->count() > 0)
        @foreach($moral->personnes as $personne)
            <div class="card border-info mb-3 shadow-sm">
                <div class="card-body">
                    <div class="row">
                        {{-- Infos à gauche --}}
                        <div class="col-md-8">
                            <table class="table table-sm table-borderless align-middle">
                                <tr>
                                    <th style="width: 130px; padding: 4px;">Nom & Prénom :</th>
                                    <td style="padding: 4px;">{{ $personne->nom }} {{ $personne->prenom }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 4px;">Sexe :</th>
                                    <td style="padding: 4px;">{{ $personne->sexe == 'M' ? 'Homme' : ($personne->sexe == 'F' ? 'Femme' : '-') }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 4px;">Date de naissance :</th>
                                    <td style="padding: 4px;">{{ $personne->date_naissance ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 4px;">Contact 1 :</th>
                                    <td style="padding: 4px;">{{ $personne->contact1 ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 4px;">Contact 2 :</th>
                                    <td style="padding: 4px;">{{ $personne->contact2 ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 4px;">Type de pièce :</th>
                                    <td style="padding: 4px;">{{ $personne->type_piece ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 4px;">Numéro de pièce :</th>
                                    <td style="padding: 4px;">{{ $personne->numero_piece ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 4px;">Date d’émission :</th>
                                    <td style="padding: 4px;">{{ $personne->date_emission ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 4px;">Date d’expiration :</th>
                                    <td style="padding: 4px;">{{ $personne->date_expiration ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 4px;">Fonction :</th>
                                    <td style="padding: 4px;">{{ $personne->fonction ?? '-' }}</td>
                                </tr>
                            </table>

                        </div>

                        {{-- Photo à droite --}}
                        <div class="col-md-4 text-center">
                            @if($personne->photo)
                                <img src="{{ asset('storage/' . $personne->photo) }}" 
                                     alt="Photo {{ $personne->nom }}" 
                                     class="img-fluid rounded border" 
                                     style="max-height: 200px;">
                            @else
                                <div class="bg-secondary d-flex align-items-center justify-content-center rounded border" 
                                     style="width: 100%; height: 200px;">
                                    <span class="text-white">Photo</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <p class="text-muted">Aucune personne liée.</p>
    @endif

    <a href="{{ route('moraux.index') }}" class="btn btn-secondary mt-3">Retour</a>
</div>
@endsection
