@extends('layouts.commercant')
@section('title', 'Modifier le produit')

@section('content')
<div style="max-width:680px;">
    <div style="background:#fff;border:1px solid #E2E2E6;border-radius:16px;padding:28px;">
        <p style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;margin:0 0 24px;">
            <i class="fas fa-edit" style="color:#FF4D00;margin-right:8px;"></i>
            Modifier le produit
        </p>

        <form method="POST" action="{{ route('commercant.produits.update', $produit->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Image --}}
            <div style="margin-bottom:20px;text-align:center;">
                <div style="width:120px;height:120px;border:2px dashed #E2E2E6;border-radius:12px;margin:0 auto 10px;overflow:hidden;cursor:pointer;background:#F8F8FA;position:relative;"
                    onclick="document.getElementById('imageInput').click()">
                    @if($produit->image)
                        <img id="imgPreview" src="{{ asset('storage/'.$produit->image) }}" style="width:100%;height:100%;object-fit:cover;">
                        <i class="fas fa-camera" style="display:none;" id="cameraIcon"></i>
                    @else
                        <i class="fas fa-camera" style="font-size:28px;color:#E2E2E6;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);" id="cameraIcon"></i>
                        <img id="imgPreview" src="" style="display:none;width:100%;height:100%;object-fit:cover;">
                    @endif
                </div>
                <input type="file" name="image" id="imageInput" accept="image/*" style="display:none;" onchange="previewImage(this)">
                <div style="font-size:12px;color:#888899;">Cliquez pour changer l'image</div>
            </div>

            <div style="margin-bottom:16px;">
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Nom du produit *</label>
                <input type="text" name="nom" value="{{ old('nom', $produit->nom) }}" required
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;outline:none;">
            </div>

            <div style="margin-bottom:16px;">
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Description</label>
                <textarea name="description" rows="2"
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;outline:none;resize:none;">{{ old('description', $produit->description) }}</textarea>
            </div>

            <div style="margin-bottom:24px;">
                <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:6px;">Prix (DH) *</label>
                <input type="number" name="prix" value="{{ old('prix', $produit->prix) }}" step="0.01" min="0" required
                    style="width:100%;border:1px solid #E2E2E6;border-radius:10px;padding:10px 14px;font-size:14px;font-family:'Barlow',sans-serif;outline:none;">
            </div>

            {{-- Variantes --}}
            <div style="margin-bottom:24px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                    <label style="font-size:12px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;">Tailles & Stock</label>
                    <button type="button" onclick="ajouterVariante()"
                        style="background:#FF4D00;color:#fff;border:none;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;font-family:'Barlow',sans-serif;">
                        <i class="fas fa-plus"></i> Ajouter une taille et une couleur
                    </button>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr 60px 36px;gap:8px;margin-bottom:6px;">
                    <div style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;">Taille</div>
                    <div style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;">Couleur</div>
                    <div style="font-size:11px;font-weight:700;color:#888899;text-transform:uppercase;letter-spacing:1px;">Stock</div>
                    <div></div>
                </div>

                <div id="variantesList" style="display:flex;flex-direction:column;gap:8px;">
                    @forelse($produit->variantes as $i => $v)
                    <div class="variante-row" style="display:grid;grid-template-columns:1fr 1fr 60px 36px;gap:8px;align-items:center;">
                        <input type="text" name="variantes[{{ $i }}][taille]" value="{{ $v->taille }}" placeholder="Taille"
                            style="border:1px solid #E2E2E6;border-radius:8px;padding:8px 12px;font-size:13px;font-family:'Barlow',sans-serif;outline:none;">
                        <input type="text" name="variantes[{{ $i }}][couleur]" value="{{ $v->couleur }}" placeholder="Couleur (optionnel)"
                            style="border:1px solid #E2E2E6;border-radius:8px;padding:8px 12px;font-size:13px;font-family:'Barlow',sans-serif;outline:none;">
                        <input type="number" name="variantes[{{ $i }}][stock]" value="{{ $v->stock }}" min="0"
                            style="border:1px solid #E2E2E6;border-radius:8px;padding:8px;font-size:13px;font-family:'Barlow',sans-serif;outline:none;text-align:center;">
                        <button type="button" onclick="this.closest('.variante-row').remove()"
                            style="background:#fcebeb;border:1px solid #f5c6c6;color:#dc2626;width:36px;height:36px;border-radius:8px;cursor:pointer;font-size:14px;">✕</button>
                    </div>
                    @empty
                    <div class="variante-row" style="display:grid;grid-template-columns:1fr 1fr 60px 36px;gap:8px;align-items:center;">
                        <input type="text" name="variantes[0][taille]" placeholder="Taille (ex: S, M, L, 38...)"
                            style="border:1px solid #E2E2E6;border-radius:8px;padding:8px 12px;font-size:13px;font-family:'Barlow',sans-serif;outline:none;">
                        <input type="text" name="variantes[0][couleur]" placeholder="Couleur (optionnel)"
                            style="border:1px solid #E2E2E6;border-radius:8px;padding:8px 12px;font-size:13px;font-family:'Barlow',sans-serif;outline:none;">
                        <input type="number" name="variantes[0][stock]" value="0" min="0"
                            style="border:1px solid #E2E2E6;border-radius:8px;padding:8px;font-size:13px;font-family:'Barlow',sans-serif;outline:none;text-align:center;">
                        <button type="button" onclick="this.closest('.variante-row').remove()"
                            style="background:#fcebeb;border:1px solid #f5c6c6;color:#dc2626;width:36px;height:36px;border-radius:8px;cursor:pointer;font-size:14px;">✕</button>
                    </div>
                    @endforelse
                </div>
                <div style="font-size:11px;color:#888899;margin-top:8px;">
                    <i class="fas fa-info-circle"></i> Stock total : {{ $produit->stockTotal() }} unités
                </div>
            </div>

            <div style="display:flex;gap:12px;">
                <a href="{{ route('commercant.produits.index') }}"
                    style="background:#F0F0F2;border:1px solid #E2E2E6;color:#888899;padding:12px 20px;border-radius:10px;font-weight:600;font-size:14px;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
                    <i class="fas fa-arrow-left"></i> Annuler
                </a>
                <button type="submit"
                    style="background:#FF4D00;color:#fff;border:none;padding:12px 28px;border-radius:10px;font-weight:700;font-size:14px;cursor:pointer;font-family:'Barlow',sans-serif;display:inline-flex;align-items:center;gap:8px;">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let varianteIndex = {{ $produit->variantes->count() }};

