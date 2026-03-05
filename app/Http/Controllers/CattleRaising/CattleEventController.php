<?php

namespace App\Http\Controllers\CattleRaising;

use App\Http\Controllers\Controller;
use App\Models\CattleRaising\CattleEvent\CattleEvent;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CattleEventController extends Controller
{
    public function index(): View
    {
        return view('cattle-raising.cattle-events.index');
    }

    public function create(Request $request): View
    {
        return view('cattle-raising.cattle-events.create', [
            'cattleId' => $request->input('cattleId')
        ]);
    }

    public function edit(int $id, Request $request): View
    {
        abort_if(!CattleEvent::where('id', $id)->exists(), 404);

        return view('cattle-raising.cattle-events.edit', [
            'cattleEventId' => $id,
            'cattleId'      => $request->input('cattleId')
        ]);
    }
}
