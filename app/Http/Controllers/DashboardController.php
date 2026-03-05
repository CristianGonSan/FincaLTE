<?php

namespace App\Http\Controllers;

use App\Enums\CattleRaising\Cattle\CattleStatus;
use App\Enums\CattleRaising\Cattle\ZootechnicalCategory;
use App\Models\CattleRaising\Cattle;
use App\Models\CattleRaising\Milking;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $cattleChartData = Cache::remember('dashboard.cattleChartData', now()->addHours(1), function () {

            $counts = Cattle::whereCattleStatus(CattleStatus::AVAILABLE)
                ->select('zootechnical_category', DB::raw('COUNT(*) as total'))
                ->groupBy('zootechnical_category')
                ->pluck('total', 'zootechnical_category');

            $cattleChartData = [
                'labels' => [],
                'data'   => [],
            ];

            foreach (ZootechnicalCategory::cases() as $case) {
                $count = $counts[$case->value] ?? 0;

                if ($count > 0) {
                    $cattleChartData['labels'][] = $case->label();
                    $cattleChartData['data'][]   = $count;
                }
            }
            return $cattleChartData;
        });

        $milkingsChartData = Cache::remember('dashboard.milkingsChartData', now()->addHours(1), function () {
            $milkings = Milking::where('milking_date', '>=', today()->subDays(30))
                ->select('milking_date', DB::raw('SUM(milk_quantity) as total'))
                ->groupBy('milking_date')
                ->orderBy('milking_date', 'desc')
                ->get()->reverse();

            $milkingsChartData = [
                'labels' => [],
                'data'   => [],
            ];

            foreach ($milkings as $milking) {
                $milkingsChartData['labels'][] = $milking->milking_date->format('d/m/y');
                $milkingsChartData['data'][] = number_format($milking->total, 1);
            }

            return $milkingsChartData;
        });

        $totalCattle = Cattle::whereCattleStatus(CattleStatus::AVAILABLE)->count();

        $births = Cattle::whereMonth('birth_date', today()->month)
            ->whereYear('birth_date', today()->year)->count();

        $milkVariation = Cache::remember('dashboard.milkVariation', now()->addHours(1), function () {
            $currentMonth = Milking::whereMonth('milking_date', today()->month)->sum('milk_quantity');
            $lastMonth = Milking::whereMonth('milking_date', today()->subMonth()->month)->sum('milk_quantity');

            return $lastMonth > 0
                ? (($currentMonth - $lastMonth) / $lastMonth) * 100 : 0;
        });


        return view('dashboard', [
            'totalCattle'       => $totalCattle,
            'cattleChartData'   => $cattleChartData,
            'milkingsChartData' => $milkingsChartData,
            'milkVariation'     => $milkVariation,
            'births'            => $births,
        ]);
    }
}
