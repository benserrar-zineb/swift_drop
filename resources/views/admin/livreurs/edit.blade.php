@extends('layouts.admin')

@section('title', 'Modifier Livreur')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5>Modifier : {{ $livreur->nom }}</h5>
                <a href="{{ route('admin.livreurs.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.livreurs.update', $livreur->id) }}">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nom complet</label>
                        <input type="text" name="nom" class="form-control"
                            value="{{ old('nom', $livreur->nom) }}">
                        @error('nom')
                            <div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="telephone" class="form-control"
                            value="{{ old('telephone', $livreur->telephone) }}">
                        @error('telephone')
                            <div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Nouveau mot de passe 
                            <span style="color:#888899;font-weight:400;text-transform:none;letter-spacing:0;">
                                (laisser vide pour ne pas changer)
                            </span>
                        </label>
                        <div style="position:relative">
                            <input type="password" name="password" id="password"
                                class="form-control" placeholder="••••••••"
                                style="padding-right:40px">
                            <button type="button" onclick="togglePassword('password', 'eye1')"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#888;padding:0">
                                <i class="fas fa-eye" id="eye1"></i>
                            </button>
                        </div>
                        @error('password')
                            <div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Enregistrer les modifications
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId, eyeId) {
    const field = document.getElementById(fieldId);
    const eye   = document.getElementById(eyeId);
    if (field.type === 'password') {
        field.type = 'text';
        eye.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        field.type = 'password';
        eye.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

@endsection