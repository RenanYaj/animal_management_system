<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AnimalInfo;
use App\Models\BarangayInfo;
use App\Models\NewSurvey;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Supply;


class AnalyticsController extends Controller
{
    public function index()
    {
        // Get all barangays for the chart
        $barangays = BarangayInfo::all()->pluck('barangay_name')->toArray();
        
        // Get animal population data for all time (default)
        $animalPopulationData = $this->getAnimalPopulationByBarangay();
        
        // Get total animal population and growth data
        $totalPopulation = $this->getTotalAnimalPopulation();
        $populationGrowth = $this->getPopulationGrowth(request());
        
        return view('admin_dashboard.analytics', compact('barangays', 'animalPopulationData', 'totalPopulation', 'populationGrowth'));
    }

    public function getAnimalPopulationByBarangay(Request $request = null)
    {
        // Return static dummy data matching the frontend
        $dummyData = [
            'labels' => ['Aplaya', 'Balabag', 'Binaton', 'Cogon'],
            'datasets' => [[
                'label' => 'Total Animal',
                'data' => [100, 80, 60, 40],
            ]],
            'period' => $request ? $request->input('period', 'weekly') : 'weekly'
        ];
        if ($request && $request->expectsJson()) {
            return response()->json($dummyData);
        }
        return $dummyData;
    }

    public function getTotalAnimalPopulation()
    {
        return AnimalInfo::sum('quantity');
    }

    public function getPopulationGrowth(Request $request)
    {
        $period = $request->input('period', 'weekly');
        $today = now();
        $currentStart = $currentEnd = $prevStart = $prevEnd = null;

        if ($period === 'weekly') {
            // Last 7 days (including today)
            $currentStart = $today->copy()->subDays(6)->startOfDay();
            $currentEnd = $today->copy()->endOfDay();
            // Previous 7 days
            $prevStart = $today->copy()->subDays(13)->startOfDay();
            $prevEnd = $today->copy()->subDays(7)->endOfDay();
        } elseif ($period === 'monthly') {
            // Current month
            $currentStart = $today->copy()->startOfMonth();
            $currentEnd = $today->copy()->endOfDay();
            // Previous month
            $prevStart = $today->copy()->subMonth()->startOfMonth();
            $prevEnd = $today->copy()->subMonth()->endOfMonth();
        } elseif ($period === 'yearly') {
            // Current year: Jan 1 to today
            $currentStart = $today->copy()->startOfYear();
            $currentEnd = $today->copy()->endOfDay();
            // Previous year: Jan 1 to Dec 31 of last year
            $prevStart = $today->copy()->subYear()->startOfYear();
            $prevEnd = $today->copy()->subYear()->endOfYear();
        } else {
            // Default to weekly
            $currentStart = $today->copy()->subDays(6)->startOfDay();
            $currentEnd = $today->copy()->endOfDay();
            $prevStart = $today->copy()->subDays(13)->startOfDay();
            $prevEnd = $today->copy()->subDays(7)->endOfDay();
        }

        // Use survey_date from household_info for all calculations
        $currentTotal = DB::table('animal_info')
            ->join('new_survey', 'animal_info.new_survey_id', '=', 'new_survey.id')
            ->join('household_info', 'new_survey.household_info_id', '=', 'household_info.id')
            ->whereBetween('household_info.survey_date', [$currentStart->toDateString(), $currentEnd->toDateString()])
            ->sum('animal_info.quantity');
            
        $previousTotal = DB::table('animal_info')
            ->join('new_survey', 'animal_info.new_survey_id', '=', 'new_survey.id')
            ->join('household_info', 'new_survey.household_info_id', '=', 'household_info.id')
            ->whereBetween('household_info.survey_date', [$prevStart->toDateString(), $prevEnd->toDateString()])
            ->sum('animal_info.quantity');
        
        if ($previousTotal == 0) {
            if ($currentTotal == 0) {
                $percentageChange = 0;
            } else {
                $percentageChange = null; // Not a real percentage
            }
        } else {
            $percentageChange = (($currentTotal - $previousTotal) / $previousTotal) * 100;
        }
        
        // Fix isIncrease logic
        if ($currentTotal > $previousTotal) {
            $isIncrease = true;
        } elseif ($currentTotal < $previousTotal) {
            $isIncrease = false;
        } else {
            $isIncrease = null; // No change
        }
        
        // Guarantee isIncrease is boolean or null in JSON
        $result = [
            'current' => $currentTotal,
            'previous' => $previousTotal,
            'percentage' => round($percentageChange, 1),
            'isIncrease' => is_bool($isIncrease) ? $isIncrease : null,
            'period' => $period
        ];
        
        if ($request && $request->expectsJson()) {
            return response()->json($result);
        }
        
        return $result;
    }

