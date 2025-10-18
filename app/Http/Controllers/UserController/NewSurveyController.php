<?php

namespace App\Http\Controllers\UserController;

use App\Http\Controllers\Controller;
use App\Models\BarangayInfo;
use App\Models\OwnerInfo;
use App\Models\HouseholdInfo;
use App\Models\AnimalInfo;
use App\Models\NewSurvey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class NewSurveyController extends Controller
{
    public function index()
    {
        return view('user_dashboard.newsurvey');
    }

    public function store(Request $request)
    {
        // Check if this is an API request (JSON)
        if ($request->expectsJson()) {
            return $this->storeApi($request);
        }

        // Handle regular form submission
        try {
            DB::beginTransaction();

            // Log the incoming request data
            Log::info('Survey submission request data:', $request->all());
            Log::info('Request method:', ['method' => $request->method()]);
            Log::info('Request URL:', ['url' => $request->url()]);
            Log::info('Request headers:', ['headers' => $request->headers->all()]);

            // Validate the request
            $validated = $request->validate([
                'barangay_name' => 'required|string',
                'zipcode' => 'required|string',
                'city' => 'required|string',
                'province' => 'required|string',
                'firstname' => 'required|string',
                'middlename' => 'nullable|string',
                'lastname' => 'required|string',
                'suffix' => 'nullable|string|max:10',
                'contact_number' => 'nullable|string',
                'household_number' => 'nullable|string',
                'household_type' => 'required|string',
                'purok' => 'required|string',
                'survey_date' => 'required|date',
                'animals' => 'required|array',
                'animals.*.type' => 'required|string',
                'animals.*.other_type' => 'nullable|string',
                'animals.*.breed' => 'nullable|string',
                'animals.*.age' => 'nullable|string',
                'animals.*.gender' => 'nullable|string',
                'animals.*.quantity' => 'required|numeric',
                'animals.*.name' => 'nullable|string',
                'animals.*.vaccination_status' => 'nullable|string',
                'animals.*.birthdate' => 'nullable|date_format:Y-m',
                'animals.*.vaccination_date' => 'nullable|date',
            ]);

            // Custom validation for other_type when type is 'other'
            foreach ($request->input('animals', []) as $index => $animal) {
                if ($animal['type'] === 'other' && (empty($animal['other_type']) || $animal['other_type'] === null)) {
                    return redirect()->back()
                        ->withErrors(["animals.{$index}.other_type" => 'Please specify the animal type when selecting "Other".'])
                        ->withInput();
                }
            }

            // After $validated = $request->validate([...]);
            foreach ($request->input('animals', []) as $i => $animal) {
                if (isset($animal['vaccination_status'])) {
                    $validated['animals'][$i]['vaccination_status'] = $animal['vaccination_status'];
                }
            }

            Log::info('Validated data:', $validated);

            // Create Barangay Info first
            try {
                $barangayInfo = BarangayInfo::create([
                    'barangay_name' => $validated['barangay_name'],
                    'zipcode' => $validated['zipcode'],
                    'city' => $validated['city'],
                    'province' => $validated['province'],
                ]);
                Log::info('Barangay Info created:', $barangayInfo->toArray());
            } catch (\Exception $e) {
                Log::error('Error creating Barangay Info: ' . $e->getMessage());
                throw $e;
            }

            // Create Owner Info
            try {
                $ownerInfo = OwnerInfo::create([
                    'firstname' => $validated['firstname'],
                    'middlename' => $validated['middlename'],
                    'lastname' => $validated['lastname'],
                    'suffix' => $validated['suffix'] ?? null,
                    'contact_number' => $validated['contact_number'],
                ]);
                Log::info('Owner Info created:', $ownerInfo->toArray());
            } catch (\Exception $e) {
                Log::error('Error creating Owner Info: ' . $e->getMessage());
                throw $e;
            }

            // Create Household Info
            try {
                $householdInfo = HouseholdInfo::create([
                    'household_number' => $validated['household_number'],
                    'household_type' => $validated['household_type'],
                    'purok' => $validated['purok'],
                    'survey_date' => $validated['survey_date'],
                ]);
                Log::info('Household Info created:', $householdInfo->toArray());
            } catch (\Exception $e) {
                Log::error('Error creating Household Info: ' . $e->getMessage());
                throw $e;
            }

            // Create New Survey with the IDs from related records
            try {
                Log::info('Authenticated user ID:', ['user_id' => auth()->id()]);
                $survey = NewSurvey::create([
                    'barangay_info_id' => $barangayInfo->id,
                    'owner_info_id' => $ownerInfo->id,
                    'household_info_id' => $householdInfo->id,
                    'user_id' => auth()->id(),
                ]);
                Log::info('New Survey created:', $survey->toArray());
            } catch (\Exception $e) {
                Log::error('Error creating New Survey: ' . $e->getMessage());
                throw $e;
            }

            // Create all animals with the survey ID
            try {
                $animals = [];
                foreach ($validated['animals'] as $index => $animalData) {
                    // Handle "other" type - save the actual specified type instead of "other"
                    $animalType = $animalData['type'];
                    if ($animalType === 'other' && isset($animalData['other_type']) && !empty($animalData['other_type'])) {
                        $animalType = $animalData['other_type'];
                    }
                    
                    $animal = AnimalInfo::create([
                        'new_survey_id' => $survey->id,
                        'type' => $animalType,
                        'breed' => $animalData['breed'],
                        'age' => $animalData['age'],
                        'gender' => $animalData['gender'],
                        'quantity' => $animalData['quantity'],
                        'name' => $animalData['name'] ?? null,
                        'vaccination_status' => $animalData['vaccination_status'] ?? null,
                        'birthdate' => $animalData['birthdate'] ?? null,
                        'vaccination_date' => $animalData['vaccination_date'] ?? null,
                    ]);
                    $animals[] = $animal;
                    Log::info('Animal Info created:', $animal->toArray());
                }
            } catch (\Exception $e) {
                Log::error('Error creating Animal Info: ' . $e->getMessage());
                throw $e;
            }

            // Update the survey with the first animal's ID
            try {
                $survey->update([
                    'animal_info_id' => $animals[0]->id
                ]);
                Log::info('Survey updated with animal ID:', $survey->toArray());
            } catch (\Exception $e) {
                Log::error('Error updating survey with animal ID: ' . $e->getMessage());
                throw $e;
            }

            DB::commit();
            Log::info('Survey submission completed successfully');
            return redirect()->back()->with('success', 'Survey submitted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Survey submission error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->back()
                ->with('error', 'An error occurred while submitting the survey. Please try again.')
                ->withInput();
        }
    }

    /**
     * Handle API survey submission (for online sync)
     */
    public function storeApi(Request $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->all();
            Log::info('API Survey submission:', $data);

            // Normalize data structure - handle both flat and structured formats
            $normalizedData = $this->normalizeSurveyData($data);

            // Create Barangay Info
            $barangayInfo = BarangayInfo::create([
                'barangay_name' => $normalizedData['barangay_name'],
                'zipcode' => $normalizedData['zipcode'],
                'city' => $normalizedData['city'],
                'province' => $normalizedData['province'],
            ]);

            // Create Owner Info
            $ownerInfo = OwnerInfo::create([
                'firstname' => $normalizedData['firstname'],
                'middlename' => $normalizedData['middlename'] ?? null,
                'lastname' => $normalizedData['lastname'],
                'suffix' => $normalizedData['suffix'] ?? null,
                'contact_number' => $normalizedData['contact_number'] ?? null,
            ]);

            // Create Household Info
            $householdInfo = HouseholdInfo::create([
                'household_number' => $normalizedData['household_number'] ?? null,
                'household_type' => $normalizedData['household_type'],
                'purok' => $normalizedData['purok'],
                'survey_date' => $normalizedData['survey_date'],
            ]);

            // Create New Survey
            $survey = NewSurvey::create([
                'barangay_info_id' => $barangayInfo->id,
                'owner_info_id' => $ownerInfo->id,
                'household_info_id' => $householdInfo->id,
                'user_id' => auth()->id(),
            ]);

            // Create Animal Info records
            $animals = $normalizedData['animals'] ?? [];
            $firstAnimalId = null;
            
            // Debug: Log animal data before database insertion
            Log::info('Animal data before database insertion:', $animals);
            
            foreach ($animals as $index => $animalData) {
                // Handle "other" type
                $animalType = $animalData['type'];
                if ($animalType === 'other' && isset($animalData['other_type']) && !empty($animalData['other_type'])) {
                    $animalType = $animalData['other_type'];
                }

                // Debug: Log each animal's age data
                Log::info("Animal {$index} age data: " . ($animalData['age'] ?? 'NULL') . " (Type: " . gettype($animalData['age'] ?? null) . ")");

                $animal = AnimalInfo::create([
                    'new_survey_id' => $survey->id,
                    'type' => $animalType,
                    'breed' => $animalData['breed'] ?? null,
                    'age' => $animalData['age'] ?? null,
                    'gender' => $animalData['gender'] ?? null,
                    'quantity' => $animalData['quantity'],
                    'name' => $animalData['name'] ?? null,
                    'vaccination_status' => $animalData['vaccination_status'] ?? null,
                    'birthdate' => $animalData['birthdate'] ?? null,
                    'vaccination_date' => $animalData['vaccination_date'] ?? null,
                ]);

                if ($firstAnimalId === null) {
                    $firstAnimalId = $animal->id;
                }
            }

            // Update survey with first animal ID
            if ($firstAnimalId) {
                $survey->update(['animal_info_id' => $firstAnimalId]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Survey submitted successfully',
                'survey_id' => $survey->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('API Survey submission error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error submitting survey: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Normalize survey data to handle both flat and structured formats
     *
     * @param array $surveyData
     * @return array
     */
    private function normalizeSurveyData($surveyData)
    {
        $normalized = [];

        // Handle Barangay Info (both flat and structured)
        $normalized['barangay_name'] = $surveyData['barangay_name'] ?? $surveyData['barangayInfo']['barangay_name'] ?? '';
        $normalized['zipcode'] = $surveyData['zipcode'] ?? $surveyData['barangayInfo']['zipcode'] ?? '';
        $normalized['city'] = $surveyData['city'] ?? $surveyData['barangayInfo']['city'] ?? '';
        $normalized['province'] = $surveyData['province'] ?? $surveyData['barangayInfo']['province'] ?? '';

        // Handle Owner Info (both flat and structured)
        $normalized['firstname'] = $surveyData['firstname'] ?? $surveyData['ownerInfo']['firstname'] ?? '';
        $normalized['middlename'] = $surveyData['middlename'] ?? $surveyData['ownerInfo']['middlename'] ?? null;
        $normalized['lastname'] = $surveyData['lastname'] ?? $surveyData['ownerInfo']['lastname'] ?? '';
        $normalized['suffix'] = $surveyData['suffix'] ?? $surveyData['ownerInfo']['suffix'] ?? null;
        $normalized['contact_number'] = $surveyData['contact_number'] ?? $surveyData['ownerInfo']['contact_number'] ?? null;

        // Handle Household Info (both flat and structured)
        $normalized['household_number'] = $surveyData['household_number'] ?? $surveyData['householdInfo']['household_number'] ?? null;
        $normalized['household_type'] = $surveyData['household_type'] ?? $surveyData['householdInfo']['household_type'] ?? '';
        $normalized['purok'] = $surveyData['purok'] ?? $surveyData['householdInfo']['purok'] ?? '';
        $normalized['survey_date'] = $surveyData['survey_date'] ?? $surveyData['householdInfo']['survey_date'] ?? '';

        // Handle Animals (both flat and structured)
        if (isset($surveyData['animals']) && is_array($surveyData['animals'])) {
            $normalized['animals'] = $surveyData['animals'];
        } else {
            // Convert flat animal data to structured array
            $animals = [];
            $animalEntries = [];
            
            // Collect all animal-related fields from flat data
            foreach ($surveyData as $key => $value) {
                if (strpos($key, 'animals[') === 0) {
                    $animalEntries[$key] = $value;
                }
            }
            
            // Group by animal index
            $animalGroups = [];
            foreach ($animalEntries as $key => $value) {
                preg_match('/animals\[(\d+)\]\[([^\]]+)\]/', $key, $matches);
                if (count($matches) === 3) {
                    $index = $matches[1];
                    $field = $matches[2];
                    if (!isset($animalGroups[$index])) {
                        $animalGroups[$index] = [];
                    }
                    $animalGroups[$index][$field] = $value;
                }
            }
            
            // Convert to array format and ensure required fields
            foreach ($animalGroups as $animalData) {
                // Ensure required animal fields
                $animal = [
                    'type' => $animalData['type'] ?? '',
                    'quantity' => $animalData['quantity'] ?? 1,
                    'name' => $animalData['name'] ?? null,
                    'breed' => $animalData['breed'] ?? null,
                    'age' => $animalData['age'] ?? null,
                    'gender' => $animalData['gender'] ?? null,
                    'vaccination_status' => $animalData['vaccination_status'] ?? null,
                    'birthdate' => $animalData['birthdate'] ?? null,
                    'vaccination_date' => $animalData['vaccination_date'] ?? null,
                    'other_type' => $animalData['other_type'] ?? null,
                ];
                $animals[] = $animal;
            }
            
            $normalized['animals'] = $animals;
        }

        return $normalized;
    }
} 