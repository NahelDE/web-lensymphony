<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Partition;
use Illuminate\Http\Request;

class PartitionController extends Controller
{
    /**
     * Affiche l'échantillon des 6 partitions (route '/')
     * ou la liste complète (route '/partitions').
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = Partition::with('createur');

        if ($request->routeIs('accueil')) {
            $partitions = $query->take(6)->get();

            return view('statics.accueil', compact('partitions'));
        }

        $partitions = $query->get();

        return view('partitions', compact('partitions'));
    }
}
