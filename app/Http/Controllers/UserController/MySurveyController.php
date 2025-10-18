<?php

namespace App\Http\Controllers\UserController;

use App\Http\Controllers\Controller;
use App\Models\NewSurvey;
use App\Models\AnimalInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class MySurveyController extends Controller
{
    public function index(Request $request)
    {
        // Get the authenticated user
        $user = auth()->user();
        $assignedBarangay = $user->assigned_barangay;
        
        $query = NewSurvey::with(['barangayInfo', 'ownerInfo', 'householdInfo', 'animalInfo'])
            ->where('user_id', $user->id) // Only show surveys created by this user
            ->whereHas('barangayInfo', function($q) use ($assignedBarangay) {
                $q->where('barangay_name', $assignedBarangay);
            });
        
        // Handle search
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->whereHas('barangayInfo', function($subQ) use ($searchTerm) {
                    $subQ->where('barangay_name', 'like', "%{$searchTerm}%")
                          ->orWhere('zipcode', 'like', "%{$searchTerm}%")
                          ->orWhere('city', 'like', "%{$searchTerm}%")
                          ->orWhere('province', 'like', "%{$searchTerm}%");
                })
                ->orWhereHas('ownerInfo', function($subQ) use ($searchTerm) {
                    $subQ->whereRaw("CONCAT_WS(' ', firstname, middlename, lastname, COALESCE(suffix, '')) LIKE ?", ["%{$searchTerm}%"])
                          ->orWhereRaw("CONCAT_WS(' ', firstname, middlename, lastname) LIKE ?", ["%{$searchTerm}%"])
                          ->orWhereRaw("CONCAT_WS(' ', firstname, lastname) LIKE ?", ["%{$searchTerm}%"])
                          ->orWhere('firstname', 'like', "%{$searchTerm}%")
                          ->orWhere('lastname', 'like', "%{$searchTerm}%")
                          ->orWhere('middlename', 'like', "%{$searchTerm}%")
                          ->orWhere('suffix', 'like', "%{$searchTerm}%")
                          ->orWhere('contact_number', 'like', "%{$searchTerm}%");
                })
                ->orWhereHas('householdInfo', function($subQ) use ($searchTerm) {
                    $subQ->where('household_number', 'like', "%{$searchTerm}%")
                          ->orWhere('household_type', 'like', "%{$searchTerm}%");
                })
                ->orWhereHas('animalInfo', function($subQ) use ($searchTerm) {
                    $subQ->where('type', 'like', "%{$searchTerm}%")
                          ->orWhere('breed', 'like', "%{$searchTerm}%")
                          ->orWhere('name', 'like', "%{$searchTerm}%");
                });
            });
        }

        // Handle sorting
        $sortBy = $request->get('sort', 'newest');
        switch ($sortBy) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'id':
                $query->orderBy('id', 'asc');
                break;
            default: // newest
                $query->orderBy('created_at', 'desc');
                break;
        }

        // Get paginated results
        $surveys = $query->paginate(5);
        
        return view('user_dashboard.mysurvey', compact('surveys'));
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $survey = NewSurvey::with(['animalInfo', 'barangayInfo', 'ownerInfo', 'householdInfo'])->findOrFail($id);
            $deletedBy = auth()->id();

            // Soft delete related records with deleted_by field
            if ($survey->animalInfo) { 
                foreach ($survey->animalInfo as $animal) {
                    $animal->update(['deleted_by' => $deletedBy]);
                    $animal->delete();
                }
            }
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
            
            // Set deleted_by for the main survey
            $survey->update(['deleted_by' => $deletedBy]);
            $survey->delete();

            DB::commit();

            return redirect()->route('user.mysurvey')
                ->with('success', 'Survey deleted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error archiving survey: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'An error occurred while moving the survey to Archive');
        }
    }

    public function archiveIndex(Request $request)
    {
        $user = auth()->user();
        $search = $request->get('search');
        $sort = $request->get('sort', 'newest');

        $query = NewSurvey::onlyTrashed()
            ->where('user_id', $user->id)
            ->whereNotNull('deleted_by')
            ->whereHas('deletedByUser', function($q) {
                $q->where('role', 'user');
            })
            ->with(['barangayInfo' => function($q){ $q->withTrashed(); },
                    'ownerInfo' => function($q){ $q->withTrashed(); },
                    'householdInfo' => function($q){ $q->withTrashed(); },
                    'animalInfo' => function($q){ $q->withTrashed(); }]);

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->whereHas('barangayInfo', function($b) use ($search) {
                    $b->withTrashed()->where('barangay_name', 'like', "%$search%")
                      ->orWhere('city', 'like', "%$search%")
                      ->orWhere('province', 'like', "%$search%")
                      ->orWhere('zipcode', 'like', "%$search%");
                })
                ->orWhereHas('ownerInfo', function($o) use ($search) {
                    $o->withTrashed()
                      // Robust owner name search (first last, last first, with/without middle/suffix)
                      ->whereRaw("CONCAT_WS(' ', firstname, middlename, lastname, COALESCE(suffix, '')) LIKE ?", ["%$search%"])
                      ->orWhereRaw("CONCAT_WS(' ', firstname, lastname, COALESCE(suffix, '')) LIKE ?", ["%$search%"]) 
                      ->orWhereRaw("CONCAT_WS(' ', lastname, firstname, middlename, COALESCE(suffix, '')) LIKE ?", ["%$search%"]) 
                      ->orWhereRaw("CONCAT_WS(' ', lastname, firstname, COALESCE(suffix, '')) LIKE ?", ["%$search%"]) 
                      ->orWhereRaw("CONCAT_WS(' ', firstname, lastname) LIKE ?", ["%$search%"]) 
                      ->orWhereRaw("CONCAT_WS(' ', lastname, firstname) LIKE ?", ["%$search%"]) 
                      ->orWhere('firstname', 'like', "%$search%")
                      ->orWhere('lastname', 'like', "%$search%")
                      ->orWhere('middlename', 'like', "%$search%")
                      ->orWhere('suffix', 'like', "%$search%")
                      ->orWhere('contact_number', 'like', "%$search%");
                })
                ->orWhereHas('animalInfo', function($a) use ($search) {
                    $a->withTrashed()->where('type', 'like', "%$search%")
                      ->orWhere('breed', 'like', "%$search%")
                      ->orWhere('name', 'like', "%$search%");
                });
            });
        }

        // Sorting: newest/oldest by deleted_at timestamp (archive time)
        if ($sort === 'oldest') {
            $query->orderBy('deleted_at', 'asc');
        } else {
            $query->orderBy('deleted_at', 'desc');
        }
        $surveys = $query->paginate(5);

        // Build safe array (avoid paginator->through for wider compatibility)
        $items = $surveys->getCollection()->map(function($s) {
            return [
                'id' => $s->id,
                'deleted_at' => $s->deleted_at,
                'barangay' => [
                    'barangay_name' => $s->barangayInfo->barangay_name ?? '',
                    'city' => $s->barangayInfo->city ?? '',
                    'province' => $s->barangayInfo->province ?? '',
                    'zipcode' => $s->barangayInfo->zipcode ?? '',
                ],
                'owner' => [
                    'name' => trim(($s->ownerInfo->firstname ?? '') . ' ' . ($s->ownerInfo->lastname ?? '')),
                    'contact' => $s->ownerInfo->contact_number ?? '',
                ],
                'animal_count' => ($s->animalInfo ? $s->animalInfo->count() : 0),
            ];
        })->values();

        return response()->json([
            'status' => 'success',
            'data' => $items,
            'meta' => [
                'current_page' => $surveys->currentPage(),
                'last_page' => $surveys->lastPage(),
                'per_page' => $surveys->perPage(),
                'total' => $surveys->total(),
                'sort' => $sort,
            ]
        ]);
    }

    public function restore($id)
    {
        try {
            DB::beginTransaction();
            $survey = NewSurvey::onlyTrashed()->with([
                'barangayInfo' => function($q){ $q->withTrashed(); },
                'ownerInfo' => function($q){ $q->withTrashed(); },
                'householdInfo' => function($q){ $q->withTrashed(); },
                'animalInfo' => function($q){ $q->withTrashed(); },
            ])->findOrFail($id);

            // Restore survey and relations
            if ($survey->barangayInfo) { $survey->barangayInfo->restore(); }
            if ($survey->ownerInfo) { $survey->ownerInfo->restore(); }
            if ($survey->householdInfo) { $survey->householdInfo->restore(); }
            if ($survey->animalInfo) { foreach ($survey->animalInfo as $a) { $a->restore(); } }
            $survey->restore();

            DB::commit();
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error restoring survey: '.$e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Failed to restore'], 500);
        }
    }

    public function forceDelete($id)
    {
        try {
            DB::beginTransaction();
            $survey = NewSurvey::onlyTrashed()->with([
                'barangayInfo' => function($q){ $q->withTrashed(); },
                'ownerInfo' => function($q){ $q->withTrashed(); },
                'householdInfo' => function($q){ $q->withTrashed(); },
                'animalInfo' => function($q){ $q->withTrashed(); },
            ])->findOrFail($id);

            if ($survey->animalInfo) { foreach ($survey->animalInfo as $a) { $a->forceDelete(); } }
            if ($survey->barangayInfo) { $survey->barangayInfo->forceDelete(); }
            if ($survey->ownerInfo) { $survey->ownerInfo->forceDelete(); }
            if ($survey->householdInfo) { $survey->householdInfo->forceDelete(); }
            $survey->forceDelete();

            DB::commit();
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error force deleting survey: '.$e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Failed to delete permanently'], 500);
        }
    }

    public function archiveShow($id)
    {
        try {
            $survey = NewSurvey::onlyTrashed()->with([
                'barangayInfo' => function($q){ $q->withTrashed(); },
                'ownerInfo' => function($q){ $q->withTrashed(); },
                'householdInfo' => function($q){ $q->withTrashed(); },
                'animalInfo' => function($q){ $q->withTrashed(); },
            ])->findOrFail($id);

            // Build animal info array compatibly (no nullsafe/collection requirement)
            $animalArray = [];
            if ($survey->animalInfo) {
                foreach ($survey->animalInfo as $a) {
                    $animalArray[] = [
                        'id' => $a->id,
                        'name' => $a->name,
                        'type' => $a->type,
                        'breed' => $a->breed,
                        'age' => $a->age,
                        'gender' => $a->gender,
                        'quantity' => $a->quantity,
                        'vaccination_status' => $a->vaccination_status,
                        'vaccination_date' => $a->vaccination_date,
                        'birthdate' => $a->birthdate,
                        'other_type' => isset($a->other_type) ? $a->other_type : null,
                    ];
                }
            }

            return response()->json([
                'status' => 'success',
                'survey' => [
                    'id' => $survey->id,
                    'deleted_at' => $survey->deleted_at,
                    'barangayInfo' => $survey->barangayInfo,
                    'ownerInfo' => $survey->ownerInfo,
                    'householdInfo' => $survey->householdInfo,
                    'animalInfo' => $animalArray,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to load archived survey'], 500);
        }
    }

    public function edit($id)
    {
        try {
            // Load the survey with all relationships
            $survey = NewSurvey::with([
                'barangayInfo',
                'ownerInfo',
                'householdInfo',
                'animalInfo'
            ])->findOrFail($id);

            // Verify all relationships are loaded
            if (!$survey->barangayInfo || !$survey->ownerInfo || !$survey->householdInfo) {
                Log::error('Survey relationships not loaded properly', [
                    'id' => $id,
                    'has_barangay' => isset($survey->barangayInfo),
                    'has_owner' => isset($survey->ownerInfo),
                    'has_household' => isset($survey->householdInfo)
                ]);
                throw new \Exception('Survey relationships not properly loaded');
            }

            // Log household and animal info specifically
            Log::info('Data before formatting:', [
                'household_type' => $survey->householdInfo->household_type,
                'household_info' => $survey->householdInfo->toArray(),
                'first_animal' => $survey->animalInfo->first() ? $survey->animalInfo->first()->toArray() : null
            ]);

            // Format the data to ensure it's properly structured
            $formattedSurvey = [
                'id' => $survey->id,
                'barangayInfo' => [
                    'id' => $survey->barangayInfo->id,
                    'barangay_name' => $survey->barangayInfo->barangay_name,
                    'zipcode' => $survey->barangayInfo->zipcode,
                    'city' => $survey->barangayInfo->city,
                    'province' => $survey->barangayInfo->province
                ],
                'ownerInfo' => [
                    'id' => $survey->ownerInfo->id,
                    'firstname' => $survey->ownerInfo->firstname,
                    'middlename' => $survey->ownerInfo->middlename,
                    'lastname' => $survey->ownerInfo->lastname,
                    'suffix' => $survey->ownerInfo->suffix,
                    'contact_number' => $survey->ownerInfo->contact_number
                ],
                'householdInfo' => [
                    'id' => $survey->householdInfo->id,
                    'household_number' => $survey->householdInfo->household_number,
                    'household_type' => trim($survey->householdInfo->household_type),
                    'purok' => $survey->householdInfo->purok,
                    'survey_date' => $survey->householdInfo->survey_date
                ],
                'animalInfo' => $survey->animalInfo->map(function($animal) {
                    // Check if the type is one of the predefined types
                    $predefinedTypes = ['Dog', 'Cat', 'Buffalo', 'Cattle', 'Goat', 'Horse', 'Sheep', 'Swine', 'Chicken', 'Duck', 'Goose', 'Turkey', 'Quail'];
                    
                    $isPredefinedType = in_array(trim($animal->type), $predefinedTypes);
                    
                    return [
                        'id' => $animal->id,
                        'name' => $animal->name,
                        'type' => $isPredefinedType ? trim($animal->type) : 'other',
                        'other_type' => $isPredefinedType ? null : trim($animal->type),
                        'breed' => $animal->breed,
                        'age' => $animal->age,
                        'gender' => trim($animal->gender),
                        'quantity' => $animal->quantity,
                        'vaccination_status' => $animal->vaccination_status,
                        'vaccination_date' => $animal->vaccination_date,
                        'birthdate' => $animal->birthdate,
                    ];
                })->toArray()
            ];

            // Log the formatted data
            Log::info('Formatted survey data:', $formattedSurvey);

            return response()->json([
                'status' => 'success',
                'survey' => $formattedSurvey
            ]);
        } catch (\Exception $e) {
            Log::error('Error in edit method: ' . $e->getMessage(), [
                'id' => $id,
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'status' => 'error',
                'message' => 'Error loading survey data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            // Log incoming request data
            Log::info('Update request data:', [
                'id' => $id,
                'all_data' => $request->all(),
                'animals' => $request->input('animals'),
                'headers' => $request->headers->all(),
                'method' => $request->method()
            ]);

            // Validate the request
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
                    'animals.*.birthdate' => 'nullable|string',
                    'animals.*.vaccination_date' => 'nullable|string',
                ]);
            } catch (\Illuminate\Validation\ValidationException $e) {
                Log::error('Validation failed:', [
                    'errors' => $e->errors(),
                    'request_data' => $request->all()
                ]);
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }

            // Custom validation for contact number
            if (!empty($validated['contact_number']) && !preg_match('/^[0-9]{11}$/', $validated['contact_number'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Contact number must be exactly 11 digits.',
                    'errors' => ['contact_number' => ['Contact number must be exactly 11 digits.']]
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

            // Log validated data
            Log::info('Validated data:', $validated);

            // Find the survey
            try {
                $survey = NewSurvey::with(['barangayInfo', 'ownerInfo', 'householdInfo', 'animalInfo'])->findOrFail($id);
                Log::info('Found survey:', ['id' => $survey->id]);
            } catch (\Exception $e) {
                Log::error('Survey not found:', ['id' => $id, 'error' => $e->getMessage()]);
                return response()->json([
                    'status' => 'error',
                    'message' => 'Survey not found'
                ], 404);
            }

            // Update Barangay Info
            try {
                $barangayUpdated = $survey->barangayInfo()->update([
                    'barangay_name' => $validated['barangay_name'],
                    'zipcode' => $validated['zipcode'],
                    'city' => $validated['city'],
                    'province' => $validated['province'],
                ]);
                Log::info('Barangay update result:', ['success' => $barangayUpdated]);
            } catch (\Exception $e) {
                Log::error('Error updating barangay info:', ['error' => $e->getMessage()]);
                throw $e;
            }

            // Update Owner Info
            try {
                $ownerUpdated = $survey->ownerInfo()->update([
                    'firstname' => $validated['firstname'],
                    'middlename' => $validated['middlename'],
                    'lastname' => $validated['lastname'],
                    'suffix' => $validated['suffix'] ?? null,
                    'contact_number' => $validated['contact_number'],
                ]);
                Log::info('Owner update result:', ['success' => $ownerUpdated]);
            } catch (\Exception $e) {
                Log::error('Error updating owner info:', ['error' => $e->getMessage()]);
                throw $e;
            }

            // Update Household Info
            try {
                $householdUpdated = $survey->householdInfo()->update([
                    'household_number' => $validated['household_number'],
                    'household_type' => $validated['household_type'],
                    'purok' => $validated['purok'],
                    'survey_date' => $validated['survey_date'],
                ]);
                Log::info('Household update result:', ['success' => $householdUpdated]);
            } catch (\Exception $e) {
                Log::error('Error updating household info:', ['error' => $e->getMessage()]);
                throw $e;
            }

            // Update Animals
            try {
                $existingAnimalIds = $survey->animalInfo->pluck('id')->toArray();
                $updatedAnimalIds = [];

                foreach ($validated['animals'] as $index => $animalData) {
                    Log::info("Processing animal {$index}:", $animalData);
                    
                    if (isset($animalData['id'])) {
                        // Update existing animal
                        $animal = AnimalInfo::find($animalData['id']);
                        if ($animal) {
                                                    // Handle "other" type - save the actual specified type instead of "other"
                        $animalType = $animalData['type'];
                        if ($animalType === 'other' && isset($animalData['other_type']) && !empty($animalData['other_type'])) {
                            $animalType = $animalData['other_type'];
                        }
                        
                        $animalUpdated = $animal->update([
                            'name' => $animalData['name'] ?? null,
                            'type' => $animalType,
                            'breed' => $animalData['breed'] ?? null,
                            'age' => $animalData['age'] ?? null,
                            'gender' => $animalData['gender'] ?? null,
                            'quantity' => $animalData['quantity'],
                            'vaccination_status' => $animalData['vaccination_status'] ?? null,
                            'vaccination_date' => $animalData['vaccination_date'] ?? null,
                            'birthdate' => $animalData['birthdate'] ?? null,
                        ]);
                            Log::info("Updated existing animal {$animalData['id']}:", ['success' => $animalUpdated]);
                            $updatedAnimalIds[] = $animalData['id'];
                        }
                    } else {
                        // Handle "other" type - save the actual specified type instead of "other"
                        $animalType = $animalData['type'];
                        if ($animalType === 'other' && isset($animalData['other_type']) && !empty($animalData['other_type'])) {
                            $animalType = $animalData['other_type'];
                        }
                        
                        // Create new animal
                        $animal = AnimalInfo::create([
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
                        ]);
                        Log::info("Created new animal:", ['id' => $animal->id]);
                        $updatedAnimalIds[] = $animal->id;
                    }
                }

                // Delete animals that were not updated
                $animalsToDelete = array_diff($existingAnimalIds, $updatedAnimalIds);
                if (!empty($animalsToDelete)) {
                    $deleted = AnimalInfo::whereIn('id', $animalsToDelete)->delete();
                    Log::info('Deleted animals:', ['count' => $deleted, 'ids' => $animalsToDelete]);
                }
            } catch (\Exception $e) {
                Log::error('Error updating animals:', ['error' => $e->getMessage()]);
                throw $e;
            }

            DB::commit();
            Log::info('Survey update completed successfully');

            return response()->json([
                'status' => 'success',
                'message' => 'Survey updated successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating survey: ' . $e->getMessage(), [
                'id' => $id,
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return response()->json([
                'status' => 'error',
                'message' => 'Error updating survey: ' . $e->getMessage()
            ], 500);
        }
    }
} 