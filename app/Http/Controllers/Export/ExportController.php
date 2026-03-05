<?php

namespace App\Http\Controllers\Export;

use App\Exports\Excel\ExportMilkings;
use App\Exports\Excel\ExportWeighings;
use App\Http\Controllers\Controller;
use App\Models\CattleRaising\Milking;
use App\Models\CattleRaising\Weighing;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function index() {

        return view('export.index');
    }

    public function milkings(Request $request, $cattle_id): BinaryFileResponse
    {
        $items = Milking::whereCattleId($cattle_id)
            ->orderByDesc('milking_date');

        $results = $items->get();

        $export = new ExportMilkings($results);
        $now = now()->format('Y-m-d');
        return Excel::download($export, "Oreños - $now.xlsx");
    }

    public function weighings(Request $request, $cattle_id): BinaryFileResponse
    {
        $items = Weighing::whereCattleId($cattle_id)
            ->orderByDesc('weighing_date');

        $results = $items->get();

        $export = new ExportWeighings($results);
        $now = now()->format('Y-m-d');
        return Excel::download($export, "Pesajes - $now.xlsx");
    }
}
