<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AnimalInfo;

class ReportsController extends Controller
{
    public function index()
    {
        // Get all unvaccinated pet animals (Dog/Cat) due to age (<= 3 months OR <= 12 weeks)
        // Use proper grouping so we don't include all "%week%" ages accidentally
        $unvaccinatedCount = AnimalInfo::whereIn('type', ['Dog', 'Cat'])
            ->where(function($query) {
                // (age LIKE '%week%' AND age IN 1..12 weeks) OR (age LIKE '%month%' AND age IN 1..3 months)
                $query->where(function($w) {
                    $w->where('age', 'LIKE', '%week%')
                      ->where(function($q) {
                          $q->where('age', 'LIKE', '1 week%')
                            ->orWhere('age', 'LIKE', '2 week%')
                            ->orWhere('age', 'LIKE', '3 week%')
                            ->orWhere('age', 'LIKE', '4 week%')
                            ->orWhere('age', 'LIKE', '5 week%')
                            ->orWhere('age', 'LIKE', '6 week%')
                            ->orWhere('age', 'LIKE', '7 week%')
                            ->orWhere('age', 'LIKE', '8 week%')
                            ->orWhere('age', 'LIKE', '9 week%')
                            ->orWhere('age', 'LIKE', '10 week%')
                            ->orWhere('age', 'LIKE', '11 week%')
                            ->orWhere('age', 'LIKE', '12 week%');
                      });
                })->orWhere(function($m) {
                    $m->where('age', 'LIKE', '%month%')
                      ->where(function($q) {
                          $q->where('age', 'LIKE', '1 month%')
                            ->orWhere('age', 'LIKE', '2 month%')
                            ->orWhere('age', 'LIKE', '3 month%');
                      });
                });
            })
            ->count();

        // Real counts for animal categories (case-insensitive, trimmed)
        $petTypes = ['dog', 'cat'];
        $livestockTypes = ['buffalo', 'cattle', 'goat', 'horse', 'sheep', 'swine'];
        $poultryTypes = ['chicken', 'duck', 'goose', 'turkey', 'quail'];

        $petCount = AnimalInfo::where(function($query) use ($petTypes) {
            foreach ($petTypes as $type) {
                $query->orWhereRaw("LOWER(TRIM(type)) = ?", [$type]);
            }
        })->sum('quantity');

        $livestockCount = AnimalInfo::where(function($query) use ($livestockTypes) {
            foreach ($livestockTypes as $type) {
                $query->orWhereRaw("LOWER(TRIM(type)) = ?", [$type]);
            }
        })->sum('quantity');

        $poultryCount = AnimalInfo::where(function($query) use ($poultryTypes) {
            foreach ($poultryTypes as $type) {
                $query->orWhereRaw("LOWER(TRIM(type)) = ?", [$type]);
            }
        })->sum('quantity');

        $otherCount = AnimalInfo::whereRaw('1=1')
            ->whereRaw(
                'LOWER(TRIM(type)) NOT IN (' . implode(',', array_fill(0, count(array_merge($petTypes, $livestockTypes, $poultryTypes)), '?')) . ')',
                array_merge($petTypes, $livestockTypes, $poultryTypes)
            )
            ->sum('quantity');

        // Total registered animals (sum of all quantities)
        $registeredCount = AnimalInfo::sum('quantity');
        $totalServices = \App\Models\Service::count();

        return view('admin_dashboard.reports', compact('unvaccinatedCount', 'petCount', 'livestockCount', 'poultryCount', 'otherCount', 'registeredCount', 'totalServices'));
    }

    public function generate()
    {
        // This will be used later for report generation
        return response()->json(['message' => 'Report generation initiated']);
    }

    public function download($id)
    {
        // This will be used later for report downloads
        return response()->json(['message' => 'Report download initiated']);
    }

    public function view($id)
    {
        // This will be used later for viewing specific reports
        return response()->json(['message' => 'Report view loaded']);
    }

