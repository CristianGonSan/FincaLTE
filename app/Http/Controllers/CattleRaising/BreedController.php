<?php

namespace App\Http\Controllers\CattleRaising;

use App\Http\Controllers\Controller;

use App\Models\CattleRaising\Breed;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BreedController extends Controller
{
    public function index(): View
    {
        return view('cattle-raising.breeds.index');
    }

    public function create(): View
    {
        return view('cattle-raising.breeds.create');
    }

    public function edit(int $id): View
    {
        abort_if(!Breed::where('id', $id)->exists(), 404);

        return view('cattle-raising.breeds.edit', [
            'breedId' => $id
        ]);
    }
}
