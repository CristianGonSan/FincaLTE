<?php

namespace App\Http\Controllers\Lookups;

use App\Http\Controllers\Controller;
use App\Models\CattleRaising\Collaborator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CollaboratorLookup extends Controller
{
    public function select2(Request $request): JsonResponse
    {
        $term = $request->input('term');

        $query = Collaborator::enabled();

        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('id', 'like', "%$term%")
                    ->orWhere('name', 'like', "%$term%")
                    ->orWhere('role', 'like', "%$term%")
                    ->orWhere('organization', 'like', "%$term%");
            });
        }

        $query->orderBy('name');

        $results = $query->paginate(15);

        $map = $results->map(
            fn($item) =>
            [
                'id' => $item->id,
                'text' => $item->name,
                'description' => "{$item->role} | {$item->organization}",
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
