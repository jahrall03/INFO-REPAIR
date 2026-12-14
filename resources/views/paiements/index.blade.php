
@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Gestion des paiements</h2>
            <p class="text-muted">Historique des paiements des réparations</p>
        </div>

        <a href="{{ route('paiements.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouveau paiement
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>N°</th>
                            <th>Client</th>
                            <th>Appareil</th>
                            <th>Montant</th>
                            <th>Mode de paiement</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($paiements as $paiement)
                            <tr>
                                <td>{{ $paiement->id }}</td>

                                <td>
                                    {{ $paiement->reparation->appareil->client->nom ?? 'N/A' }}
                                    {{ $paiement->reparation->appareil->client->prenom ?? '' }}
                                </td>

                                <td>
                                    {{ $paiement->reparation->appareil->marque ?? 'N/A' }}
                                    {{ $paiement->reparation->appareil->modele ?? '' }}
                                </td>

                                <td class="fw-bold text-success">
                                    {{ number_format((float) $paiement->montant, 2, ',', ' ') }} Ar
                                </td>

                                <td>{{ $paiement->mode_paiement }}</td>

                                <td>
                                    {{ $paiement->date_paiement?->format('d/m/Y') }}
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('paiements.show', $paiement->id) }}"
                                       class="btn btn-info btn-sm"
                                       title="Détails">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('paiements.edit', $paiement->id) }}"
                                       class="btn btn-warning btn-sm"
                                       title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('paiements.destroy', $paiement->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer ce paiement ?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Aucun paiement enregistré.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $paiements->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