    public function unvaccinated(Request $request)
    {
        $perPage = 6;
        $animals = AnimalInfo::whereIn('type', ['Dog', 'Cat'])
            ->where(function($query) {
                $query->where(function($w) {
                    $w->where('age', 'LIKE', '%week%')
                      ->where(function($q) {
                          $q->where('age', 'LIKE', '1 week%')
                            ->orWhere('age', 'LIKE', '2 week%')
                            ->orWhere('age', 'LIKE', '3 week%')
                            ->orWhere('age', 'LIKE', '4 week%')
                            ->orWhere('age', 'LIKE', '5 week%')
                            ->orWhere('age', 'LIKE', '6 week%')
                            ->orWhere('age', 'LIKE', '7 week%')
                            ->orWhere('age', 'LIKE', '8 week%')
                            ->orWhere('age', 'LIKE', '9 week%')
                            ->orWhere('age', 'LIKE', '10 week%')
                            ->orWhere('age', 'LIKE', '11 week%')
                            ->orWhere('age', 'LIKE', '12 week%');
                      });
                })->orWhere(function($m) {
                    $m->where('age', 'LIKE', '%month%')
                      ->where(function($q) {
                          $q->where('age', 'LIKE', '1 month%')
                            ->orWhere('age', 'LIKE', '2 month%')
                            ->orWhere('age', 'LIKE', '3 month%');
                      });
                });
            })
            ->paginate($perPage);

        $result = $animals->getCollection()->map(function($animal) {
                $reason = 'Too young for vaccination';
            return [
                'type' => $animal->type,
                'age' => $animal->age,
                'barangay' => optional($animal->survey->barangayInfo)->barangay_name ?? 'N/A',
                'reason' => $reason,
            ];
        });

        $paginated = $animals->toArray();
        $paginated['data'] = $result->values();
        return response()->json($paginated);
    }

    public function registeredAnimals(Request $request)
    {
        $perPage = 6;
        $animals = \App\Models\AnimalInfo::select(['type', 'name', 'age', 'gender', 'breed', 'quantity'])
            ->orderBy('id', 'desc')
            ->paginate($perPage);
        return response()->json($animals);
    }

    public function categoryAnimals(Request $request)
    {
        $perPage = 6;
        $category = $request->query('category', 'pet');
        $petTypes = ['dog', 'cat'];
        $livestockTypes = ['buffalo', 'cattle', 'goat', 'horse', 'sheep', 'swine'];
        $poultryTypes = ['chicken', 'duck', 'goose', 'turkey', 'quail'];
        $query = \App\Models\AnimalInfo::query();
        if ($category === 'pet') {
            $query->where(function($q) use ($petTypes) {
                foreach ($petTypes as $type) {
                    $q->orWhereRaw("LOWER(TRIM(type)) = ?", [$type]);
                }
            });
        } elseif ($category === 'livestock') {
            $query->where(function($q) use ($livestockTypes) {
                foreach ($livestockTypes as $type) {
                    $q->orWhereRaw("LOWER(TRIM(type)) = ?", [$type]);
                }
            });
        } elseif ($category === 'poultry') {
            $query->where(function($q) use ($poultryTypes) {
                foreach ($poultryTypes as $type) {
                    $q->orWhereRaw("LOWER(TRIM(type)) = ?", [$type]);
                }
            });
        } elseif ($category === 'others') {
            $allTypes = array_merge($petTypes, $livestockTypes, $poultryTypes);
            $query->whereRaw(
                'LOWER(TRIM(type)) NOT IN (' . implode(',', array_fill(0, count($allTypes), '?')) . ')',
                $allTypes
            );
        }
        $animals = $query->select(['type', 'name', 'age', 'gender', 'breed', 'quantity'])
            ->orderBy('id', 'desc')
            ->paginate($perPage);
        return response()->json($animals);
    }

