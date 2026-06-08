@extends('layouts.admin')

@section('title', 'Villes & Tarifs')

@section('content')

<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('admin.villes.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Nouvelle ville
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ville</th>
                        <th>Prix Livraison</th>
                        <th>Commandes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($villes as $index => $ville)
                    <tr>
                        <td style="color:#888899;">{{ $index + 1 }}</td>
                        <td style="font-weight:600;">{{ $ville->nom }}</td>
                        <td style="font-weight:700;color:#FF4D00;">{{ $ville->prix_livraison }} DH</td>
                        <td style="color:#888899;">{{ $ville->commandes()->count() }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.villes.edit', $ville->id) }}" class="btn btn-edit btn-icon btn-sm">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.villes.destroy', $ville->id) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-delete btn-icon btn-sm"
                                        onclick="return confirm('Supprimer cette ville ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5" style="color:#888899;">
                            Aucune ville enregistrée.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection