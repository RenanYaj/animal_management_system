<?php

namespace App\Http\Controllers\UserController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AnimalInfo;
use App\Models\NewSurvey;
use App\Models\BarangayInfo;
use Illuminate\Support\Facades\Auth;

class UserReportController extends Controller
{
    /**
     * Display the reports page
     */
    public function index(Request $request)
    {
        // Check if this is an AJAX request for modal data
        if ($request->ajax() && $request->has('modal')) {
            return $this->handleModalAjax($request);
        }

        // Check if this is an AJAX request to generate reports
        if ($request->ajax() && $request->has('generate_report')) {
            return $this->generateReportData($request);
        }

        // Get the authenticated user
        $user = Auth::user();
        
        // Get the user's assigned barangay
        $assignedBarangay = $user->assigned_barangay;
        
        // Return empty data initially
        return view('user_dashboard.user_report', [
            'animalStats' => [
                'pet_animals' => 0,
                'livestock' => 0,
                'poultry' => 0,
                'others' => 0,
                'total' => 0,
                'male' => 0,
                'female' => 0
            ],
            'animalList' => collect(),
            'assignedBarangay' => $assignedBarangay,
            'highestPurokData' => [
                'purok_name' => 'No data',
                'count' => 0
            ],
            'petAnimalsList' => collect(),
            'petAnimalsPagination' => ['last_page' => 1],
            'livestockList' => collect(),
            'livestockPagination' => ['last_page' => 1],
            'poultryList' => collect(),
            'poultryPagination' => ['last_page' => 1],
            'othersList' => collect(),
            'othersPagination' => ['last_page' => 1]
        ]);
    }

    /**
     * Generate report data via AJAX
     */
    private function generateReportData(Request $request)
    {
        $user = Auth::user();
        $assignedBarangay = $user->assigned_barangay;
        
        // Get animal statistics for the user's assigned barangay
        $animalStats = $this->getAnimalStatsByBarangay($assignedBarangay, $user->id);
        
        // Get animal list for the user's assigned barangay
        $animalList = $this->getAnimalListByBarangay($assignedBarangay, $user->id);
        
        // Get highest purok data
        $highestPurokData = $this->getHighestPurokData($assignedBarangay, $user->id);

        // Get animal lists by type
        $petAnimalsList = $this->getAnimalsByType($assignedBarangay, $user->id, 'pet');
        $livestockList = $this->getAnimalsByType($assignedBarangay, $user->id, 'livestock');
        $poultryList = $this->getAnimalsByType($assignedBarangay, $user->id, 'poultry');
        $othersList = $this->getAnimalsByType($assignedBarangay, $user->id, 'others');

        // Get animal lists by gender
        $maleAnimalsList = $this->getAnimalsByGender($assignedBarangay, $user->id, 'male');
        $femaleAnimalsList = $this->getAnimalsByGender($assignedBarangay, $user->id, 'female');

        return response()->json([
            'status' => 'success',
            'data' => [
            'animalStats' => $animalStats,
            'animalList' => $animalList,
                'highestPurokData' => $highestPurokData,
                'petAnimalsList' => $petAnimalsList['data'],
                'petAnimalsPagination' => $petAnimalsList['pagination'],
                'livestockList' => $livestockList['data'],
                'livestockPagination' => $livestockList['pagination'],
                'poultryList' => $poultryList['data'],
                'poultryPagination' => $poultryList['pagination'],
                'othersList' => $othersList['data'],
                'othersPagination' => $othersList['pagination'],
                'maleAnimalsList' => $maleAnimalsList['data'],
                'maleAnimalsPagination' => $maleAnimalsList['pagination'],
                'femaleAnimalsList' => $femaleAnimalsList['data'],
                'femaleAnimalsPagination' => $femaleAnimalsList['pagination']
            ]
        ]);
    }

