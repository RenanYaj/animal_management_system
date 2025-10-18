<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Supply;

class DecisionSupportController extends Controller
{
    public function index(Request $request)
    {
        // --- Real data for Priority Barangays ---
        // Top 3 barangays by total animal population
        $topPopulation = DB::table('barangay_info')
            ->select('barangay_info.barangay_name', DB::raw('COALESCE(SUM(animal_info.quantity),0) as total'))
            ->leftJoin('new_survey', 'barangay_info.id', '=', 'new_survey.barangay_info_id')
            ->leftJoin('animal_info', 'new_survey.id', '=', 'animal_info.new_survey_id')
            ->groupBy('barangay_info.barangay_name')
            ->orderByDesc('total')
            ->limit(3)
            ->get();
        $popPriority = ['High', 'Medium', 'Low'];
        $priorityBarangays = [];
        foreach ($topPopulation as $i => $row) {
            $priorityBarangays[] = [
                'name' => $row->barangay_name,
                'priority' => $popPriority[$i] ?? 'Low',
                'reason' => 'Large animal population',
            ];
        }
        // Top 3 barangays by unvaccinated pet animals (Dog/Cat, any reason)
        $topUnvaccinated = DB::table('barangay_info')
            ->select('barangay_info.barangay_name', DB::raw('COALESCE(SUM(animal_info.quantity),0) as total'))
            ->leftJoin('new_survey', 'barangay_info.id', '=', 'new_survey.barangay_info_id')
            ->leftJoin('animal_info', function($join) {
                $join->on('new_survey.id', '=', 'animal_info.new_survey_id')
                    ->whereIn('animal_info.type', ['Dog', 'Cat'])
                    ->where('animal_info.vaccination_status', 'Unvaccinated');
            })
            ->groupBy('barangay_info.barangay_name')
            ->orderByDesc('total')
            ->limit(3)
            ->get();
        $unvaxPriority = ['High', 'Medium', 'Low'];
        foreach ($topUnvaccinated as $i => $row) {
            if ($row->total > 0) {
                $priorityBarangays[] = [
                    'name' => $row->barangay_name,
                    'priority' => $unvaxPriority[$i] ?? 'Low',
                    'reason' => 'Low vaccination coverage',
                ];
            }
        }
        // --- End real data for Priority Barangays ---

        // --- Owners with Highest Number of Animals (All data for filtering) ---
        $topOwners = DB::table('animal_info')
            ->join('new_survey', 'animal_info.new_survey_id', '=', 'new_survey.id')
            ->join('owner_info', 'new_survey.owner_info_id', '=', 'owner_info.id')
            ->join('barangay_info', 'new_survey.barangay_info_id', '=', 'barangay_info.id')
            ->select(
                'owner_info.id as owner_id',
                DB::raw(
                    'CONCAT(' .
                        'owner_info.firstname, " ", ' .
                        'COALESCE(NULLIF(owner_info.middlename, ""), ""), ' .
                        'CASE WHEN owner_info.middlename IS NOT NULL AND owner_info.middlename != "" THEN ". " ELSE "" END, ' .
                        'owner_info.lastname, ' .
                        'CASE WHEN owner_info.suffix IS NOT NULL AND owner_info.suffix != "" THEN CONCAT(" ", owner_info.suffix) ELSE "" END' .
                    ') as owner_name'
                ),
                'barangay_info.barangay_name',
                DB::raw('SUM(animal_info.quantity) as total_animals')
            )
            ->groupBy('owner_info.id', 'owner_info.firstname', 'owner_info.middlename', 'owner_info.lastname', 'owner_info.suffix', 'barangay_info.barangay_name')
            ->orderByDesc('total_animals')
            ->get();

        // Get supplies, stock_level is auto-generated in the model
    $restockSupplies = Supply::with('category')
        ->get()
        ->filter(function ($supply) {
            return in_array($supply->stock_level, ['Low', 'Medium']);
        });

    $decisionData = [
        'topOwners' => $topOwners,
        'priorityBarangays' => $priorityBarangays,
        'restockSupplies' => $restockSupplies,
    ];

    return view('admin_dashboard.decision_support', compact('decisionData'));
}

public function getOwnerDetails($ownerId)
{
    // Get detailed owner information
    $ownerDetails = DB::table('owner_info')
        ->join('new_survey', 'owner_info.id', '=', 'new_survey.owner_info_id')
        ->join('barangay_info', 'new_survey.barangay_info_id', '=', 'barangay_info.id')
        ->join('household_info', 'new_survey.household_info_id', '=', 'household_info.id')
        ->where('owner_info.id', $ownerId)
        ->select(
            'owner_info.id as owner_id',
            'owner_info.firstname',
            'owner_info.middlename',
            'owner_info.lastname',
            'owner_info.suffix',
            'owner_info.contact_number',
            'barangay_info.barangay_name',
            'barangay_info.zipcode',
            'barangay_info.city',
            'barangay_info.province',
            'household_info.household_number',
            'household_info.household_type',
            'household_info.purok',
            'household_info.survey_date',
            'household_info.owner_signature'
        )
        ->first();

    // Get animal information for this owner
    $animalDetails = DB::table('animal_info')
        ->join('new_survey', 'animal_info.new_survey_id', '=', 'new_survey.id')
        ->where('new_survey.owner_info_id', $ownerId)
        ->select(
            'animal_info.name',
            'animal_info.type',
            'animal_info.breed',
            'animal_info.gender',
            'animal_info.age',
            'animal_info.quantity',
            'animal_info.vaccination_status',
            'animal_info.birthdate',
            'animal_info.vaccination_date'
        )
        ->get();

    return response()->json([
        'owner' => $ownerDetails,
        'animals' => $animalDetails
    ]);
}
}