<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alphalist;
use App\Models\Personnel;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = trim($request->input('query'));

        if (!$query) {
            return response()->json([]);
        }

        // Search sa Alphalist
        $alphalistResults = Alphalist::where('last_name', 'like', "%{$query}%")
            ->orWhere('first_name', 'like', "%{$query}%")
            ->orWhere('rank', 'like', "%{$query}%")
            ->get();

        // Search sa Personnel
        $personnelResults = Personnel::where('name', 'like', "%{$query}%")
            ->orWhere('rank', 'like', "%{$query}%")
            ->get();

        $results = [];

        // Para sa Alphalist results
        foreach ($alphalistResults as $a) {
            $results[] = [
                'id' => $a->id,
                'type' => 'Alphalist',
                'display' => "{$a->rank} | {$a->last_name}, {$a->first_name}",
                'url' => route('alphalist.show', $a->id)
            ];
        }

        // Para sa Personnel results
        foreach ($personnelResults as $p) {
            $results[] = [
                'id' => $p->id,
                'type' => 'Personnel',
                'display' => "{$p->rank} | {$p->name}",
                'url' => route('personnel.show', $p->id)
            ];
        }

        return response()->json($results);
    }
}
