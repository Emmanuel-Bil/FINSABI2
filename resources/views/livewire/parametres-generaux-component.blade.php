<div>
    {{-- Navigation par onglets --}}
    <ul class="nav nav-tabs mb-3" id="parametresTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="info-tab" data-toggle="tab" href="#info" role="tab">Informations Générales</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="logo-tab" data-toggle="tab" href="#logo" role="tab">Logo</a>
        </li>
    </ul>

    {{-- Formulaire --}}
    <form wire:submit.prevent="save">
        <div class="tab-content" id="parametresTabContent">

            {{-- Onglet Informations --}}
            <div class="tab-pane fade show active" id="info" role="tabpanel">
                <div class="row">
                    <div class="col-md-6">
                        {{-- Nom société --}}
                        <div class="form-group">
                            <label>Nom de la société</label>
                            <input type="text" class="form-control" wire:model.lazy="nom_societe">
                            @error('nom_societe') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- Slogan --}}
                        <div class="form-group">
                            <label>Slogan</label>
                            <input type="text" class="form-control" wire:model.lazy="slogan">
                            @error('slogan') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- Adresse --}}
                        <div class="form-group">
                            <label>Adresse</label>
                            <textarea class="form-control" rows="2" wire:model.lazy="adresse"></textarea>
                            @error('adresse') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        {{-- Téléphone --}}
                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="text" class="form-control" wire:model.lazy="telephone">
                            @error('telephone') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- Email --}}
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" wire:model.lazy="email">
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- Devise --}}
                        <div class="form-group">
                            <label>Devise</label>
                            <input type="text" class="form-control" wire:model.lazy="devise">
                            @error('devise') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Onglet Logo --}}
            <div class="tab-pane fade" id="logo" role="tabpanel">
                <div class="form-group">
                    <label>Logo</label>
                    <input type="file" class="form-control-file" wire:model="logo">
                    @error('logo') <small class="text-danger">{{ $message }}</small> @enderror

                    {{-- Prévisualisation --}}
                    <div class="mt-3">
                        @if ($logo instanceof \Livewire\TemporaryUploadedFile)
                            <p><strong>Prévisualisation :</strong></p>
                            <img src="{{ $logo->temporaryUrl() }}" class="img-thumbnail" width="150">
                        @elseif ($logo_preview)
                            <p><strong>Logo actuel :</strong></p>
                            <img src="{{ asset('storage/' . $logo_preview) }}" class="img-thumbnail" width="150">
                        @else
                            <p class="text-muted">Aucun logo sélectionné.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Boutons --}}
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success mr-2">
                <i class="fas fa-save"></i> Enregistrer
            </button>
            <button type="button" class="btn btn-secondary" wire:click="resetForm">
                <i class="fas fa-undo-alt"></i> Réinitialiser
            </button>
        </div>
    </form>
</div>
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.addEventListener('success', event => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: event.detail.message,
                showConfirmButton: false,
                timer: 3000
            });
        });

        window.addEventListener('error', event => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: event.detail.message,
                showConfirmButton: false,
                timer: 4000
            });
        });
    </script>
@endsection