    public function getAnimalPopulationByBarangayPeriod(Request $request)
    {
        $period = $request->input('period', 'weekly');
        $barangays = [
            'Aplaya', 'Balabag', 'Binaton', 'Cogon', 'Colorado', 'Dawis', 'Dulangan', 'Goma', 'Igpit', 'Kiagot',
            'Lungag', 'Mahayahay', 'Matti', 'Kapatagan (Rizal)', 'Ruparan', 'San Agustin', 'San Jose (Balutakay)',
            'San Miguel (Odaca)', 'San Roque', 'Sinawilan', 'Soong', 'Tiguman', 'Tres de Mayo',
            'Zone 1 (Poblacion)', 'Zone 2 (Poblacion)', 'Zone 3 (Poblacion)'
        ];

        // Determine date range
        $today = now();
        if ($period === 'weekly') {
            $start = $today->copy()->subDays(6)->startOfDay(); // last 7 days including today
        } elseif ($period === 'monthly') {
            $start = $today->copy()->startOfMonth();
        } elseif ($period === 'yearly') {
            $start = $today->copy()->startOfYear();
        } else {
            $start = $today->copy()->subDays(6)->startOfDay(); // default to weekly
        }
        $end = $today->copy()->endOfDay();

        // Query: For each barangay, sum animal quantity for surveys in date range
        $results = DB::table('barangay_info')
            ->select('barangay_info.barangay_name', DB::raw('COALESCE(SUM(animal_info.quantity),0) as total_animals'))
            ->leftJoin('new_survey', 'barangay_info.id', '=', 'new_survey.barangay_info_id')
            ->leftJoin('household_info', 'new_survey.household_info_id', '=', 'household_info.id')
            ->leftJoin('animal_info', 'new_survey.id', '=', 'animal_info.new_survey_id')
            ->whereIn('barangay_info.barangay_name', $barangays)
            ->whereBetween('household_info.survey_date', [$start->toDateString(), $end->toDateString()])
            ->groupBy('barangay_info.barangay_name')
            ->get()
            ->keyBy('barangay_name');

        // Prepare data for all barangays (even those with 0)
        $data = [];
        foreach ($barangays as $barangay) {
            $data[] = isset($results[$barangay]) ? (int)$results[$barangay]->total_animals : 0;
        }

        return response()->json([
            'labels' => $barangays,
            'datasets' => [[
                'label' => 'Total Animals',
                'data' => $data,
            ]],
            'period' => $period
        ]);
    }

    public function getTotalAnimalPopulationByPeriod(Request $request)
    {
        $period = $request->input('period', 'weekly');
        $today = now();
        if ($period === 'weekly') {
            $start = $today->copy()->subDays(6)->startOfDay();
        } elseif ($period === 'monthly') {
            $start = $today->copy()->startOfMonth();
        } elseif ($period === 'yearly') {
            $start = $today->copy()->startOfYear();
        } else {
            $start = $today->copy()->subDays(6)->startOfDay();
        }
        $end = $today->copy()->endOfDay();

        $total = DB::table('animal_info')
            ->join('new_survey', 'animal_info.new_survey_id', '=', 'new_survey.id')
            ->join('household_info', 'new_survey.household_info_id', '=', 'household_info.id')
            ->whereBetween('household_info.survey_date', [$start->toDateString(), $end->toDateString()])
            ->sum('animal_info.quantity');

        return response()->json(['total' => (int)$total, 'period' => $period]);
    }