function ajouterVariante() {
    const row = document.createElement('div');
    row.className = 'variante-row';
    row.style = 'display:grid;grid-template-columns:1fr 1fr 60px 36px;gap:8px;align-items:center;';
    row.innerHTML = `
        <input type="text" name="variantes[${varianteIndex}][taille]" placeholder="Taille"
            style="border:1px solid #E2E2E6;border-radius:8px;padding:8px 12px;font-size:13px;font-family:'Barlow',sans-serif;outline:none;">
        <input type="text" name="variantes[${varianteIndex}][couleur]" placeholder="Couleur (optionnel)"
            style="border:1px solid #E2E2E6;border-radius:8px;padding:8px 12px;font-size:13px;font-family:'Barlow',sans-serif;outline:none;">
        <input type="number" name="variantes[${varianteIndex}][stock]" value="0" min="0"
            style="border:1px solid #E2E2E6;border-radius:8px;padding:8px;font-size:13px;font-family:'Barlow',sans-serif;outline:none;text-align:center;">
        <button type="button" onclick="this.closest('.variante-row').remove()"
            style="background:#fcebeb;border:1px solid #f5c6c6;color:#dc2626;width:36px;height:36px;border-radius:8px;cursor:pointer;font-size:14px;">✕</button>
    `;
    document.getElementById('variantesList').appendChild(row);
    varianteIndex++;
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('imgPreview').src = e.target.result;
            document.getElementById('imgPreview').style.display = 'block';
            document.getElementById('cameraIcon').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

@endsection