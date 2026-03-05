<?php

namespace App\Http\Controllers\Lookups;

use App\Http\Controllers\Controller;
use App\Models\CattleRaising\Medication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MedicationLookup extends Controller
{
    public function select2(Request $request): JsonResponse
    {
        $term = $request->input('term');

        $query = Medication::enabled();

        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%$term%")
                    ->orWhere('therapeutic_use', 'like', "%$term%");
            });
        }

        $query->orderBy('name');

        $results = $query->paginate(15);

        $map = $results->map(
            fn($item) =>
            [
                'id' => $item->id,
                'text' => $item->name,
                'description' => $item->therapeutic_use
            ]
        );

        $json = [
            'results' => $map,
            'pagination' => [
                'more' => $results->hasMorePages(),
            ],
        ];

        return response()->json($json);
    }
}