    /**
     * Handle AJAX requests for modal data
     */
    private function handleModalAjax(Request $request)
    {
        $user = Auth::user();
        $assignedBarangay = $user->assigned_barangay;
        $modal = $request->get('modal');
        $page = $request->get('page', 1);
        
        // Set the page for the getAnimalsByType method
        $request->merge(['page' => $page]);
        
        $type = '';
        $gender = '';
        $animalData = null;
        
        switch ($modal) {
            case 'petAnimalsModal':
                $type = 'pet';
                $animalData = $this->getAnimalsByType($assignedBarangay, $user->id, $type);
                break;
            case 'livestockModal':
                $type = 'livestock';
                $animalData = $this->getAnimalsByType($assignedBarangay, $user->id, $type);
                break;
            case 'poultryModal':
                $type = 'poultry';
                $animalData = $this->getAnimalsByType($assignedBarangay, $user->id, $type);
                break;
            case 'othersModal':
                $type = 'others';
                $animalData = $this->getAnimalsByType($assignedBarangay, $user->id, $type);
                break;
            case 'maleAnimalsModal':
                $gender = 'male';
                $animalData = $this->getAnimalsByGender($assignedBarangay, $user->id, $gender);
                break;
            case 'femaleAnimalsModal':
                $gender = 'female';
                $animalData = $this->getAnimalsByGender($assignedBarangay, $user->id, $gender);
                break;
            default:
                return response()->json(['status' => 'error', 'message' => 'Invalid modal']);
        }
        
        // Generate HTML for table rows
        $html = '';
        if ($animalData['data']->count() > 0) {
            foreach ($animalData['data'] as $animal) {
                $html .= '<tr>';
                $html .= '<td>' . ($animal['name'] ?? 'N/A') . '</td>';
                $html .= '<td>' . ($animal['type'] ?? 'N/A') . '</td>';
                $html .= '<td>' . ($animal['gender'] ?? 'N/A') . '</td>';
                $html .= '<td>' . ($animal['age'] ?? 'N/A') . '</td>';
                $html .= '<td>' . $animal['owner_name'] . '</td>';
                $html .= '<td>' . $animal['survey_date'] . '</td>';
                $html .= '</tr>';
            }
        } else {
            $html = '<tr><td colspan="6" class="text-center">No animals found in ' . $assignedBarangay . '</td></tr>';
        }
        
        // Generate pagination HTML
        $pagination = '';
        if ($animalData['pagination']['last_page'] > 1) {
            $pagination .= '<nav aria-label="' . ucfirst($type) . ' pagination">';
            $pagination .= '<ul class="pagination pagination-sm">';
            
            // Previous Page Link
            if ($animalData['pagination']['on_first_page']) {
                $pagination .= '<li class="page-item disabled"><span class="page-link">&laquo;</span></li>';
            } else {
                $pagination .= '<li class="page-item"><a class="page-link" href="?page=' . ($animalData['pagination']['current_page'] - 1) . '" data-modal="' . $modal . '">&laquo;</a></li>';
            }
            
            // Pagination Elements
            for ($page = 1; $page <= $animalData['pagination']['last_page']; $page++) {
                if ($page == $animalData['pagination']['current_page']) {
                    $pagination .= '<li class="page-item active"><span class="page-link">' . $page . '</span></li>';
                } else {
                    $pagination .= '<li class="page-item"><a class="page-link" href="?page=' . $page . '" data-modal="' . $modal . '">' . $page . '</a></li>';
                }
            }
            
            // Next Page Link
            if ($animalData['pagination']['has_more_pages']) {
                $pagination .= '<li class="page-item"><a class="page-link" href="?page=' . ($animalData['pagination']['current_page'] + 1) . '" data-modal="' . $modal . '">&raquo;</a></li>';
            } else {
                $pagination .= '<li class="page-item disabled"><span class="page-link">&raquo;</span></li>';
            }
            
            $pagination .= '</ul></nav>';
        }
        
        return response()->json([
            'status' => 'success',
            'html' => $html,
            'pagination' => $pagination
        ]);
    }

    /**
     * Get animal statistics by barangay
     */
    private function getAnimalStatsByBarangay($barangayName, $userId)
    {
        // Define animal categories
        $petAnimals = ['Dog', 'Cat'];
        $livestockAnimals = ['Buffalo', 'Cattle', 'Goat', 'Horse', 'Sheep', 'Swine'];
        $poultryAnimals = ['Chicken', 'Duck', 'Goose', 'Turkey', 'Quail'];
        
        // Get animals from the specific barangay
        $animals = AnimalInfo::whereHas('survey', function($query) use ($barangayName, $userId) {
            $query->whereHas('barangayInfo', function($q) use ($barangayName) {
                $q->where('barangay_name', $barangayName);
            })->where('user_id', $userId);
        })->get();

        $stats = [
            'pet_animals' => 0,
            'livestock' => 0,
            'poultry' => 0,
            'others' => 0,
            'total' => 0,
            'male' => 0,
            'female' => 0
        ];

        foreach ($animals as $animal) {
            $type = ucfirst(strtolower($animal->type));
            $quantity = $animal->quantity ?? 1;
            $gender = strtolower($animal->gender ?? 'unknown');
            
            if (in_array($type, $petAnimals)) {
                $stats['pet_animals'] += $quantity;
            } elseif (in_array($type, $livestockAnimals)) {
                $stats['livestock'] += $quantity;
            } elseif (in_array($type, $poultryAnimals)) {
                $stats['poultry'] += $quantity;
            } else {
                $stats['others'] += $quantity;
            }
            
            // Count by gender
            if ($gender === 'male') {
                $stats['male'] += $quantity;
            } elseif ($gender === 'female') {
                $stats['female'] += $quantity;
            }
            
            $stats['total'] += $quantity;
        }

        return $stats;
    }

