<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Partition;
use Illuminate\Http\Request;

class PartitionController extends Controller
{
    /**
     * Affiche une liste de toutes les partitions.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $partitions = Partition::all();

        return view('partitions', [
            'partitions' => $partitions,
        ]);
    }
}