    public function getVaccinationCoverageRates(Request $request)
    {
        $period = $request->input('period', 'weekly');
        $today = now();
        if ($period === 'weekly') {
            $start = $today->copy()->subDays(6)->startOfDay();
        } elseif ($period === 'monthly') {
            $start = $today->copy()->startOfMonth();
        } elseif ($period === 'yearly') {
            $start = $today->copy()->startOfYear();
        } else {
            $start = $today->copy()->subDays(6)->startOfDay();
        }
        $end = $today->copy()->endOfDay();

        $petTypes = ['Dog', 'Cat'];

        $vaccinated = DB::table('animal_info')
            ->join('new_survey', 'animal_info.new_survey_id', '=', 'new_survey.id')
            ->join('household_info', 'new_survey.household_info_id', '=', 'household_info.id')
            ->whereIn('animal_info.type', $petTypes)
            ->whereBetween('household_info.survey_date', [$start->toDateString(), $end->toDateString()])
            ->where('animal_info.vaccination_status', 'Vaccinated')
            ->sum('animal_info.quantity');

        $unvaccinated = DB::table('animal_info')
            ->join('new_survey', 'animal_info.new_survey_id', '=', 'new_survey.id')
            ->join('household_info', 'new_survey.household_info_id', '=', 'household_info.id')
            ->whereIn('animal_info.type', $petTypes)
            ->whereBetween('household_info.survey_date', [$start->toDateString(), $end->toDateString()])
            ->where('animal_info.vaccination_status', 'Unvaccinated')
            ->sum('animal_info.quantity');

        $total = $vaccinated + $unvaccinated;
        if ($total > 0) {
            $vaccinated_percentage = round(($vaccinated / $total) * 100, 1);
            $unvaccinated_percentage = round(($unvaccinated / $total) * 100, 1);
        } else {
            $vaccinated_percentage = 0;
            $unvaccinated_percentage = 0;
        }
        // Cap at 100
        $vaccinated_percentage = min($vaccinated_percentage, 100);
        $unvaccinated_percentage = min($unvaccinated_percentage, 100);

        return response()->json([
            'vaccinated' => (int)$vaccinated,
            'unvaccinated' => (int)$unvaccinated,
            'vaccinated_percentage' => $vaccinated_percentage,
            'unvaccinated_percentage' => $unvaccinated_percentage,
            'period' => $period
        ]);
    }

    public function getServiceNeedsDistribution(Request $request)
    {
        $period = $request->input('period', 'weekly');
        $today = now();
        if ($period === 'weekly') {
            $start = $today->copy()->subDays(6)->startOfDay();
        } elseif ($period === 'monthly') {
            $start = $today->copy()->startOfMonth();
        } elseif ($period === 'yearly') {
            $start = $today->copy()->startOfYear();
        } else {
            $start = $today->copy()->subDays(6)->startOfDay();
        }
        $end = $today->copy()->endOfDay();

        // Pet Animals (unvaccinated Dog/Cat)
        $petTypes = ['Dog', 'Cat'];
        $pet = DB::table('barangay_info')
            ->select('barangay_info.barangay_name', DB::raw('COALESCE(SUM(animal_info.quantity),0) as total'))
            ->leftJoin('new_survey', 'barangay_info.id', '=', 'new_survey.barangay_info_id')
            ->leftJoin('household_info', 'new_survey.household_info_id', '=', 'household_info.id')
            ->leftJoin('animal_info', function($join) use ($petTypes) {
                $join->on('new_survey.id', '=', 'animal_info.new_survey_id')
                    ->whereIn('animal_info.type', $petTypes)
                    ->where('animal_info.vaccination_status', 'Unvaccinated');
            })
            ->whereBetween('household_info.survey_date', [$start->toDateString(), $end->toDateString()])
            ->groupBy('barangay_info.barangay_name')
            ->orderByDesc('total')
            ->first();

        // Livestock
        $livestockTypes = ['Buffalo', 'Cattle', 'Goat', 'Horse', 'Sheep', 'Swine'];
        $livestock = DB::table('barangay_info')
            ->select('barangay_info.barangay_name', DB::raw('COALESCE(SUM(animal_info.quantity),0) as total'))
            ->leftJoin('new_survey', 'barangay_info.id', '=', 'new_survey.barangay_info_id')
            ->leftJoin('household_info', 'new_survey.household_info_id', '=', 'household_info.id')
            ->leftJoin('animal_info', function($join) use ($livestockTypes) {
                $join->on('new_survey.id', '=', 'animal_info.new_survey_id')
                    ->whereIn('animal_info.type', $livestockTypes);
            })
            ->whereBetween('household_info.survey_date', [$start->toDateString(), $end->toDateString()])
            ->groupBy('barangay_info.barangay_name')
            ->orderByDesc('total')
            ->first();

        // Poultry
        $poultryTypes = ['Chicken', 'Duck', 'Goose', 'Turkey', 'Quail'];
        $poultry = DB::table('barangay_info')
            ->select('barangay_info.barangay_name', DB::raw('COALESCE(SUM(animal_info.quantity),0) as total'))
            ->leftJoin('new_survey', 'barangay_info.id', '=', 'new_survey.barangay_info_id')
            ->leftJoin('household_info', 'new_survey.household_info_id', '=', 'household_info.id')
            ->leftJoin('animal_info', function($join) use ($poultryTypes) {
                $join->on('new_survey.id', '=', 'animal_info.new_survey_id')
                    ->whereIn('animal_info.type', $poultryTypes);
            })
            ->whereBetween('household_info.survey_date', [$start->toDateString(), $end->toDateString()])
            ->groupBy('barangay_info.barangay_name')
            ->orderByDesc('total')
            ->first();

        return response()->json([
            'pet' => [
                'barangay' => $pet ? $pet->barangay_name : 'N/A',
                'total' => $pet ? (int)$pet->total : 0
            ],
            'livestock' => [
                'barangay' => $livestock ? $livestock->barangay_name : 'N/A',
                'total' => $livestock ? (int)$livestock->total : 0
            ],
            'poultry' => [
                'barangay' => $poultry ? $poultry->barangay_name : 'N/A',
                'total' => $poultry ? (int)$poultry->total : 0
            ]
        ]);
    }

