<div class="container mt-4">
    <h3 class="text-center text-primary">🔧 Test Livewire : Bouton et Formulaire</h3>

    <div class="alert alert-info text-center">
        {{ $message }}
    </div>

    <div class="text-center mb-4">
        <button wire:click="save" class="btn btn-success">🧪 Tester le bouton</button>
    </div>

    <hr>

    <form wire:submit.prevent="submitForm">
        <div class="form-group">
            <label for="inputValue">Entrer quelque chose</label>
            <input type="text" class="form-control" wire:model="inputValue" placeholder="Tape ici...">
        </div>
        <div class="text-center mt-3">
            <button type="submit" class="btn btn-primary">🚀 Soumettre le formulaire</button>
        </div>
    </form>
</div>
