<?php

namespace App\Http\Controllers\CattleRaising;

use App\Http\Controllers\Controller;
use App\Models\CattleRaising\Medication;
use Illuminate\Contracts\View\View;

class MedicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('cattle-raising.medications.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('cattle-raising.medications.create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View
    {
        abort_if(!Medication::where('id', $id)->exists(), 404);

        return view('cattle-raising.medications.edit', [
            'medicationId' => $id
        ]);
    }
}
