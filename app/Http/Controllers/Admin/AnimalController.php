<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'newest');
        $vaccinationStatus = $request->input('vaccination_status', 'all');

        // Query surveys instead of individual animals
        $query = \App\Models\NewSurvey::with([
            'barangayInfo',
            'ownerInfo', 
            'householdInfo',
            'animalInfo'
        ]);

        // Robust survey_date search for all 3-part date formats
        $dateFormats = [];
        $normalized = str_replace('/', '-', $search);
        if (preg_match('/^(\d{1,4})-(\d{1,2})-(\d{1,4})$/', $normalized, $matches)) {
            $a = str_pad($matches[1], strlen($matches[1]) == 4 ? 4 : 2, '0', STR_PAD_LEFT);
            $b = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
            $c = str_pad($matches[3], strlen($matches[3]) == 4 ? 4 : 2, '0', STR_PAD_LEFT);
            // Always try all permutations
            $dateFormats[] = "$a-$b-$c"; // Y-m-d or m-d-Y or d-m-Y
            $dateFormats[] = "$c-$a-$b"; // m-d-Y or d-m-Y or Y-m-d
            $dateFormats[] = "$c-$b-$a"; // d-m-Y or Y-m-d or m-d-Y
        }

        if ($search) {
        $query->where(function($q) use ($search, $dateFormats) {
                $q->whereHas('animalInfo', function($aq) use ($search) {
                    $aq->where('type', 'like', "%$search%")
                  ->orWhere('breed', 'like', "%$search%")
                  ->orWhere('gender', 'like', "%$search%")
                       ->orWhere('name', 'like', "%$search%");
                })
                ->orWhereHas('ownerInfo', function($oq) use ($search) {
                      // Individual field searches
                      $oq->where('firstname', 'like', "%$search%")
                         ->orWhere('lastname', 'like', "%$search%")
                         ->orWhere('middlename', 'like', "%$search%")
                         ->orWhere('suffix', 'like', "%$search%")
                         ->orWhere('contact_number', 'like', "%$search%")
                         // Enhanced name combination searches - all possible combinations
                         ->orWhereRaw("CONCAT_WS(' ', firstname, middlename, lastname, suffix) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', firstname, lastname, suffix) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', firstname, middlename, lastname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', firstname, lastname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', lastname, firstname, middlename, suffix) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', lastname, firstname, suffix) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', lastname, firstname, middlename) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', lastname, firstname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', firstname, middlename) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', middlename, lastname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', lastname, middlename) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', firstname, suffix) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', lastname, suffix) LIKE ?", ["%$search%"])
                         // Additional patterns for partial matches
                         ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT(lastname, ' ', firstname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT(firstname, ' ', middlename, ' ', lastname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT(lastname, ' ', firstname, ' ', middlename) LIKE ?", ["%$search%"]);
                  })
                ->orWhereHas('barangayInfo', function($bq) use ($search) {
                      $bq->where('barangay_name', 'like', "%$search%")
                         ->orWhere('zipcode', 'like', "%$search%")
                         ->orWhere('city', 'like', "%$search%")
                       ->orWhere('province', 'like', "%$search%");
              })
                ->orWhereHas('householdInfo', function($hq) use ($search, $dateFormats) {
                  $hq->where('survey_date', 'like', "%$search%")
                     ->orWhere('purok', 'like', "%$search%")
                     ->when(count($dateFormats) > 0, function($query) use ($dateFormats) {
                         foreach ($dateFormats as $format) {
                               $query->orWhere('survey_date', 'like', "%$format%");
                         }
                     });
                  });
            });
        }

        // Filter by vaccination status for pet animals (Dog and Cat)
        if ($vaccinationStatus !== 'all') {
            $query->whereHas('animalInfo', function($q) use ($vaccinationStatus) {
                $q->whereIn('type', ['Dog', 'Cat'])
                  ->where('vaccination_status', ucfirst($vaccinationStatus));
            });
        }

        // Sort by survey creation date
        switch ($sort) {
            case 'oldest': $query->orderBy('created_at', 'asc'); break;
            case 'newest': default: $query->orderBy('created_at', 'desc');
        }

        $surveys = $query->paginate(6)->appends(['search' => $search, 'sort' => $sort, 'vaccination_status' => $vaccinationStatus]);
        return view('admin_dashboard.animal', compact('surveys', 'search', 'sort', 'vaccinationStatus'));
    }

    public function petAnimalsByBarangay(Request $request, $barangay)
    {
        $barangay = urldecode($barangay);
        $type = $request->input('type', 'all');
        $sort = $request->input('sort', 'newest');
        $search = $request->input('search', '');
        $gender = $request->input('gender', 'all');

        $query = \App\Models\AnimalInfo::whereHas('survey.barangayInfo', function($q) use ($barangay) {
            $q->where('barangay_name', $barangay);
        })->whereIn('type', ['Dog', 'Cat']);

        if ($type !== 'all') {
            $query->where('type', $type);
        }
        if ($gender !== 'all') {
            $query->whereRaw('LOWER(gender) = ?', [strtolower($gender)]);
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('breed', 'like', "%$search%")
                  ->orWhere('type', 'like', "%$search%")
                  ->orWhere('age', 'like', "%$search%")
                  ->orWhere('quantity', 'like', "%$search%")
                  ->orWhere('vaccination_status', 'like', "%$search%")
                  ->orWhereHas('survey.ownerInfo', function($oq) use ($search) {
                      $oq->whereRaw("CONCAT_WS(' ', firstname, middlename, lastname, suffix) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', firstname, lastname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', lastname, firstname) LIKE ?", ["%$search%"])
                         ->orWhere('firstname', 'like', "%$search%")
                         ->orWhere('lastname', 'like', "%$search%")
                         ->orWhere('middlename', 'like', "%$search%")
                         ->orWhere('suffix', 'like', "%$search%")
                         ->orWhere('contact_number', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.barangayInfo', function($bq) use ($search) {
                      $bq->where('barangay_name', 'like', "%$search%")
                         ->orWhere('zipcode', 'like', "%$search%")
                         ->orWhere('city', 'like', "%$search%")
                         ->orWhere('province', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.householdInfo', function($hq) use ($search) {
                      $hq->where('survey_date', 'like', "%$search%")
                         ->orWhere('purok', 'like', "%$search%")
                         ;
                  });
            });
        }
        switch ($sort) {
            case 'oldest': $query->orderBy('created_at', 'asc'); break;
            case 'newest': default: $query->orderBy('created_at', 'desc');
        }
        $totalFiltered = $query->count();
        $totalQuantity = $query->sum('quantity');
        $animals = $query->with(['survey.ownerInfo', 'survey.householdInfo'])->paginate(6)->appends(['search' => $search, 'sort' => $sort, 'type' => $type, 'gender' => $gender]);
        return view('admin_dashboard.totalanimals', compact('animals', 'barangay', 'type', 'sort', 'search', 'gender', 'totalFiltered', 'totalQuantity'));
    }

    public function livestockByBarangay(Request $request, $barangay)
    {
        $barangay = urldecode($barangay);
        $type = $request->input('type', 'all');
        $sort = $request->input('sort', 'newest');
        $search = $request->input('search', '');
        $gender = $request->input('gender', 'all');

        $livestockTypes = ['Buffalo', 'Cattle', 'Goat', 'Horse', 'Sheep', 'Swine'];
        $query = \App\Models\AnimalInfo::whereHas('survey.barangayInfo', function($q) use ($barangay) {
            $q->where('barangay_name', $barangay);
        })->whereIn('type', $livestockTypes);

        if ($type !== 'all') {
            $query->where('type', $type);
        }
        if ($gender !== 'all') {
            $query->whereRaw('LOWER(gender) = ?', [strtolower($gender)]);
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('breed', 'like', "%$search%")
                  ->orWhere('type', 'like', "%$search%")
                  ->orWhere('age', 'like', "%$search%")
                  ->orWhere('quantity', 'like', "%$search%")
                  ->orWhere('vaccination_status', 'like', "%$search%")
                  ->orWhereHas('survey.ownerInfo', function($oq) use ($search) {
                      $oq->whereRaw("CONCAT_WS(' ', firstname, middlename, lastname, suffix) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', firstname, lastname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', lastname, firstname) LIKE ?", ["%$search%"])
                         ->orWhere('firstname', 'like', "%$search%")
                         ->orWhere('lastname', 'like', "%$search%")
                         ->orWhere('middlename', 'like', "%$search%")
                         ->orWhere('suffix', 'like', "%$search%")
                         ->orWhere('contact_number', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.barangayInfo', function($bq) use ($search) {
                      $bq->where('barangay_name', 'like', "%$search%")
                         ->orWhere('zipcode', 'like', "%$search%")
                         ->orWhere('city', 'like', "%$search%")
                         ->orWhere('province', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.householdInfo', function($hq) use ($search) {
                      $hq->where('survey_date', 'like', "%$search%")
                         ->orWhere('purok', 'like', "%$search%")
                         ;
                  });
            });
        }
        switch ($sort) {
            case 'oldest': $query->orderBy('created_at', 'asc'); break;
            case 'newest': default: $query->orderBy('created_at', 'desc');
        }
        $totalFiltered = $query->count();
        $totalQuantity = $query->sum('quantity');
        $animals = $query->with(['survey.ownerInfo', 'survey.householdInfo'])->paginate(6)->appends(['search' => $search, 'sort' => $sort, 'type' => $type, 'gender' => $gender]);
        return view('admin_dashboard.totalanimals', compact('animals', 'barangay', 'type', 'sort', 'search', 'gender', 'totalFiltered', 'totalQuantity'));
    }

    public function poultryByBarangay(Request $request, $barangay)
    {
        $barangay = urldecode($barangay);
        $type = $request->input('type', 'all');
        $sort = $request->input('sort', 'newest');
        $search = $request->input('search', '');
        $gender = $request->input('gender', 'all');

        $poultryTypes = ['Chicken', 'Duck', 'Goose', 'Turkey', 'Quail'];
        $query = \App\Models\AnimalInfo::whereHas('survey.barangayInfo', function($q) use ($barangay) {
            $q->where('barangay_name', $barangay);
        })->whereIn('type', $poultryTypes);

        if ($type !== 'all') {
            $query->where('type', $type);
        }
        if ($gender !== 'all') {
            $query->whereRaw('LOWER(gender) = ?', [strtolower($gender)]);
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('breed', 'like', "%$search%")
                  ->orWhere('type', 'like', "%$search%")
                  ->orWhere('age', 'like', "%$search%")
                  ->orWhere('quantity', 'like', "%$search%")
                  ->orWhere('vaccination_status', 'like', "%$search%")
                  ->orWhereHas('survey.ownerInfo', function($oq) use ($search) {
                      $oq->whereRaw("CONCAT_WS(' ', firstname, middlename, lastname, suffix) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', firstname, lastname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', lastname, firstname) LIKE ?", ["%$search%"])
                         ->orWhere('firstname', 'like', "%$search%")
                         ->orWhere('lastname', 'like', "%$search%")
                         ->orWhere('middlename', 'like', "%$search%")
                         ->orWhere('suffix', 'like', "%$search%")
                         ->orWhere('contact_number', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.barangayInfo', function($bq) use ($search) {
                      $bq->where('barangay_name', 'like', "%$search%")
                         ->orWhere('zipcode', 'like', "%$search%")
                         ->orWhere('city', 'like', "%$search%")
                         ->orWhere('province', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.householdInfo', function($hq) use ($search) {
                      $hq->where('survey_date', 'like', "%$search%")
                         ->orWhere('purok', 'like', "%$search%")
                         ;
                  });
            });
        }
        switch ($sort) {
            case 'oldest': $query->orderBy('created_at', 'asc'); break;
            case 'newest': default: $query->orderBy('created_at', 'desc');
        }
        $totalFiltered = $query->count();
        $totalQuantity = $query->sum('quantity');
        $animals = $query->with(['survey.ownerInfo', 'survey.householdInfo'])->paginate(6)->appends(['search' => $search, 'sort' => $sort, 'type' => $type, 'gender' => $gender]);
        return view('admin_dashboard.totalanimals', compact('animals', 'barangay', 'type', 'sort', 'search', 'gender', 'totalFiltered', 'totalQuantity'));
    }

    public function othersByBarangay(Request $request, $barangay)
    {
        $barangay = urldecode($barangay);
        $type = $request->input('type', 'all');
        $sort = $request->input('sort', 'newest');
        $search = $request->input('search', '');
        $gender = $request->input('gender', 'all');

        $excludedTypes = ['Dog', 'Cat', 'Buffalo', 'Cattle', 'Goat', 'Horse', 'Sheep', 'Swine', 'Chicken', 'Duck', 'Goose', 'Turkey', 'Quail'];
        $query = \App\Models\AnimalInfo::whereHas('survey.barangayInfo', function($q) use ($barangay) {
            $q->where('barangay_name', $barangay);
        })->whereNotIn('type', $excludedTypes);

        if ($type !== 'all') {
            $query->where('type', $type);
        }
        if ($gender !== 'all') {
            $query->whereRaw('LOWER(gender) = ?', [strtolower($gender)]);
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('breed', 'like', "%$search%")
                  ->orWhere('type', 'like', "%$search%")
                  ->orWhere('age', 'like', "%$search%")
                  ->orWhere('quantity', 'like', "%$search%")
                  ->orWhere('vaccination_status', 'like', "%$search%")
                  ->orWhereHas('survey.ownerInfo', function($oq) use ($search) {
                      $oq->whereRaw("CONCAT_WS(' ', firstname, middlename, lastname, suffix) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', firstname, lastname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', lastname, firstname) LIKE ?", ["%$search%"])
                         ->orWhere('firstname', 'like', "%$search%")
                         ->orWhere('lastname', 'like', "%$search%")
                         ->orWhere('middlename', 'like', "%$search%")
                         ->orWhere('suffix', 'like', "%$search%")
                         ->orWhere('contact_number', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.barangayInfo', function($bq) use ($search) {
                      $bq->where('barangay_name', 'like', "%$search%")
                         ->orWhere('zipcode', 'like', "%$search%")
                         ->orWhere('city', 'like', "%$search%")
                         ->orWhere('province', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.householdInfo', function($hq) use ($search) {
                      $hq->where('survey_date', 'like', "%$search%")
                         ->orWhere('purok', 'like', "%$search%")
                         ;
                  });
            });
        }
        switch ($sort) {
            case 'oldest': $query->orderBy('created_at', 'asc'); break;
            case 'newest': default: $query->orderBy('created_at', 'desc');
        }
        $totalFiltered = $query->count();
        $totalQuantity = $query->sum('quantity');
        $animals = $query->with(['survey.ownerInfo', 'survey.householdInfo'])->paginate(6)->appends(['search' => $search, 'sort' => $sort, 'type' => $type, 'gender' => $gender]);
        return view('admin_dashboard.totalanimals', compact('animals', 'barangay', 'type', 'sort', 'search', 'gender', 'totalFiltered', 'totalQuantity'));
    }

    public function downloadCsv(Request $request)
    {
        $animals = \App\Models\AnimalInfo::with([
            'survey.barangayInfo',
            'survey.ownerInfo',
            'survey.householdInfo'
        ])->get();

        $callback = function() use ($animals) {
            $file = fopen('php://output', 'w');
            // CSV header with all fields
            fputcsv($file, [
                'Barangay', 'Zipcode', 'City', 'Province',
                'Owner Name', 'Owner Contact',
                'Household Number', 'Household Type', 'Purok', 'Survey Date',
                'Animal Type', 'Breed', 'Age', 'Gender', 'Quantity', 'Name', 
                'Vaccination Status', 'Vaccination Date', 'Birthdate', 'Other Type'
            ]);
            foreach ($animals as $animal) {
                $barangay = $animal->survey && $animal->survey->barangayInfo ? $animal->survey->barangayInfo : null;
                $owner = $animal->survey && $animal->survey->ownerInfo ? $animal->survey->ownerInfo : null;
                $household = $animal->survey && $animal->survey->householdInfo ? $animal->survey->householdInfo : null;
                fputcsv($file, [
                    $barangay->barangay_name ?? '',
                    $barangay->zipcode ?? '',
                    $barangay->city ?? '',
                    $barangay->province ?? '',
                    ($owner ? ($owner->firstname . ' ' . $owner->middlename . ' ' . $owner->lastname . ' ' . $owner->suffix) : ''),
                    $owner->contact_number ?? '',
                    $household->household_number ?? '',
                    $household->household_type ?? '',
                    $household->purok ?? '',
                    $household->survey_date ?? '',
                    $animal->type ?? '',
                    $animal->breed ?? '',
                    $animal->age ?? '',
                    $animal->gender ?? '',
                    $animal->quantity ?? '',
                    $animal->name ?? '',
                    $animal->vaccination_status ?? '',
                    $animal->vaccination_date ?? '',
                    $animal->birthdate ?? '',
                    $animal->other_type ?? '',
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="animal_records.csv"',
        ]);
    }

    public function downloadPetAnimalsCsv(Request $request, $barangay)
    {
        $barangay = urldecode($barangay);
        $type = $request->input('type', 'all');
        $sort = $request->input('sort', 'newest');
        $search = $request->input('search', '');

        $query = \App\Models\AnimalInfo::whereHas('survey.barangayInfo', function($q) use ($barangay) {
            $q->where('barangay_name', $barangay);
        })->whereIn('type', ['Dog', 'Cat']);

        if ($type !== 'all') {
            $query->where('type', $type);
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('breed', 'like', "%$search%")
                  ->orWhere('type', 'like', "%$search%")
                  ->orWhere('age', 'like', "%$search%")
                  ->orWhere('quantity', 'like', "%$search%")
                  ->orWhere('vaccination_status', 'like', "%$search%")
                  ->orWhereHas('survey.ownerInfo', function($oq) use ($search) {
                      $oq->where('firstname', 'like', "%$search%")
                         ->orWhere('lastname', 'like', "%$search%")
                         ->orWhere('middlename', 'like', "%$search%")
                         ->orWhere('suffix', 'like', "%$search%")
                         ->orWhere('contact_number', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.barangayInfo', function($bq) use ($search) {
                      $bq->where('barangay_name', 'like', "%$search%")
                         ->orWhere('zipcode', 'like', "%$search%")
                         ->orWhere('city', 'like', "%$search%")
                         ->orWhere('province', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.householdInfo', function($hq) use ($search) {
                      $hq->where('survey_date', 'like', "%$search%")
                         ->orWhere('purok', 'like', "%$search%")
                         ;
                  });
            });
        }
        switch ($sort) {
            case 'oldest': $query->orderBy('created_at', 'asc'); break;
            case 'newest': default: $query->orderBy('created_at', 'desc');
        }
        
        $animals = $query->with(['survey.ownerInfo', 'survey.householdInfo'])->get();

        $filename = 'pet_animals_' . $barangay . '.csv';

        $callback = function() use ($animals) {
            $file = fopen('php://output', 'w');
            // CSV header without 'Other Type'
            fputcsv($file, [
                'Barangay', 'Zipcode', 'City', 'Province',
                'Owner Name', 'Owner Contact',
                'Household Number', 'Household Type', 'Purok', 'Survey Date',
                'Animal Type', 'Breed', 'Age', 'Gender', 'Quantity', 'Name', 
                'Vaccination Status', 'Vaccination Date', 'Birthdate'
            ]);
            foreach ($animals as $animal) {
                $barangay = $animal->survey && $animal->survey->barangayInfo ? $animal->survey->barangayInfo : null;
                $owner = $animal->survey && $animal->survey->ownerInfo ? $animal->survey->ownerInfo : null;
                $household = $animal->survey && $animal->survey->householdInfo ? $animal->survey->householdInfo : null;
                fputcsv($file, [
                    $barangay->barangay_name ?? '',
                    $barangay->zipcode ?? '',
                    $barangay->city ?? '',
                    $barangay->province ?? '',
                    ($owner ? ($owner->firstname . ' ' . $owner->middlename . ' ' . $owner->lastname . ' ' . $owner->suffix) : ''),
                    $owner->contact_number ?? '',
                    $household->household_number ?? '',
                    $household->household_type ?? '',
                    $household->purok ?? '',
                    $household->survey_date ?? '',
                    $animal->type ?? '',
                    $animal->breed ?? '',
                    $animal->age ?? '',
                    $animal->gender ?? '',
                    $animal->quantity ?? '',
                    $animal->name ?? '',
                    $animal->vaccination_status ?? '',
                    $animal->vaccination_date ?? '',
                    $animal->birthdate ?? '',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function downloadLivestockCsv(Request $request, $barangay)
    {
        $barangay = urldecode($barangay);
        $type = $request->input('type', 'all');
        $sort = $request->input('sort', 'newest');
        $search = $request->input('search', '');

        $livestockTypes = ['Buffalo', 'Cattle', 'Goat', 'Horse', 'Sheep', 'Swine'];
        $query = \App\Models\AnimalInfo::whereHas('survey.barangayInfo', function($q) use ($barangay) {
            $q->where('barangay_name', $barangay);
        })->whereIn('type', $livestockTypes);

        if ($type !== 'all') {
            $query->where('type', $type);
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('breed', 'like', "%$search%")
                  ->orWhere('type', 'like', "%$search%")
                  ->orWhere('age', 'like', "%$search%")
                  ->orWhere('quantity', 'like', "%$search%")
                  ->orWhere('vaccination_status', 'like', "%$search%")
                  ->orWhereHas('survey.ownerInfo', function($oq) use ($search) {
                      $oq->whereRaw("CONCAT_WS(' ', firstname, middlename, lastname, suffix) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', firstname, lastname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', lastname, firstname) LIKE ?", ["%$search%"])
                         ->orWhere('firstname', 'like', "%$search%")
                         ->orWhere('lastname', 'like', "%$search%")
                         ->orWhere('middlename', 'like', "%$search%")
                         ->orWhere('suffix', 'like', "%$search%")
                         ->orWhere('contact_number', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.barangayInfo', function($bq) use ($search) {
                      $bq->where('barangay_name', 'like', "%$search%")
                         ->orWhere('zipcode', 'like', "%$search%")
                         ->orWhere('city', 'like', "%$search%")
                         ->orWhere('province', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.householdInfo', function($hq) use ($search) {
                      $hq->where('survey_date', 'like', "%$search%")
                         ->orWhere('purok', 'like', "%$search%")
                         ;
                  });
            });
        }
        switch ($sort) {
            case 'oldest': $query->orderBy('created_at', 'asc'); break;
            case 'newest': default: $query->orderBy('created_at', 'desc');
        }
        
        $animals = $query->with(['survey.ownerInfo', 'survey.householdInfo'])->get();

        $filename = 'livestock_' . $barangay . '.csv';

        $callback = function() use ($animals) {
            $file = fopen('php://output', 'w');
            // CSV header without 'Other Type'
            fputcsv($file, [
                'Barangay', 'Zipcode', 'City', 'Province',
                'Owner Name', 'Owner Contact',
                'Household Number', 'Household Type', 'Purok', 'Survey Date',
                'Animal Type', 'Breed', 'Age', 'Gender', 'Quantity', 'Name', 
                'Vaccination Status', 'Vaccination Date', 'Birthdate'
            ]);
            foreach ($animals as $animal) {
                $barangay = $animal->survey && $animal->survey->barangayInfo ? $animal->survey->barangayInfo : null;
                $owner = $animal->survey && $animal->survey->ownerInfo ? $animal->survey->ownerInfo : null;
                $household = $animal->survey && $animal->survey->householdInfo ? $animal->survey->householdInfo : null;
                fputcsv($file, [
                    $barangay->barangay_name ?? '',
                    $barangay->zipcode ?? '',
                    $barangay->city ?? '',
                    $barangay->province ?? '',
                    ($owner ? ($owner->firstname . ' ' . $owner->middlename . ' ' . $owner->lastname . ' ' . $owner->suffix) : ''),
                    $owner->contact_number ?? '',
                    $household->household_number ?? '',
                    $household->household_type ?? '',
                    $household->purok ?? '',
                    $household->survey_date ?? '',
                    $animal->type ?? '',
                    $animal->breed ?? '',
                    $animal->age ?? '',
                    $animal->gender ?? '',
                    $animal->quantity ?? '',
                    $animal->name ?? '',
                    $animal->vaccination_status ?? '',
                    $animal->vaccination_date ?? '',
                    $animal->birthdate ?? '',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function downloadPoultryCsv(Request $request, $barangay)
    {
        $barangay = urldecode($barangay);
        $type = $request->input('type', 'all');
        $sort = $request->input('sort', 'newest');
        $search = $request->input('search', '');

        $poultryTypes = ['Chicken', 'Duck', 'Goose', 'Turkey', 'Quail'];
        $query = \App\Models\AnimalInfo::whereHas('survey.barangayInfo', function($q) use ($barangay) {
            $q->where('barangay_name', $barangay);
        })->whereIn('type', $poultryTypes);

        if ($type !== 'all') {
            $query->where('type', $type);
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('breed', 'like', "%$search%")
                  ->orWhere('type', 'like', "%$search%")
                  ->orWhere('age', 'like', "%$search%")
                  ->orWhere('quantity', 'like', "%$search%")
                  ->orWhere('vaccination_status', 'like', "%$search%")
                  ->orWhereHas('survey.ownerInfo', function($oq) use ($search) {
                      $oq->whereRaw("CONCAT_WS(' ', firstname, middlename, lastname, suffix) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', firstname, lastname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', lastname, firstname) LIKE ?", ["%$search%"])
                         ->orWhere('firstname', 'like', "%$search%")
                         ->orWhere('lastname', 'like', "%$search%")
                         ->orWhere('middlename', 'like', "%$search%")
                         ->orWhere('suffix', 'like', "%$search%")
                         ->orWhere('contact_number', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.barangayInfo', function($bq) use ($search) {
                      $bq->where('barangay_name', 'like', "%$search%")
                         ->orWhere('zipcode', 'like', "%$search%")
                         ->orWhere('city', 'like', "%$search%")
                         ->orWhere('province', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.householdInfo', function($hq) use ($search) {
                      $hq->where('survey_date', 'like', "%$search%")
                         ->orWhere('purok', 'like', "%$search%")
                         ;
                  });
            });
        }
        switch ($sort) {
            case 'oldest': $query->orderBy('created_at', 'asc'); break;
            case 'newest': default: $query->orderBy('created_at', 'desc');
        }
        
        $animals = $query->with(['survey.ownerInfo', 'survey.householdInfo'])->get();

        $filename = 'poultry_' . $barangay . '.csv';

        $callback = function() use ($animals) {
            $file = fopen('php://output', 'w');
            // CSV header without 'Other Type'
            fputcsv($file, [
                'Barangay', 'Zipcode', 'City', 'Province',
                'Owner Name', 'Owner Contact',
                'Household Number', 'Household Type', 'Purok', 'Survey Date',
                'Animal Type', 'Breed', 'Age', 'Gender', 'Quantity', 'Name', 
                'Vaccination Status', 'Vaccination Date', 'Birthdate'
            ]);
            foreach ($animals as $animal) {
                $barangay = $animal->survey && $animal->survey->barangayInfo ? $animal->survey->barangayInfo : null;
                $owner = $animal->survey && $animal->survey->ownerInfo ? $animal->survey->ownerInfo : null;
                $household = $animal->survey && $animal->survey->householdInfo ? $animal->survey->householdInfo : null;
                fputcsv($file, [
                    $barangay->barangay_name ?? '',
                    $barangay->zipcode ?? '',
                    $barangay->city ?? '',
                    $barangay->province ?? '',
                    ($owner ? ($owner->firstname . ' ' . $owner->middlename . ' ' . $owner->lastname . ' ' . $owner->suffix) : ''),
                    $owner->contact_number ?? '',
                    $household->household_number ?? '',
                    $household->household_type ?? '',
                    $household->purok ?? '',
                    $household->survey_date ?? '',
                    $animal->type ?? '',
                    $animal->breed ?? '',
                    $animal->age ?? '',
                    $animal->gender ?? '',
                    $animal->quantity ?? '',
                    $animal->name ?? '',
                    $animal->vaccination_status ?? '',
                    $animal->vaccination_date ?? '',
                    $animal->birthdate ?? '',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function downloadOthersCsv(Request $request, $barangay)
    {
        $barangay = urldecode($barangay);
        $type = $request->input('type', 'all');
        $sort = $request->input('sort', 'newest');
        $search = $request->input('search', '');

        $excludedTypes = ['Dog', 'Cat', 'Buffalo', 'Cattle', 'Goat', 'Horse', 'Sheep', 'Swine', 'Chicken', 'Duck', 'Goose', 'Turkey', 'Quail'];
        $query = \App\Models\AnimalInfo::whereHas('survey.barangayInfo', function($q) use ($barangay) {
            $q->where('barangay_name', $barangay);
        })->whereNotIn('type', $excludedTypes);

        if ($type !== 'all') {
            $query->where('type', $type);
        }
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('breed', 'like', "%$search%")
                  ->orWhere('type', 'like', "%$search%")
                  ->orWhere('age', 'like', "%$search%")
                  ->orWhere('quantity', 'like', "%$search%")
                  ->orWhere('vaccination_status', 'like', "%$search%")
                  ->orWhereHas('survey.ownerInfo', function($oq) use ($search) {
                      $oq->whereRaw("CONCAT_WS(' ', firstname, middlename, lastname, suffix) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', firstname, lastname) LIKE ?", ["%$search%"])
                         ->orWhereRaw("CONCAT_WS(' ', lastname, firstname) LIKE ?", ["%$search%"])
                         ->orWhere('firstname', 'like', "%$search%")
                         ->orWhere('lastname', 'like', "%$search%")
                         ->orWhere('middlename', 'like', "%$search%")
                         ->orWhere('suffix', 'like', "%$search%")
                         ->orWhere('contact_number', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.barangayInfo', function($bq) use ($search) {
                      $bq->where('barangay_name', 'like', "%$search%")
                         ->orWhere('zipcode', 'like', "%$search%")
                         ->orWhere('city', 'like', "%$search%")
                         ->orWhere('province', 'like', "%$search%")
                         ;
                  })
                  ->orWhereHas('survey.householdInfo', function($hq) use ($search) {
                      $hq->where('survey_date', 'like', "%$search%")
                         ->orWhere('purok', 'like', "%$search%")
                         ;
                  });
            });
        }
        switch ($sort) {
            case 'oldest': $query->orderBy('created_at', 'asc'); break;
            case 'newest': default: $query->orderBy('created_at', 'desc');
        }
        
        $animals = $query->with(['survey.ownerInfo', 'survey.householdInfo'])->get();

        $filename = 'others_' . $barangay . '.csv';

        $callback = function() use ($animals) {
            $file = fopen('php://output', 'w');
            // CSV header without 'Other Type'
            fputcsv($file, [
                'Barangay', 'Zipcode', 'City', 'Province',
                'Owner Name', 'Owner Contact',
                'Household Number', 'Household Type', 'Purok', 'Survey Date',
                'Animal Type', 'Breed', 'Age', 'Gender', 'Quantity', 'Name', 
                'Vaccination Status', 'Vaccination Date', 'Birthdate'
            ]);
            foreach ($animals as $animal) {
                $barangay = $animal->survey && $animal->survey->barangayInfo ? $animal->survey->barangayInfo : null;
                $owner = $animal->survey && $animal->survey->ownerInfo ? $animal->survey->ownerInfo : null;
                $household = $animal->survey && $animal->survey->householdInfo ? $animal->survey->householdInfo : null;
                fputcsv($file, [
                    $barangay->barangay_name ?? '',
                    $barangay->zipcode ?? '',
                    $barangay->city ?? '',
                    $barangay->province ?? '',
                    ($owner ? ($owner->firstname . ' ' . $owner->middlename . ' ' . $owner->lastname . ' ' . $owner->suffix) : ''),
                    $owner->contact_number ?? '',
                    $household->household_number ?? '',
                    $household->household_type ?? '',
                    $household->purok ?? '',
                    $household->survey_date ?? '',
                    $animal->type ?? '',
                    $animal->breed ?? '',
                    $animal->age ?? '',
                    $animal->gender ?? '',
                    $animal->quantity ?? '',
                    $animal->name ?? '',
                    $animal->vaccination_status ?? '',
                    $animal->vaccination_date ?? '',
                    $animal->birthdate ?? '',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function edit(\App\Models\AnimalInfo $animal)
    {
        try {
            $animal->load(['survey.barangayInfo', 'survey.ownerInfo', 'survey.householdInfo']);
            
            return response()->json([
                'status' => 'success',
                'animal' => [
                    'id' => $animal->id,
                    'name' => $animal->name,
                    'type' => $animal->type,
                    'breed' => $animal->breed,
                    'age' => $animal->age,
                    'gender' => $animal->gender,
                    'quantity' => $animal->quantity,
                    'vaccination_status' => $animal->vaccination_status,
                    'vaccination_date' => $animal->vaccination_date,
                    'birthdate' => $animal->birthdate,
                    'other_type' => $animal->other_type,
                    'survey' => [
                        'id' => $animal->survey->id,
                        'barangayInfo' => $animal->survey->barangayInfo,
                        'ownerInfo' => $animal->survey->ownerInfo,
                        'householdInfo' => $animal->survey->householdInfo,
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error loading animal data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, \App\Models\AnimalInfo $animal)
    {
        try {
            $validated = $request->validate([
                'name' => 'nullable|string|max:255',
                'type' => 'required|string|max:255',
                'other_type' => 'nullable|string|max:255',
                'breed' => 'nullable|string|max:255',
                'age' => 'nullable|string',
                'gender' => 'nullable|string|max:50',
                'quantity' => 'required|integer|min:1',
                'vaccination_status' => 'nullable|string|max:50',
                'vaccination_date' => 'nullable|date',
                'birthdate' => 'nullable|date',
                'barangay_name' => 'required|string|max:255',
                'zipcode' => 'required|string|max:255',
                'city' => 'required|string|max:255',
                'province' => 'required|string|max:255',
                'firstname' => 'required|string|max:255',
                'middlename' => 'nullable|string|max:1',
                'lastname' => 'required|string|max:255',
                'suffix' => 'nullable|string|max:10',
                'contact_number' => 'nullable|string|max:11',
                'household_number' => 'nullable|string|max:50',
                'household_type' => 'required|string|max:255',
                'purok' => 'required|string|max:255',
                'survey_date' => 'required|date',
            ]);

            // Custom validation for contact number - if provided, must be exactly 11 digits
            if (!empty($validated['contact_number']) && !preg_match('/^[0-9]{11}$/', $validated['contact_number'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Contact number must be exactly 11 digits.'
                ], 422);
            }

            // Custom validation for other_type when type is 'other'
            if ($validated['type'] === 'other' && empty($validated['other_type'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Please specify the animal type when selecting "Other".'
                ], 422);
            }

            // Custom validation for vaccination_status when type is Dog or Cat
            if (in_array($validated['type'], ['Dog', 'Cat']) && empty($validated['vaccination_status'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Please specify the vaccination status for Dog or Cat.'
                ], 422);
            }

            \Illuminate\Support\Facades\DB::beginTransaction();

            // Update animal info
            $animalType = $validated['type'];
            if ($animalType === 'other' && !empty($validated['other_type'])) {
                $animalType = $validated['other_type'];
            }

            $animal->update([
                'name' => $validated['name'] ?? null,
                'type' => $animalType,
                'breed' => $validated['breed'] ?? null,
                'age' => $validated['age'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'quantity' => $validated['quantity'],
                'vaccination_status' => $validated['vaccination_status'] ?? null,
                'vaccination_date' => $validated['vaccination_date'] ?? null,
                'birthdate' => $validated['birthdate'] ?? null,
                'other_type' => $validated['other_type'] ?? null,
            ]);

            // Update related survey data
            $survey = $animal->survey;
            
            // Update barangay info
            $survey->barangayInfo()->update([
                'barangay_name' => $validated['barangay_name'],
                'zipcode' => $validated['zipcode'],
                'city' => $validated['city'],
                'province' => $validated['province'],
            ]);

            // Update owner info
            $survey->ownerInfo()->update([
                'firstname' => $validated['firstname'],
                'middlename' => $validated['middlename'] ?? null,
                'lastname' => $validated['lastname'],
                'suffix' => $validated['suffix'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
            ]);

            // Update household info
            $survey->householdInfo()->update([
                'household_number' => $validated['household_number'] ?? null,
                'household_type' => $validated['household_type'],
                'purok' => $validated['purok'],
                'survey_date' => $validated['survey_date'],
            ]);

            \Illuminate\Support\Facades\DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Animal information updated successfully'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Error updating animal: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(\App\Models\AnimalInfo $animal)
    {
        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            // Delete only the specific animal
            $animal->delete();

            // Note: We do NOT delete the survey, barangay, owner, or household info
            // even if this was the last animal, because other animals might exist
            // in different categories (pet, livestock, poultry, others)

            \Illuminate\Support\Facades\DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Animal deleted successfully'
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Error deleting animal: ' . $e->getMessage()
            ], 500);
        }
    }

    public function editSurvey(\App\Models\NewSurvey $survey)
    {
        try {
            $survey->load(['barangayInfo', 'ownerInfo', 'householdInfo', 'animalInfo']);
            
            return response()->json([
                'status' => 'success',
                'survey' => [
                    'id' => $survey->id,
                    'barangayInfo' => $survey->barangayInfo,
                    'ownerInfo' => $survey->ownerInfo,
                    'householdInfo' => $survey->householdInfo,
                    'animalInfo' => $survey->animalInfo->map(function($animal) {
                        return [
                            'id' => $animal->id,
                            'name' => $animal->name,
                            'type' => $animal->type,
                            'breed' => $animal->breed,
                            'age' => $animal->age,
                            'gender' => $animal->gender,
                            'quantity' => $animal->quantity,
                            'vaccination_status' => $animal->vaccination_status,
                            'vaccination_date' => $animal->vaccination_date,
                            'birthdate' => $animal->birthdate,
                            'other_type' => $animal->other_type,
                        ];
                    })
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error loading survey data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateSurvey(Request $request, \App\Models\NewSurvey $survey)
    {
        try {
            $validated = $request->validate([
                'barangay_name' => 'required|string|max:255',
                'zipcode' => 'required|string|max:255',
                'city' => 'required|string|max:255',
                'province' => 'required|string|max:255',
                'firstname' => 'required|string|max:255',
                'middlename' => 'nullable|string|max:1',
                'lastname' => 'required|string|max:255',
                'suffix' => 'nullable|string|max:10',
                'contact_number' => 'nullable|string|max:11',
                'household_number' => 'nullable|string|max:50',
                'household_type' => 'required|string|max:255',
                'purok' => 'required|string|max:255',
                'survey_date' => 'required|date',
                'animals' => 'required|array',
                'animals.*.id' => 'nullable|exists:animal_info,id',
                'animals.*.name' => 'nullable|string|max:255',
                'animals.*.type' => 'required|string|max:255',
                'animals.*.other_type' => 'nullable|string|max:255',
                'animals.*.breed' => 'nullable|string|max:255',
                'animals.*.age' => 'nullable|string',
                'animals.*.gender' => 'nullable|string|max:50',
                'animals.*.quantity' => 'required|integer|min:1',
                'animals.*.vaccination_status' => 'nullable|string|max:50',
                'animals.*.vaccination_date' => 'nullable|date',
                'animals.*.birthdate' => 'nullable|date',
            ]);

            // Custom validation for contact number - if provided, must be exactly 11 digits
            if (!empty($validated['contact_number']) && !preg_match('/^[0-9]{11}$/', $validated['contact_number'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Contact number must be exactly 11 digits.'
                ], 422);
            }

            // Custom validation for other_type when type is 'other'
            foreach ($request->input('animals', []) as $index => $animal) {
                if ($animal['type'] === 'other' && empty($animal['other_type'])) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Please specify the animal type when selecting "Other".',
                        'errors' => ["animals.{$index}.other_type" => ['Please specify the animal type when selecting "Other".']]
                    ], 422);
                }
                
                // Custom validation for vaccination_status when type is Dog or Cat
                if (in_array($animal['type'], ['Dog', 'Cat']) && empty($animal['vaccination_status'])) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Please specify the vaccination status for Dog or Cat.',
                        'errors' => ["animals.{$index}.vaccination_status" => ['Please specify the vaccination status for Dog or Cat.']]
                    ], 422);
                }
            }

            \Illuminate\Support\Facades\DB::beginTransaction();

            // Update Barangay Info
            $survey->barangayInfo()->update([
                'barangay_name' => $validated['barangay_name'],
                'zipcode' => $validated['zipcode'],
                'city' => $validated['city'],
                'province' => $validated['province'],
            ]);

            // Update Owner Info
            $survey->ownerInfo()->update([
                'firstname' => $validated['firstname'],
                'middlename' => $validated['middlename'] ?? null,
                'lastname' => $validated['lastname'],
                'suffix' => $validated['suffix'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
            ]);

            // Update Household Info
            $survey->householdInfo()->update([
                'household_number' => $validated['household_number'] ?? null,
                'household_type' => $validated['household_type'],
                'purok' => $validated['purok'],
                'survey_date' => $validated['survey_date'],
            ]);

            // Update Animals
            $existingAnimalIds = $survey->animalInfo->pluck('id')->toArray();
            $updatedAnimalIds = [];

            foreach ($validated['animals'] as $index => $animalData) {
                $animalType = $animalData['type'];
                if ($animalType === 'other' && !empty($animalData['other_type'])) {
                    $animalType = $animalData['other_type'];
                }

                if (isset($animalData['id'])) {
                    // Update existing animal
                    $animal = \App\Models\AnimalInfo::find($animalData['id']);
                    if ($animal) {
                        $animal->update([
                            'name' => $animalData['name'] ?? null,
                            'type' => $animalType,
                            'breed' => $animalData['breed'] ?? null,
                            'age' => $animalData['age'] ?? null,
                            'gender' => $animalData['gender'] ?? null,
                            'quantity' => $animalData['quantity'],
                            'vaccination_status' => $animalData['vaccination_status'] ?? null,
                            'vaccination_date' => $animalData['vaccination_date'] ?? null,
                            'birthdate' => $animalData['birthdate'] ?? null,
                            'other_type' => $animalData['other_type'] ?? null,
                        ]);
                        $updatedAnimalIds[] = $animalData['id'];
                    }
                } else {
                    // Create new animal
                    $animal = \App\Models\AnimalInfo::create([
                        'new_survey_id' => $survey->id,
                        'name' => $animalData['name'] ?? null,
                        'type' => $animalType,
                        'breed' => $animalData['breed'] ?? null,
                        'age' => $animalData['age'] ?? null,
                        'gender' => $animalData['gender'] ?? null,
                        'quantity' => $animalData['quantity'],
                        'vaccination_status' => $animalData['vaccination_status'] ?? null,
                        'vaccination_date' => $animalData['vaccination_date'] ?? null,
                        'birthdate' => $animalData['birthdate'] ?? null,
                        'other_type' => $animalData['other_type'] ?? null,
                    ]);
                    $updatedAnimalIds[] = $animal->id;
                }
            }

            // Delete animals that were not updated
            $animalsToDelete = array_diff($existingAnimalIds, $updatedAnimalIds);
            if (!empty($animalsToDelete)) {
                \App\Models\AnimalInfo::whereIn('id', $animalsToDelete)->delete();
            }

            \Illuminate\Support\Facades\DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Survey updated successfully'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Error updating survey: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroySurvey(\App\Models\NewSurvey $survey)
    {
        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $deletedBy = auth()->id();

            // Delete all related data with deleted_by field
            if ($survey->barangayInfo) {
                $survey->barangayInfo->update(['deleted_by' => $deletedBy]);
                $survey->barangayInfo->delete();
            }
            if ($survey->ownerInfo) {
                $survey->ownerInfo->update(['deleted_by' => $deletedBy]);
                $survey->ownerInfo->delete();
            }
            if ($survey->householdInfo) {
                $survey->householdInfo->update(['deleted_by' => $deletedBy]);
                $survey->householdInfo->delete();
            }
            if ($survey->animalInfo) {
                foreach ($survey->animalInfo as $animal) {
                    $animal->update(['deleted_by' => $deletedBy]);
                    $animal->delete();
                }
            }
            
            // Set deleted_by for the main survey
            $survey->update(['deleted_by' => $deletedBy]);
            $survey->delete();

            \Illuminate\Support\Facades\DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Survey deleted successfully'
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Error deleting survey: ' . $e->getMessage()
            ], 500);
        }
    }
} 