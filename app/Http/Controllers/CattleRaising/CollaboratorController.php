<?php

namespace App\Http\Controllers\CattleRaising;

use App\Http\Controllers\Controller;
use App\Models\CattleRaising\Collaborator;
use Illuminate\Contracts\View\View;

class CollaboratorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('cattle-raising.collaborators.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('cattle-raising.collaborators.create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View
    {
        abort_if(!Collaborator::where('id', $id)->exists(), 404);

        return view('cattle-raising.collaborators.edit', [
            'collaboratorId' => $id
        ]);
    }
}
