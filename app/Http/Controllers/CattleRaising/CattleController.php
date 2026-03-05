<?php

namespace App\Http\Controllers\CattleRaising;

use App\Enums\CattleRaising\CattleEventType;
use App\Http\Controllers\Controller;
use App\Models\CattleRaising\Cattle;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class CattleController extends Controller
{
    public function index(): View
    {
        return view('cattle-raising.cattle.index');
    }

    public function create(): View
    {
        return view('cattle-raising.cattle.create');
    }

    public function show(int $cattleId): View
    {
        $cattle                 = Cattle::findOrFail($cattleId);
        $lastHealthEvent        = $cattle->lastEvent(CattleEventType::HEALTH);
        $lastPalpationEvent     = $cattle->lastEvent(CattleEventType::PALPATION);
        $descendants            = Cattle::whereAny(['mother_id', 'father_id'], '=', $cattle->id)
            ->paginate(12, ['id', 'name', 'ear_tag', 'internal_tag', 'mother_id', 'father_id'], 'descendantsPage');

        return view('cattle-raising.cattle.show', [
            'cattle'                => $cattle,
            'lastHealthEvent'       => $lastHealthEvent,
            'lastPalpationEvent'    => $lastPalpationEvent,
            'descendants'           => $descendants
        ]);
    }

    public function edit(int $id): View
    {
        abort_if(!Cattle::where('id', $id)->exists(), 404);

        return view('cattle-raising.cattle.edit', [
            'cattleId' => $id
        ]);
    }

    public function weighings(int $id): View
    {
        abort_if(!Cattle::where('id', $id)->exists(), 404);

        return view('cattle-raising.cattle.weighings.show', [
            'cattleId' => $id
        ]);
    }

    public function milkings(int $id): View
    {
        abort_if(!Cattle::where('id', $id)->exists(), 404);

        return view('cattle-raising.cattle.milkings.show', [
            'cattleId' => $id
        ]);
    }

    public function getProfilePhoto(int $id, Request $request): Response
    {
        /** @var Media $media */
        $media = Media::where('model_type', '=', Cattle::class)
            ->where('model_id', '=', $id)
            ->where('collection_name', '=', 'profile_photo')
            ->first();

        abort_if(!$media, 404);

        $conversionName = $request->input('conversion_name');

        if ($conversionName !== null && !$media->hasGeneratedConversion($conversionName)) {
            abort(404, 'La conversión no existe o no ha sido generada.');
        }

        $filePath = $conversionName
            ? $media->getPath($conversionName)
            : $media->getPath();

        abort_if(!is_file($filePath), 404);

        return response()->file($filePath, [
            'Content-Type' => $media->mime_type,
            'Content-Disposition' => 'inline; filename="' . $media->file_name . '"',
        ]);
    }
}