    /**
     * Get animal list by barangay
     */
    private function getAnimalListByBarangay($barangayName, $userId)
    {
        return AnimalInfo::whereHas('survey', function($query) use ($barangayName, $userId) {
            $query->whereHas('barangayInfo', function($q) use ($barangayName) {
                $q->where('barangay_name', $barangayName);
            })->where('user_id', $userId);
        })
        ->with(['survey.ownerInfo', 'survey.barangayInfo'])
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function($animal) {
            // Format owner name: First Name + Middle Initial + Last Name + Suffix
            $owner = $animal->survey->ownerInfo;
            $ownerName = $owner->firstname;
            
            // Add middle initial if exists
            if (!empty($owner->middlename)) {
                $ownerName .= ' ' . substr($owner->middlename, 0, 1) . '.';
            }
            
            // Add last name
            $ownerName .= ' ' . $owner->lastname;
            
            // Add suffix if exists
            if (!empty($owner->suffix)) {
                $ownerName .= ' ' . $owner->suffix;
            }
            
            return [
                'id' => $animal->id,
                'name' => $animal->name,
                'type' => $animal->type,
                'breed' => $animal->breed,
                'quantity' => $animal->quantity,
                'purok' => optional($animal->survey->householdInfo)->purok,
                'owner_name' => $ownerName,
                'registration_date' => $animal->survey->householdInfo->survey_date
            ];
        });
    }

    /**
     * Get highest purok data by barangay
     */
    private function getHighestPurokData($barangayName, $userId)
    {
        $purokData = NewSurvey::whereHas('barangayInfo', function($query) use ($barangayName) {
                $query->where('barangay_name', $barangayName);
            })
            ->where('user_id', $userId)
            ->with(['householdInfo', 'animalInfo'])
            ->get()
            ->groupBy('householdInfo.purok')
            ->map(function($surveys) {
                return $surveys->sum(function($survey) {
                    return $survey->animalInfo->sum('quantity');
                });
            })
            ->sortByDesc(function($count) {
                return $count;
            });

        if ($purokData->count() > 0) {
            $firstKey = $purokData->keys()->first();
            $firstValue = $purokData->values()->first();
            
            return [
                'purok_name' => $firstKey,
                'count' => $firstValue
            ];
        }

        return [
            'purok_name' => 'No data',
            'count' => 0
        ];
    }

    /**
     * Get animals by gender for the user's assigned barangay
     */
    private function getAnimalsByGender($barangayName, $userId, $gender)
    {
        // Get animals from the specific barangay, ordered by ID descending (latest first)
        $animals = AnimalInfo::whereHas('survey', function($query) use ($barangayName, $userId) {
            $query->whereHas('barangayInfo', function($q) use ($barangayName) {
                $q->where('barangay_name', $barangayName);
            })->where('user_id', $userId);
        })->orderBy('id', 'desc')->get();

        $filteredAnimals = collect();

        foreach ($animals as $animal) {
            $animalGender = strtolower($animal->gender ?? '');
            
            if ($animalGender === strtolower($gender)) {
                // Format owner name: First Name + Middle Initial + Last Name + Suffix
                $owner = $animal->survey->ownerInfo;
                $ownerName = $owner->firstname;
                
                // Add middle initial if exists
                if (!empty($owner->middlename)) {
                    $ownerName .= ' ' . substr($owner->middlename, 0, 1) . '.';
                }
                
                // Add last name
                $ownerName .= ' ' . $owner->lastname;
                
                // Add suffix if exists
                if (!empty($owner->suffix)) {
                    $ownerName .= ' ' . $owner->suffix;
                }
                
                $filteredAnimals->push([
                    'id' => $animal->id,
                    'name' => $animal->name,
                    'type' => $animal->type,
                    'breed' => $animal->breed,
                    'gender' => $animal->gender,
                    'age' => $animal->age,
                    'quantity' => $animal->quantity,
                    'purok' => optional($animal->survey->householdInfo)->purok,
                    'owner_name' => $ownerName,
                    'survey_date' => $animal->survey->householdInfo->survey_date
                ]);
            }
        }

        // Paginate the results with 6 items per page
        $perPage = 6;
        $currentPage = request()->get('page', 1);
        $offset = ($currentPage - 1) * $perPage;
        
        $paginatedAnimals = $filteredAnimals->slice($offset, $perPage);
        $total = $filteredAnimals->count();
        $lastPage = ceil($total / $perPage);
        
        // Create pagination data
        $pagination = [
            'current_page' => $currentPage,
            'last_page' => $lastPage,
            'per_page' => $perPage,
            'total' => $total,
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total),
            'has_more_pages' => $currentPage < $lastPage,
            'on_first_page' => $currentPage == 1,
            'previous_page_url' => $currentPage > 1 ? request()->url() . '?page=' . ($currentPage - 1) : null,
            'next_page_url' => $currentPage < $lastPage ? request()->url() . '?page=' . ($currentPage + 1) : null,
        ];

        return [
            'data' => $paginatedAnimals,
            'pagination' => $pagination
        ];
    }

    /**
     * Get animals by type for the user's assigned barangay
     */
    private function getAnimalsByType($barangayName, $userId, $type)
    {
        // Define animal categories
        $petAnimals = ['Dog', 'Cat'];
        $livestockAnimals = ['Buffalo', 'Cattle', 'Goat', 'Horse', 'Sheep', 'Swine'];
        $poultryAnimals = ['Chicken', 'Duck', 'Goose', 'Turkey', 'Quail'];
        
        // Get animals from the specific barangay, ordered by ID descending (latest first)
        $animals = AnimalInfo::whereHas('survey', function($query) use ($barangayName, $userId) {
            $query->whereHas('barangayInfo', function($q) use ($barangayName) {
                $q->where('barangay_name', $barangayName);
            })->where('user_id', $userId);
        })->orderBy('id', 'desc')->get();

        $filteredAnimals = collect();

        foreach ($animals as $animal) {
            $animalType = ucfirst(strtolower($animal->type));
            
            $shouldInclude = false;
            
            switch ($type) {
                case 'pet':
                    $shouldInclude = in_array($animalType, $petAnimals);
                    break;
                case 'livestock':
                    $shouldInclude = in_array($animalType, $livestockAnimals);
                    break;
                case 'poultry':
                    $shouldInclude = in_array($animalType, $poultryAnimals);
                    break;
                case 'others':
                    $shouldInclude = !in_array($animalType, array_merge($petAnimals, $livestockAnimals, $poultryAnimals));
                    break;
            }
            
            if ($shouldInclude) {
                // Format owner name: First Name + Middle Initial + Last Name + Suffix
                $owner = $animal->survey->ownerInfo;
                $ownerName = $owner->firstname;
                
                // Add middle initial if exists
                if (!empty($owner->middlename)) {
                    $ownerName .= ' ' . substr($owner->middlename, 0, 1) . '.';
                }
                
                // Add last name
                $ownerName .= ' ' . $owner->lastname;
                
                // Add suffix if exists
                if (!empty($owner->suffix)) {
                    $ownerName .= ' ' . $owner->suffix;
                }
                
                $filteredAnimals->push([
                    'id' => $animal->id,
                    'name' => $animal->name,
                    'type' => $animal->type,
                    'breed' => $animal->breed,
                    'gender' => $animal->gender,
                    'age' => $animal->age,
                    'quantity' => $animal->quantity,
                    'purok' => optional($animal->survey->householdInfo)->purok,
                    'owner_name' => $ownerName,
                    'survey_date' => $animal->survey->householdInfo->survey_date
                ]);
            }
        }

        // Paginate the results with 6 items per page
        $perPage = 6;
        $currentPage = request()->get('page', 1);
        $offset = ($currentPage - 1) * $perPage;
        
        $paginatedAnimals = $filteredAnimals->slice($offset, $perPage);
        $total = $filteredAnimals->count();
        $lastPage = ceil($total / $perPage);
        
        // Create pagination data
        $pagination = [
            'current_page' => $currentPage,
            'last_page' => $lastPage,
            'per_page' => $perPage,
            'total' => $total,
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total),
            'has_more_pages' => $currentPage < $lastPage,
            'on_first_page' => $currentPage == 1,
            'previous_page_url' => $currentPage > 1 ? request()->url() . '?page=' . ($currentPage - 1) : null,
            'next_page_url' => $currentPage < $lastPage ? request()->url() . '?page=' . ($currentPage + 1) : null,
        ];

        return [
            'data' => $paginatedAnimals,
            'pagination' => $pagination
        ];
    }



    /**
     * View a specific report
     */
    public function view($id)
    {
        $animal = AnimalInfo::with(['survey.ownerInfo', 'survey.barangayInfo'])->find($id);
        
        if (!$animal) {
            return redirect()->route('user.reports')->with('error', 'Animal not found');
        }

        return view('user_dashboard.report_view', [
            'animal' => $animal
        ]);
    }

    /**
     * Download a specific report
     */
    public function download($id)
    {
        $animal = AnimalInfo::with(['survey.ownerInfo', 'survey.barangayInfo'])->find($id);
        
        if (!$animal) {
            return redirect()->route('user.reports')->with('error', 'Animal not found');
        }

        // In a real implementation, this would generate and return a file
        return response()->json([
            'message' => 'Report download initiated',
            'animal' => $animal
        ]);
    }
} 