<?php

namespace App\Http\Controllers\Lookups;

use App\Http\Controllers\Controller;
use App\Models\CattleRaising\Cattle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CattleLookup extends Controller
{
    public function select2(Request $request): JsonResponse
    {
        $term = $request->input('term');

        $sex = $request->input('sex');

        $query = Cattle::enabled();

        if ($sex) {
            $query->where('sex', '=', $sex);
        }

        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('id', 'like', "%$term%")
                    ->orWhere('name', 'like', "%$term%")
                    ->orWhere('ear_tag', 'like', "%$term%")
                    ->orWhere('internal_tag', 'like', "%$term%");
            });
        }

        $results = $query->paginate(15);

        $map = $results->map(
            fn($item) =>
            [
                'id' => $item->id,
                'text' => $item->zootechnical_category->label() . ' | ' . $item->identify()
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
