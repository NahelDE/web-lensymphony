<?php

namespace App\Http\Controllers;

use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PartitionController extends Controller
{
    /**
     * Affiche la liste des partitions avec filtrage complet.
     */
    public function index(Request $request)
    {
        $query = Partition::with('createur');

        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        if ($request->filled('compositeur')) {
            $query->whereHas('createur', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->compositeur . '%');
            });
        }

        $partitions = $query->latest('date_creation')->paginate(9)->withQueryString();

        $categories = Partition::whereNotNull('categorie')
            ->distinct()
            ->pluck('categorie');

        return view('partitions.index', compact('partitions', 'categories'));
    }

    /**
     * Affiche les détails d'une seule partition.
     */
    public function show(Partition $partition)
    {
        return view('partitions.show', compact('partition'));
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        Gate::authorize('create', Partition::class);
        return view('partitions.create');
    }

    /**
     * Enregistre une nouvelle partition.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Partition::class);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'categorie' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'fichier_musicxml' => 'nullable|file|mimes:xml,musicxml|max:10240',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $musicxmlPath = $request->hasFile('fichier_musicxml')
            ? $request->file('fichier_musicxml')->store('partitions/musicxml', 'public')
            : null;

        $pdfPath = $request->hasFile('fichier_pdf')
            ? $request->file('fichier_pdf')->store('partitions/pdf', 'public')
            : null;

        Partition::create([
            'nom' => $validated['titre'],
            'categorie' => $validated['categorie'] ?? null,
            'description' => $validated['description'] ?? null,
            'fichier_musicxml' => $musicxmlPath,
            'fichier_pdf' => $pdfPath,
            'id_createur' => Auth::id(),
            'date_creation' => now(),
        ]);

        return redirect()->route('partitions.index')
            ->with('success', 'Partition créée avec succès !');
    }

    /**
     * Affiche le formulaire de modification.
     */
    public function edit(Partition $partition)
    {
        Gate::authorize('update', $partition);
        return view('partitions.edit', compact('partition'));
    }

    /**
     * Met à jour les informations d'une partition.
     */
    public function update(Request $request, Partition $partition)
    {
        Gate::authorize('update', $partition);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'categorie' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'fichier_musicxml' => 'nullable|file|mimes:xml,musicxml|max:10240',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $dataToUpdate = [
            'nom' => $validated['titre'],
            'categorie' => $validated['categorie'],
            'description' => $validated['description'],
        ];

        // MusicXML
        if ($request->hasFile('fichier_musicxml')) {
            if ($partition->fichier_musicxml && Storage::disk('public')->exists($partition->fichier_musicxml)) {
                Storage::disk('public')->delete($partition->fichier_musicxml);
            }
            $dataToUpdate['fichier_musicxml'] = $request->file('fichier_musicxml')->store('partitions/musicxml', 'public');
        }

        // PDF
        if ($request->hasFile('fichier_pdf')) {
            if ($partition->fichier_pdf && Storage::disk('public')->exists($partition->fichier_pdf)) {
                Storage::disk('public')->delete($partition->fichier_pdf);
            }
            $dataToUpdate['fichier_pdf'] = $request->file('fichier_pdf')->store('partitions/pdf', 'public');
        }

        $partition->update($dataToUpdate);

        return redirect()->route('partitions.index')
            ->with('success', 'Partition mise à jour avec succès !');
    }

    /**
     * Supprime une partition et ses fichiers.
     */
    public function destroy(Partition $partition)
    {
        Gate::authorize('delete', $partition);

        if ($partition->fichier_musicxml && Storage::disk('public')->exists($partition->fichier_musicxml)) {
            Storage::disk('public')->delete($partition->fichier_musicxml);
        }

        if ($partition->fichier_pdf && Storage::disk('public')->exists($partition->fichier_pdf)) {
            Storage::disk('public')->delete($partition->fichier_pdf);
        }

        $partition->delete();

        return redirect()->route('partitions.index')
            ->with('success', 'Partition supprimée avec succès.');
    }

    /**
     * Télécharge le fichier MusicXML.
     */
    public function downloadMusicXML(Partition $partition)
    {
        if (!$partition->fichier_musicxml || !Storage::disk('public')->exists($partition->fichier_musicxml)) {
            return back()->withErrors(['msg' => 'Le fichier MusicXML est introuvable sur le serveur.']);
        }

        $fileName = Str::slug($partition->nom) . '.musicxml';
        return Storage::disk('public')->download($partition->fichier_musicxml, $fileName);
    }

    /**
     * Télécharge le fichier PDF.
     */
    public function downloadPDF(Partition $partition)
    {
        if (!$partition->fichier_pdf || !Storage::disk('public')->exists($partition->fichier_pdf)) {
            return back()->withErrors(['msg' => 'Le fichier PDF est introuvable sur le serveur.']);
        }

        $fileName = Str::slug($partition->nom) . '.pdf';
        return Storage::disk('public')->download($partition->fichier_pdf, $fileName);
    }

    public function home(Request $request)
    {
        // 1. Récupération d'un ensemble aléatoire de partitions (pour "À la Une")
        // Pas de pagination pour la page d'accueil, juste un échantillon limité.
        $partitions = Partition::with('createur')
            ->inRandomOrder() // <-- SÉLECTION ALÉATOIRE
            ->limit(6)       // Limiter le nombre d'éléments
            ->get();         // Récupérer la collection

        // 2. Récupération des catégories (cette partie est conservée si les filtres sont aussi sur la page d'accueil,
        // mais si c'est juste pour la liste complète (/partitions), vous pouvez la supprimer ici)
        $categories = Partition::whereNotNull('categorie')
            ->distinct()
            ->pluck('categorie');

        // Assurez-vous que la vue 'statics.accueil' utilise les variables appropriées
        return view('statics.accueil', compact('partitions', 'categories'));
    }
}
