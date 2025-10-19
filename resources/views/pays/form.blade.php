@php $p = $pay ?? null; @endphp

<div class="form-group">
    <label for="nom">Nom du pays</label>
    <input type="text" name="nom" class="form-control" value="{{ old('nom', $p->nom ?? '') }}" required>
</div>

<div class="form-group">
    <label for="code">Code (ex: TG)</label>
    <input type="text" name="code" class="form-control" maxlength="2" value="{{ old('code', $p->code ?? '') }}" required>
</div>

<div class="form-group">
    <label for="indicatif">Indicatif (ex: +228)</label>
    <input type="text" name="indicatif" class="form-control" value="{{ old('indicatif', $p->indicatif ?? '') }}" required>
</div>

@if($errors->any())
    <div class="alert alert-danger mt-2">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