    public function getSupplyUsageTrends(Request $request)
    {
        $period = $request->input('period', 'monthly');
        $now = now();
        
        $labels = [];
        $datasets = [];
        $supplyNames = Supply::pluck('name', 'id');
        $supplyUnits = Supply::pluck('unit', 'id');

        if ($period === 'monthly') {
            // Each month of current year
            $labels = [
                'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
            ];
            $year = $now->year;
            $data = [];
            foreach ($supplyNames as $supplyId => $supplyName) {
                $unit = $supplyUnits[$supplyId] ?? '';
                $label = $unit ? ("$supplyName ($unit)") : $supplyName;
                $monthly = array_fill(1, 12, 0);
                
                // Query using the new pivot table structure
                $results = DB::table('service_supplies')
                    ->join('services', 'service_supplies.service_id', '=', 'services.id')
                    ->where('service_supplies.supply_id', $supplyId)
                    ->whereYear('services.date_provided', $year)
                    ->selectRaw('MONTH(services.date_provided) as month, SUM(service_supplies.quantity_used) as total')
                    ->groupBy('month')
                    ->pluck('total', 'month');
                    
                foreach ($results as $month => $total) {
                    $monthly[$month] = (int)$total;
                }
                $data[] = [
                    'label' => $label,
                    'data' => array_values($monthly),
                ];
            }
            $datasets = $data;
        } elseif ($period === 'weekly') {
            // Each week of current month
            $year = $now->year;
            $month = $now->month;
            $start = $now->copy()->startOfMonth();
            $end = $now->copy()->endOfMonth();
            $weeks = [];
            $weekLabels = [];
            $weekStart = $start->copy();
            $i = 1;
            while ($weekStart->lt($end)) {
                $weekEnd = $weekStart->copy()->endOfWeek();
                if ($weekEnd->gt($end)) $weekEnd = $end->copy();
                $weeks[] = [$weekStart->copy(), $weekEnd->copy()];
                $weekLabels[] = 'Week ' . $i;
                $weekStart = $weekEnd->addDay();
                $i++;
            }
            $labels = $weekLabels;
            $data = [];
            foreach ($supplyNames as $supplyId => $supplyName) {
                $unit = $supplyUnits[$supplyId] ?? '';
                $label = $unit ? ("$supplyName ($unit)") : $supplyName;
                $weekly = array_fill(0, count($weeks), 0);
                foreach ($weeks as $w => [$wStart, $wEnd]) {
                    // Query using the new pivot table structure
                    $total = DB::table('service_supplies')
                        ->join('services', 'service_supplies.service_id', '=', 'services.id')
                        ->where('service_supplies.supply_id', $supplyId)
                        ->whereBetween('services.date_provided', [$wStart->toDateString(), $wEnd->toDateString()])
                        ->sum('service_supplies.quantity_used');
                    $weekly[$w] = (int)$total;
                }
                $data[] = [
                    'label' => $label,
                    'data' => $weekly,
                ];
            }
            $datasets = $data;
        } elseif ($period === 'yearly') {
            // Compare current year and last year
            $years = [$now->year - 1, $now->year];
            $labels = [$years[0], $years[1]];
            $data = [];
            foreach ($supplyNames as $supplyId => $supplyName) {
                $unit = $supplyUnits[$supplyId] ?? '';
                $label = $unit ? ("$supplyName ($unit)") : $supplyName;
                $yearly = [0, 0];
                foreach ($years as $y => $year) {
                    // Query using the new pivot table structure
                    $total = DB::table('service_supplies')
                        ->join('services', 'service_supplies.service_id', '=', 'services.id')
                        ->where('service_supplies.supply_id', $supplyId)
                        ->whereYear('services.date_provided', $year)
                        ->sum('service_supplies.quantity_used');
                    $yearly[$y] = (int)$total;
                }
                $data[] = [
                    'label' => $label,
                    'data' => $yearly,
                ];
            }
            $datasets = $data;
        }
        return response()->json([
            'labels' => $labels,
            'datasets' => $datasets
        ]);
    }

