<?php

namespace App\Http\Controllers;

use App\Models\DocumentVehicule;
use App\Models\Vehicule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class DocumentVehiculeController extends Controller
{
    public function index()
    {
        $documents = DocumentVehicule::with('vehicule')
            ->orderBy('date_expiration')
            ->get();

        return Inertia::render('DocumentsVehicules/Index', [
            'documents' => $documents,
        ]);
    }

    public function photo(DocumentVehicule $documents_vehicule)
    {
        $photoPath = $documents_vehicule->photo;

        abort_unless(
            $photoPath
                && str_starts_with($photoPath, 'documents-vehicules/')
                && basename($photoPath) === substr($photoPath, strlen('documents-vehicules/')),
            404
        );

        abort_unless(Storage::disk('local')->exists($photoPath), 404);

        return response()->file(
            Storage::disk('local')->path($photoPath)
        );
    }

    public function create()
    {
        return Inertia::render('DocumentsVehicules/Create', [
            'vehicules' => Vehicule::orderBy('immatriculation')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'type' => 'required|in:assurance,visite_technique',
            'date_debut' => 'nullable|date',
            'date_expiration' => 'required|date',
            'montant' => 'required|numeric|min:0',
            'photo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('documents-vehicules', 'local');
        }

        DocumentVehicule::create($validated);

        return redirect()
            ->route('documents-vehicules.index')
            ->with('success', 'Document ajouté avec succès.');
    }

    public function edit(DocumentVehicule $documents_vehicule)
    {
        return Inertia::render('DocumentsVehicules/Edit', [
            'document' => [
                ...$documents_vehicule->toArray(),
                'date_debut' => $documents_vehicule->date_debut?->format('Y-m-d'),
                'date_expiration' => $documents_vehicule->date_expiration?->format('Y-m-d')
            ],
            'vehicules' => Vehicule::orderBy('immatriculation')->get(),
        ]);
    }

    public function update(Request $request, DocumentVehicule $documents_vehicule)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'type' => 'required|in:assurance,visite_technique',
            'date_debut' => 'nullable|date',
            'date_expiration' => 'required|date',
            'montant' => 'required|numeric|min:0',
            'photo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
        ]);

        unset($validated['photo']);

        if ($request->hasFile('photo')) {
            $nouvellePhoto = $request->file('photo')
                ->store('documents-vehicules', 'local');

            if ($nouvellePhoto === false) {
                return back()->withErrors([
                    'photo' => 'Impossible d’enregistrer la nouvelle photo.',
                ]);
            }

            if ($documents_vehicule->photo) {
                Storage::disk('local')->delete($documents_vehicule->photo);
            }

            $validated['photo'] = $nouvellePhoto;
        }

        $documents_vehicule->update($validated);

        return redirect()
            ->route('documents-vehicules.index')
            ->with('success', 'Document modifié avec succès.');
    }

    public function destroy(DocumentVehicule $documents_vehicule)
    {
        if ($documents_vehicule->photo) {
            Storage::disk('local')->delete($documents_vehicule->photo);
        }

        $documents_vehicule->delete();

        return redirect()
            ->route('documents-vehicules.index')
            ->with('success', 'Document supprimé avec succès.');
    }
}