    public function barangayServicesReport(Request $request)
    {
        $perPage = 6;
        $services = \App\Models\Service::with(['supplies'])
            ->orderBy('id', 'desc')
            ->paginate($perPage);
        $result = $services->getCollection()->map(function($service) {
            // Get all supplies used in this service
            $suppliesUsed = $service->supplies->map(function($supply) {
                return $supply->name . ' (' . $supply->pivot->quantity_used . ')';
            })->implode(', ');
            
            return [
                'service_name' => $service->service_name,
                'date_provided' => $service->date_provided ? $service->date_provided->format('Y-m-d') : '',
                'barangay' => $service->barangay,
                'provider' => $service->service_provider,
                'status' => $service->status,
                'supply' => $suppliesUsed ?: 'No supplies used',
                'supply_quantity' => $service->supplies->sum('pivot.quantity_used'),
                'animal_type' => $service->animal_type,
                'total_animals' => $service->total_animals,
                'description' => $service->description,
            ];
        });
        $paginated = $services->toArray();
        $paginated['data'] = $result->values();
        return response()->json($paginated);
    }

    // CSV download for Unvaccinated Animals Report
    public function downloadUnvaccinatedCsv(Request $request)
    {
        $animals = \App\Models\AnimalInfo::whereIn('type', ['Dog', 'Cat'])
            ->where(function($query) {
                $query->where(function($w) {
                    $w->where('age', 'LIKE', '%week%')
                      ->where(function($q) {
                          $q->where('age', 'LIKE', '1 week%')
                            ->orWhere('age', 'LIKE', '2 week%')
                            ->orWhere('age', 'LIKE', '3 week%')
                            ->orWhere('age', 'LIKE', '4 week%')
                            ->orWhere('age', 'LIKE', '5 week%')
                            ->orWhere('age', 'LIKE', '6 week%')
                            ->orWhere('age', 'LIKE', '7 week%')
                            ->orWhere('age', 'LIKE', '8 week%')
                            ->orWhere('age', 'LIKE', '9 week%')
                            ->orWhere('age', 'LIKE', '10 week%')
                            ->orWhere('age', 'LIKE', '11 week%')
                            ->orWhere('age', 'LIKE', '12 week%');
                      });
                })->orWhere(function($m) {
                    $m->where('age', 'LIKE', '%month%')
                      ->where(function($q) {
                          $q->where('age', 'LIKE', '1 month%')
                            ->orWhere('age', 'LIKE', '2 month%')
                            ->orWhere('age', 'LIKE', '3 month%');
                      });
                });
            })->get();
        $callback = function() use ($animals) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Type', 'Age', 'Barangay', 'Reason']);
            foreach ($animals as $animal) {
                $reason = 'Too young for vaccination';
                $barangay = optional($animal->survey->barangayInfo)->barangay_name ?? 'N/A';
                fputcsv($file, [
                    $animal->type,
                    $animal->age,
                    $barangay,
                    $reason
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="unvaccinated_animals.csv"',
        ]);
    }

    // CSV download for Animal Registration Report
    public function downloadRegistrationCsv(Request $request)
    {
        $animals = \App\Models\AnimalInfo::select(['type', 'name', 'age', 'gender', 'breed', 'quantity'])->get();
        $callback = function() use ($animals) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Type', 'Name', 'Age', 'Gender', 'Breed', 'Quantity']);
            foreach ($animals as $animal) {
                fputcsv($file, [
                    $animal->type,
                    $animal->name,
                    $animal->age,
                    $animal->gender,
                    $animal->breed,
                    $animal->quantity
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="animal_registration.csv"',
        ]);
    }

    // CSV download for Animal Category Report
    public function downloadCategoryCsv(Request $request)
    {
        $petTypes = ['dog', 'cat'];
        $livestockTypes = ['buffalo', 'cattle', 'goat', 'horse', 'sheep', 'swine'];
        $poultryTypes = ['chicken', 'duck', 'goose', 'turkey', 'quail'];
        
        // Get all animals with their categories
        $allAnimals = \App\Models\AnimalInfo::select(['type', 'name', 'age', 'gender', 'breed', 'quantity'])->get();
        
        $callback = function() use ($allAnimals, $petTypes, $livestockTypes, $poultryTypes) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Type', 'Name', 'Age', 'Gender', 'Breed', 'Quantity', 'Category']);
            
            foreach ($allAnimals as $animal) {
                $category = 'Others'; // Default category
                
                // Determine category based on animal type
                $animalType = strtolower(trim($animal->type));
                if (in_array($animalType, $petTypes)) {
                    $category = 'Pet Animals';
                } elseif (in_array($animalType, $livestockTypes)) {
                    $category = 'Livestock';
                } elseif (in_array($animalType, $poultryTypes)) {
                    $category = 'Poultry';
                }
                
                fputcsv($file, [
                    $animal->type,
                    $animal->name,
                    $animal->age,
                    $animal->gender,
                    $animal->breed,
                    $animal->quantity,
                    $category
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="animal_category.csv"',
        ]);
    }

    // CSV download for Barangay Services Report
    public function downloadBarangayServicesCsv(Request $request)
    {
        $services = \App\Models\Service::with(['supplies'])->get();
        $callback = function() use ($services) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Service Name', 'Date', 'Barangay', 'Provider', 'Status', 'Supply', 'Quantity', 'Animal Type', 'Total Animals', 'Description']);
            foreach ($services as $service) {
                // Get all supplies used in this service
                $suppliesUsed = $service->supplies->map(function($supply) {
                    return $supply->name . ' (' . $supply->pivot->quantity_used . ')';
                })->implode(', ');
                
                fputcsv($file, [
                    $service->service_name,
                    $service->date_provided,
                    $service->barangay,
                    $service->service_provider,
                    $service->status,
                    $suppliesUsed ?: 'No supplies used',
                    $service->supplies->sum('pivot.quantity_used'),
                    $service->animal_type,
                    $service->total_animals,
                    $service->description
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="barangay_services.csv"',
        ]);
    }

    // PDF Generation Methods
    public function downloadUnvaccinatedPdf(Request $request)
    {
        $animals = \App\Models\AnimalInfo::whereIn('type', ['Dog', 'Cat'])
            ->where(function($query) {
                $query->where(function($w) {
                    $w->where('age', 'LIKE', '%week%')
                      ->where(function($q) {
                          $q->where('age', 'LIKE', '1 week%')
                            ->orWhere('age', 'LIKE', '2 week%')
                            ->orWhere('age', 'LIKE', '3 week%')
                            ->orWhere('age', 'LIKE', '4 week%')
                            ->orWhere('age', 'LIKE', '5 week%')
                            ->orWhere('age', 'LIKE', '6 week%')
                            ->orWhere('age', 'LIKE', '7 week%')
                            ->orWhere('age', 'LIKE', '8 week%')
                            ->orWhere('age', 'LIKE', '9 week%')
                            ->orWhere('age', 'LIKE', '10 week%')
                            ->orWhere('age', 'LIKE', '11 week%')
                            ->orWhere('age', 'LIKE', '12 week%');
                      });
                })->orWhere(function($m) {
                    $m->where('age', 'LIKE', '%month%')
                      ->where(function($q) {
                          $q->where('age', 'LIKE', '1 month%')
                            ->orWhere('age', 'LIKE', '2 month%')
                            ->orWhere('age', 'LIKE', '3 month%');
                      });
                });
            })->get();

        return $this->generatePdfReport('Unvaccinated Animals Report', $animals, [
            'Type', 'Age', 'Barangay', 'Reason'
        ], function($animal) {
            return [
                $animal->type,
                $animal->age,
                optional($animal->survey->barangayInfo)->barangay_name ?? 'N/A',
                'Too young for vaccination'
            ];
        });
    }

    public function downloadRegistrationPdf(Request $request)
    {
        $animals = \App\Models\AnimalInfo::select(['type', 'name', 'age', 'gender', 'breed', 'quantity'])->get();
        
        return $this->generatePdfReport('Animal Registration Report', $animals, [
            'Type', 'Name', 'Age', 'Gender', 'Breed', 'Quantity'
        ], function($animal) {
            return [
                $animal->type,
                $animal->name,
                $animal->age,
                $animal->gender,
                $animal->breed,
                $animal->quantity
            ];
        });
    }

    public function downloadCategoryPdf(Request $request)
    {
        $petTypes = ['dog', 'cat'];
        $livestockTypes = ['buffalo', 'cattle', 'goat', 'horse', 'sheep', 'swine'];
        $poultryTypes = ['chicken', 'duck', 'goose', 'turkey', 'quail'];
        
        // Get animals for each category
        $categories = [
            'Pet Animals' => $petTypes,
            'Livestock' => $livestockTypes,
            'Poultry' => $poultryTypes
        ];
        
        $categoryData = [];
        
        foreach ($categories as $categoryName => $types) {
            $animals = \App\Models\AnimalInfo::where(function($q) use ($types) {
                foreach ($types as $type) {
                    $q->orWhereRaw("LOWER(TRIM(type)) = ?", [$type]);
                }
            })->select(['type', 'name', 'age', 'gender', 'breed', 'quantity'])->get();
            
            if ($animals->count() > 0) {
                $categoryData[$categoryName] = $animals;
            }
        }
        
        // Get "Others" category
        $allTypes = array_merge($petTypes, $livestockTypes, $poultryTypes);
        $otherAnimals = \App\Models\AnimalInfo::whereRaw(
            'LOWER(TRIM(type)) NOT IN (' . implode(',', array_fill(0, count($allTypes), '?')) . ')',
            $allTypes
        )->select(['type', 'name', 'age', 'gender', 'breed', 'quantity'])->get();
        
        if ($otherAnimals->count() > 0) {
            $categoryData['Others'] = $otherAnimals;
        }
        
        return $this->generateCategoryPdfReport('Animal Category Report', $categoryData);
    }

    public function downloadBarangayServicesPdf(Request $request)
    {
        $services = \App\Models\Service::with(['supplies'])->get();
        
        return $this->generatePdfReport('Barangay Services Report', $services, [
            'Service Name', 'Date', 'Barangay', 'Provider', 'Status', 'Supply', 'Quantity', 'Animal Type', 'Total Animals', 'Description'
        ], function($service) {
            $suppliesUsed = $service->supplies->map(function($supply) {
                return $supply->name . ' (' . $supply->pivot->quantity_used . ')';
            })->implode(', ');
            
            return [
                $service->service_name,
                $service->date_provided ? $service->date_provided->format('Y-m-d') : '',
                $service->barangay,
                $service->service_provider,
                $service->status,
                $suppliesUsed ?: 'No supplies used',
                $service->supplies->sum('pivot.quantity_used'),
                $service->animal_type,
                $service->total_animals,
                $service->description
            ];
        });
    }

    private function generatePdfReport($title, $data, $headers, $dataMapper)
    {
        $html = view('reports.pdf_template', [
            'title' => $title,
            'headers' => $headers,
            'data' => $data,
            'dataMapper' => $dataMapper,
            'date' => now()->format('F d, Y')
        ])->render();

        // Return HTML that can be printed as PDF by the browser
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'inline; filename="' . strtolower(str_replace(' ', '_', $title)) . '.html"');
    }

    private function generateCategoryPdfReport($title, $categoryData)
    {
        $html = view('reports.category_pdf_template', [
            'title' => $title,
            'categoryData' => $categoryData,
            'date' => now()->format('F d, Y')
        ])->render();

        // Return HTML that can be printed as PDF by the browser
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'inline; filename="' . strtolower(str_replace(' ', '_', $title)) . '.html"');
    }
} 