<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AnimalInfo;
use App\Models\BarangayInfo;
use App\Models\HouseholdInfo;
use App\Models\NewSurvey;
use App\Models\OwnerInfo;
use App\Models\Service;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Supply;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminArchiveController extends Controller
{
    /**
     * Display the archive index page
     */
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $sort = $request->get('sort', 'newest');
        $page = $request->get('page', 1);
        $perPage = 5;

        $archivedItems = collect();

        // Get all soft-deleted items from different models
        $animalSurveys = $this->getArchivedAnimalSurveys($search, $sort);
        $services = $this->getArchivedServices($search, $sort);
        $categories = $this->getArchivedCategories($search, $sort);
        $suppliers = $this->getArchivedSuppliers($search, $sort);
        $supplies = $this->getArchivedSupplies($search, $sort);
        $users = $this->getArchivedUsers($search, $sort);

        // Combine all archived items
        $archivedItems = $archivedItems
            ->merge($animalSurveys)
            ->merge($services)
            ->merge($categories)
            ->merge($suppliers)
            ->merge($supplies)
            ->merge($users);

        // Sort the combined collection
        if ($sort === 'newest') {
            $archivedItems = $archivedItems->sortByDesc('deleted_at');
        } else {
            $archivedItems = $archivedItems->sortBy('deleted_at');
        }

        // Paginate the results
        $total = $archivedItems->count();
        $lastPage = ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        $paginatedItems = $archivedItems->slice($offset, $perPage)->values();

        $pagination = [
            'current_page' => $page,
            'last_page' => $lastPage,
            'per_page' => $perPage,
            'total' => $total,
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total),
            'has_more_pages' => $page < $lastPage,
            'on_first_page' => $page == 1,
            'previous_page_url' => $page > 1 ? $request->url() . '?page=' . ($page - 1) . '&search=' . urlencode($search) . '&sort=' . $sort : null,
            'next_page_url' => $page < $lastPage ? $request->url() . '?page=' . ($page + 1) . '&search=' . urlencode($search) . '&sort=' . $sort : null,
        ];

        return response()->json([
            'status' => 'success',
            'data' => $paginatedItems,
            'meta' => $pagination
        ]);
    }

    /**
     * Get archived animal surveys (only those deleted by admin users)
     */
    private function getArchivedAnimalSurveys($search, $sort)
    {
        $query = NewSurvey::onlyTrashed()
            ->with([
                'barangayInfo' => function($q) { $q->withTrashed(); },
                'ownerInfo' => function($q) { $q->withTrashed(); },
                'householdInfo' => function($q) { $q->withTrashed(); },
                'animalInfo' => function($q) { $q->withTrashed(); }
            ])
            ->whereNotNull('deleted_by')
            ->whereHas('deletedByUser', function($q) {
                $q->where('role', 'admin');
            });

        if ($search) {
            $query->where(function($q) use ($search) {
                // Owner name combinations and contact
                $q->whereHas('ownerInfo', function($oq) use ($search) {
                    $oq->withTrashed()
                        ->where(function($nq) use ($search) {
                            $nq->where('firstname', 'like', "%{$search}%")
                               ->orWhere('lastname', 'like', "%{$search}%")
                               ->orWhere('middlename', 'like', "%{$search}%")
                               ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ["%{$search}%"]) // First Last
                               ->orWhereRaw("CONCAT(lastname, ' ', firstname) LIKE ?", ["%{$search}%"]) // Last First
                               ->orWhereRaw("TRIM(CONCAT(COALESCE(firstname,''),' ',COALESCE(middlename,''),' ',COALESCE(lastname,''),' ',COALESCE(suffix,''))) LIKE ?", ["%{$search}%"]) // Full name
                               ->orWhere('contact_number', 'like', "%{$search}%");
                        });
                })
                // Barangay fields
                ->orWhereHas('barangayInfo', function($bq) use ($search) {
                    $bq->withTrashed()
                        ->where('barangay_name', 'like', "%{$search}%")
                        ->orWhere('zipcode', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('province', 'like', "%{$search}%");
                })
                // Household fields
                ->orWhereHas('householdInfo', function($hq) use ($search) {
                    $hq->withTrashed()
                        ->where('household_number', 'like', "%{$search}%")
                        ->orWhere('household_type', 'like', "%{$search}%")
                        ->orWhere('purok', 'like', "%{$search}%")
                        ->orWhere('survey_date', 'like', "%{$search}%");
                })
                // Animal fields
                ->orWhereHas('animalInfo', function($aq) use ($search) {
                    $aq->withTrashed()
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('type', 'like', "%{$search}%")
                        ->orWhere('breed', 'like', "%{$search}%")
                        ->orWhere('age', 'like', "%{$search}%")
                        ->orWhere('gender', 'like', "%{$search}%")
                        ->orWhere('quantity', 'like', "%{$search}%")
                        ->orWhere('birthdate', 'like', "%{$search}%")
                        ->orWhere('vaccination_status', 'like', "%{$search}%")
                        ->orWhere('vaccination_date', 'like', "%{$search}%");
                });
            });
        }

        return $query->get()->map(function($survey) {
            $owner = $survey->ownerInfo;
            $barangay = $survey->barangayInfo;
            $household = $survey->householdInfo;
            
            $ownerName = '';
            if ($owner) {
                $ownerName = trim(($owner->firstname ?? '') . ' ' . ($owner->middlename ?? '') . ' ' . ($owner->lastname ?? '') . ' ' . ($owner->suffix ?? ''));
            }

            return [
                'id' => $survey->id,
                'type' => 'Animal Survey',
                'title' => 'Animal Survey - ' . $ownerName,
                'description' => 'Barangay: ' . ($barangay->barangay_name ?? 'N/A'),
                'deleted_at' => $survey->deleted_at,
                'model_type' => 'NewSurvey',
                'model_id' => $survey->id,
                'owner' => [
                    'name' => $ownerName,
                    'contact_number' => $owner->contact_number ?? null
                ],
                'barangay' => [
                    'barangay_name' => $barangay->barangay_name ?? 'N/A',
                    'zipcode' => $barangay->zipcode ?? 'N/A',
                    'city' => $barangay->city ?? 'N/A',
                    'province' => $barangay->province ?? 'N/A'
                ],
                'household' => [
                    'household_number' => $household->household_number ?? null,
                    'household_type' => $household->household_type ?? null,
                    'purok' => $household->purok ?? null,
                    'survey_date' => $household->survey_date ?? null
                ],
                'animals' => $survey->animalInfo->map(function($animal) {
                    return [
                        'name' => $animal->name ?? null,
                        'type' => $animal->type ?? '',
                        'breed' => $animal->breed ?? null,
                        'age' => $animal->age ?? null,
                        'gender' => $animal->gender ?? null,
                        'quantity' => $animal->quantity ?? null,
                        'vaccination_status' => $animal->vaccination_status ?? null,
                        'vaccination_date' => $animal->vaccination_date ?? null,
                        'birthdate' => $animal->birthdate ?? null
                    ];
                })->toArray()
            ];
        });
    }

    /**
     * Get archived services (only those deleted by admin users)
     */
    private function getArchivedServices($search, $sort)
    {
        $query = Service::onlyTrashed()
            ->whereNotNull('deleted_by')
            ->whereHas('deletedByUser', function($q) {
                $q->where('role', 'admin');
            });

        if ($search) {
            $query->where('service_name', 'like', "%{$search}%")
                  ->orWhere('barangay', 'like', "%{$search}%")
                  ->orWhere('service_provider', 'like', "%{$search}%");
        }

        return $query->get()->map(function($service) {
            return [
                'id' => $service->id,
                'type' => 'Service',
                'title' => $service->service_name,
                'description' => 'Barangay: ' . $service->barangay . ' | Provider: ' . $service->service_provider,
                'deleted_at' => $service->deleted_at,
                'model_type' => 'Service',
                'model_id' => $service->id,
                'service' => $service
            ];
        });
    }

    /**
     * Get archived categories (only those deleted by admin users)
     */
    private function getArchivedCategories($search, $sort)
    {
        $query = Category::onlyTrashed()
            ->whereNotNull('deleted_by')
            ->whereHas('deletedByUser', function($q) {
                $q->where('role', 'admin');
            });

        if ($search) {
            $query->where('category_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        return $query->get()->map(function($category) {
            return [
                'id' => $category->id,
                'type' => 'Category',
                'title' => $category->category_name,
                'description' => $category->description ?? 'No description',
                'deleted_at' => $category->deleted_at,
                'model_type' => 'Category',
                'model_id' => $category->id,
                'category' => $category
            ];
        });
    }

    /**
     * Get archived suppliers (only those deleted by admin users)
     */
    private function getArchivedSuppliers($search, $sort)
    {
        $query = Supplier::onlyTrashed()
            ->whereNotNull('deleted_by')
            ->whereHas('deletedByUser', function($q) {
                $q->where('role', 'admin');
            });

        if ($search) {
            $query->where('company_name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        return $query->get()->map(function($supplier) {
            return [
                'id' => $supplier->id,
                'type' => 'Supplier',
                'title' => $supplier->company_name,
                'description' => 'Contact: ' . $supplier->contact_person . ' | Email: ' . $supplier->email,
                'deleted_at' => $supplier->deleted_at,
                'model_type' => 'Supplier',
                'model_id' => $supplier->id,
                'supplier' => $supplier
            ];
        });
    }

    /**
     * Get archived supplies (only those deleted by admin users)
     */
    private function getArchivedSupplies($search, $sort)
    {
        $query = Supply::onlyTrashed()
            ->with(['category', 'supplier'])
            ->whereNotNull('deleted_by')
            ->whereHas('deletedByUser', function($q) {
                $q->where('role', 'admin');
            });

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        return $query->get()->map(function($supply) {
            return [
                'id' => $supply->id,
                'type' => 'Supply',
                'title' => $supply->name,
                'description' => 'Category: ' . ($supply->category->category_name ?? 'N/A') . ' | Quantity: ' . $supply->quantity,
                'deleted_at' => $supply->deleted_at,
                'model_type' => 'Supply',
                'model_id' => $supply->id,
                'supply' => $supply
            ];
        });
    }

    /**
     * Get archived users (only those deleted by admin users)
     */
    private function getArchivedUsers($search, $sort)
    {
        $query = User::onlyTrashed()
            ->whereNotNull('deleted_by')
            ->whereHas('deletedByUser', function($q) {
                $q->where('role', 'admin');
            });

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        return $query->get()->map(function($user) {
            $userName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
            if (empty($userName)) {
                $userName = $user->name;
            }

            return [
                'id' => $user->id,
                'type' => 'User',
                'title' => $userName,
                'description' => 'Email: ' . $user->email . ' | Role: ' . $user->role,
                'deleted_at' => $user->deleted_at,
                'model_type' => 'User',
                'model_id' => $user->id,
                'user' => $user
            ];
        });
    }

    /**
     * Show specific archived item details
     */
    public function show($id)
    {
        // This will be handled by the frontend JavaScript
        // We'll return the item based on the model type
        return response()->json(['status' => 'success', 'message' => 'Item details loaded']);
    }

    /**
     * Restore a soft-deleted item
     */
    public function restore(Request $request, $id)
    {
        $modelType = $request->get('model_type');
        $modelId = $request->get('model_id');

        try {
            DB::beginTransaction();
            
            switch ($modelType) {
                case 'NewSurvey':
                    $item = NewSurvey::onlyTrashed()->findOrFail($modelId);
                    
                    // Load and restore related records using the correct foreign key relationships
                    if ($item->barangay_info_id) {
                        $barangayInfo = BarangayInfo::onlyTrashed()->find($item->barangay_info_id);
                        if ($barangayInfo) {
                            $barangayInfo->restore();
                        }
                    }
                    
                    if ($item->owner_info_id) {
                        $ownerInfo = OwnerInfo::onlyTrashed()->find($item->owner_info_id);
                        if ($ownerInfo) {
                            $ownerInfo->restore();
                        }
                    }
                    
                    if ($item->household_info_id) {
                        $householdInfo = HouseholdInfo::onlyTrashed()->find($item->household_info_id);
                        if ($householdInfo) {
                            $householdInfo->restore();
                        }
                    }
                    
                    $animalInfos = AnimalInfo::onlyTrashed()->where('new_survey_id', $modelId)->get();
                    foreach ($animalInfos as $animal) {
                        $animal->restore();
                    }
                    
                    // Finally restore the main survey
                    $item->restore();
                    break;
                case 'Service':
                    $item = Service::onlyTrashed()->findOrFail($modelId);
                    $item->restore();
                    break;
                case 'Category':
                    $item = Category::onlyTrashed()->findOrFail($modelId);
                    $item->restore();
                    break;
                case 'Supplier':
                    $item = Supplier::onlyTrashed()->findOrFail($modelId);
                    $item->restore();
                    break;
                case 'Supply':
                    $item = Supply::onlyTrashed()->findOrFail($modelId);
                    $item->restore();
                    break;
                case 'User':
                    $item = User::onlyTrashed()->findOrFail($modelId);
                    $item->restore();
                    break;
                default:
                    return response()->json(['status' => 'error', 'message' => 'Invalid model type'], 400);
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Item restored successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Admin Archive Restore Error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Failed to restore item: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Permanently delete an item
     */
    public function forceDelete(Request $request, $id)
    {
        $modelType = $request->get('model_type');
        $modelId = $request->get('model_id');

        try {
            switch ($modelType) {
                case 'NewSurvey':
                    $item = NewSurvey::onlyTrashed()->findOrFail($modelId);
                    
                    // Force delete related records using the correct foreign key relationships
                    if ($item->barangay_info_id) {
                        $barangayInfo = BarangayInfo::onlyTrashed()->find($item->barangay_info_id);
                        if ($barangayInfo) {
                            $barangayInfo->forceDelete();
                        }
                    }
                    
                    if ($item->owner_info_id) {
                        $ownerInfo = OwnerInfo::onlyTrashed()->find($item->owner_info_id);
                        if ($ownerInfo) {
                            $ownerInfo->forceDelete();
                        }
                    }
                    
                    if ($item->household_info_id) {
                        $householdInfo = HouseholdInfo::onlyTrashed()->find($item->household_info_id);
                        if ($householdInfo) {
                            $householdInfo->forceDelete();
                        }
                    }
                    
                    $animalInfos = AnimalInfo::onlyTrashed()->where('new_survey_id', $modelId)->get();
                    foreach ($animalInfos as $animal) {
                        $animal->forceDelete();
                    }
                    
                    // Finally force delete the main survey
                    $item->forceDelete();
                    break;
                case 'Service':
                    $item = Service::onlyTrashed()->findOrFail($modelId);
                    $item->forceDelete();
                    break;
                case 'Category':
                    $item = Category::onlyTrashed()->findOrFail($modelId);
                    $item->forceDelete();
                    break;
                case 'Supplier':
                    $item = Supplier::onlyTrashed()->findOrFail($modelId);
                    $item->forceDelete();
                    break;
                case 'Supply':
                    $item = Supply::onlyTrashed()->findOrFail($modelId);
                    $item->forceDelete();
                    break;
                case 'User':
                    $item = User::onlyTrashed()->findOrFail($modelId);
                    $item->forceDelete();
                    break;
                default:
                    return response()->json(['status' => 'error', 'message' => 'Invalid model type'], 400);
            }

            return response()->json(['status' => 'success', 'message' => 'Item permanently deleted']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Failed to delete item'], 500);
        }
    }
}