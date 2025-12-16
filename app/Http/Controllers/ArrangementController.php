<?php

namespace App\Http\Controllers;

use App\Models\Arrangement;
use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ArrangementController extends Controller
{
    /**
     * Affiche le formulaire de création d'un arrangement pour une partition donnée.
     */
    public function create(Partition $partition)
    {
        Gate::authorize('create', Arrangement::class);

        return view('arrangements.create', compact('partition'));
    }

    /**
     * Enregistre le nouvel arrangements.
     */
    public function store(Request $request, Partition $partition)
    {
        Gate::authorize('create', Arrangement::class);

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255',
                Rule::unique('arrangements')->where(fn ($query) => $query->where('id_partition', $partition->id))],
            'description' => 'nullable|string',
        ]);

        if (!$partition->fichier_musicxml || !Storage::disk('local')->exists($partition->fichier_musicxml)) {
            return redirect()->back()->with('error', 'Le MusicXML de la partition est manquant. Impossible de générer l\'arrangement.');
        }

        $musicXmlPath = Storage::disk('local')->path($partition->fichier_musicxml);

        $fileName = 'arrangement_' . uniqid() . '.wav';
        $outputWavPath = Storage::disk('public')->path('arrangements/' . $fileName);

        Storage::disk('public')->makeDirectory('arrangements');

        $command = [
            'java',
            '-jar',
            '/chemin/absolu/vers/LenSymphony.jar',
            'generate',
            $musicXmlPath,
            $outputWavPath
        ];

        $process = new Process($command);
        $process->setTimeout(180);

        try {
            $process->run();

            if (!$process->isSuccessful() || !file_exists($outputWavPath)) {
                // Capturer l'erreur de sortie pour le débogage
                $errorOutput = $process->getErrorOutput();

                throw new \Exception("Échec de la génération LenSymphony. Détails: " . $errorOutput);
            }

            Arrangement::create([
                'nom' => $validated['nom'],
                'description' => $validated['description'] ?? null,
                'fichier_audio' => 'arrangements/' . $fileName, // Chemin relatif stocké
                'id_partition' => $partition->id,
                'id_arrangeur' => Auth::id(),
            ]);

            return redirect()->route('partitions.show', $partition)
                ->with('success', 'Arrangement créé et généré par LenSymphony avec succès !');

        } catch (\Exception $exception) {
            if (file_exists($outputWavPath)) {
                unlink($outputWavPath);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', "Échec de la génération LenSymphony : " . $exception->getMessage());
        }
    }

    /**
     * Affiche le formulaire d'édition d'un arrangements.
     */
    public function edit(Arrangement $arrangement)
    {
        // Vérification des permissions
        Gate::authorize('update', $arrangement);

        return view('arrangements.edit', compact('arrangement'));
    }

    /**
     * Met à jour un arrangements.
     */
    public function update(Request $request, Arrangement $arrangement)
    {
        // Vérification des permissions
        Gate::authorize('update', $arrangement);

        // Validation
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255',
                Rule::unique('arrangement')->ignore($arrangement->id)->where(fn ($query) => $query->where('id_partition', $arrangement->id_partition))],
            'description' => 'nullable|string',
            'fichier_audio' => 'nullable|file|mimes:mp3,wav,ogg|max:20480',
        ]);

        $dataToUpdate = [
            'nom' => $validated['nom'],
            'description' => $validated['description'],
        ];

        if ($request->hasFile('fichier_audio')) {
            if ($arrangement->fichier_audio && Storage::disk('public')->exists($arrangement->fichier_audio)) {
                Storage::disk('public')->delete($arrangement->fichier_audio);
            }
            $dataToUpdate['fichier_audio'] = $request->file('fichier_audio')->store('arrangement', 'public');
        } elseif ($request->boolean('delete_audio')) {
            if ($arrangement->fichier_audio && Storage::disk('public')->exists($arrangement->fichier_audio)) {
                Storage::disk('public')->delete($arrangement->fichier_audio);
            }
            $dataToUpdate['fichier_audio'] = null;
        }

        $arrangement->update($dataToUpdate);

        return redirect()->route('partitions.show', $arrangement->partition)
            ->with('success', 'Arrangement mis à jour avec succès !');
    }

    /**
     * Supprime un arrangements. (Pas de changement, c'était déjà correct)
     */
    public function destroy(Arrangement $arrangement)
    {
        Gate::authorize('delete', $arrangement);

        if ($arrangement->fichier_audio && Storage::disk('public')->exists($arrangement->fichier_audio)) {
            Storage::disk('public')->delete($arrangement->fichier_audio);
        }

        if (method_exists($arrangement, 'instruments')) $arrangement->instruments()->detach();
        if (method_exists($arrangement, 'likes')) $arrangement->likes()->detach();
        if (method_exists($arrangement, 'commentaires')) $arrangement->commentaires()->delete();

        $partition = $arrangement->partition;
        $arrangement->delete();

        return redirect()->route('partitions.show', $partition)
            ->with('success', 'Arrangement supprimé avec succès.');
    }
}