    public function getSupplyUsagePercentage(Request $request)
    {
        $period = $request->input('period', 'weekly');
        $now = now();
        $supplyQuery = Supply::query();
        $supplyIds = $supplyQuery->pluck('id');
        $percentages = [];
        foreach ($supplyIds as $supplyId) {
            $supply = Supply::find($supplyId);
            if (!$supply) continue;
            // Initial quantity at start of period
            $initial = $supply->quantity;
            // Used in period
            $used = 0;
            if ($period === 'weekly') {
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                $weeks = [];
                $weekStart = $start->copy();
                while ($weekStart->lt($end)) {
                    $weekEnd = $weekStart->copy()->endOfWeek();
                    if ($weekEnd->gt($end)) $weekEnd = $end->copy();
                    $weeks[] = [$weekStart->copy(), $weekEnd->copy()];
                    $weekStart = $weekEnd->addDay();
                }
                // Use current week
                $currentWeek = null;
                foreach ($weeks as $w) {
                    if ($now->between($w[0], $w[1])) {
                        $currentWeek = $w;
                        break;
                    }
                }
                if ($currentWeek) {
                    // Query using the new pivot table structure
                    $used = DB::table('service_supplies')
                        ->join('services', 'service_supplies.service_id', '=', 'services.id')
                        ->where('service_supplies.supply_id', $supplyId)
                        ->whereBetween('services.date_provided', [$currentWeek[0]->toDateString(), $currentWeek[1]->toDateString()])
                        ->sum('service_supplies.quantity_used');
                }
            } elseif ($period === 'monthly') {
                // Query using the new pivot table structure
                $used = DB::table('service_supplies')
                    ->join('services', 'service_supplies.service_id', '=', 'services.id')
                    ->where('service_supplies.supply_id', $supplyId)
                    ->whereYear('services.date_provided', $now->year)
                    ->whereMonth('services.date_provided', $now->month)
                    ->sum('service_supplies.quantity_used');
            } elseif ($period === 'yearly') {
                // Query using the new pivot table structure
                $used = DB::table('service_supplies')
                    ->join('services', 'service_supplies.service_id', '=', 'services.id')
                    ->where('service_supplies.supply_id', $supplyId)
                    ->whereYear('services.date_provided', $now->year)
                    ->sum('service_supplies.quantity_used');
            }
            if ($initial > 0) {
                $percentages[] = ($used / $initial) * 100;
            }
        }
        $average = count($percentages) > 0 ? round(array_sum($percentages) / count($percentages), 1) : 0;
        return response()->json(['average_percentage_used' => $average]);
    }
} 