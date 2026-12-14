<?php
namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    // 1. Liste, recherche et pagination
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $query = Client::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $clients = $query->latest()
                         ->paginate(10)
                         ->withQueryString();

        return view('clients.index', compact('clients', 'search'));
    }

    // 2. Formulaire d'ajout
    public function create(): View
    {
        return view('clients.create');
    }

    // 3. Enregistrement d'un client
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateClient($request);

        Client::create($validated);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client ajouté avec succès.');
    }

    // 4. Affichage des détails
    public function show(Client $client): View
    {
        return view('clients.show', compact('client'));
    }

    // 5. Formulaire de modification
    public function edit(Client $client): View
    {
        return view('clients.edit', compact('client'));
    }

    // 6. Mise à jour d'un client
    public function update(Request $request, Client $client): RedirectResponse
    {
        $validated = $this->validateClient($request);

        $client->update($validated);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client modifié avec succès.');
    }

    // 7. Suppression d'un client
    public function destroy(Client $client): RedirectResponse
    {
        if ($client->appareils()->exists()) {
            return redirect()
                ->route('clients.index')
                ->with('error', 'Impossible de supprimer ce client : il possède déjà des appareils.');
        }

        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client supprimé avec succès.');
    }

    // 8. Validation commune
    private function validateClient(Request $request): array
    {
        return $request->validate([
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'telephone' => 'required|string|max:20',
            'email'     => 'nullable|email|max:150',
            'adresse'   => 'nullable|string|max:1000',
        ]);
    }
}
