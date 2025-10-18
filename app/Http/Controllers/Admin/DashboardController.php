<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $total_animals = \App\Models\AnimalInfo::sum('quantity');
        $total_users = \App\Models\User::where('email', '!=', 'admin@admin.com')->count();
        $total_supplies = \App\Models\Supply::count();

        $data = [
            'total_animals' => $total_animals,
            'total_users' => $total_users,
            'total_supplies' => $total_supplies
        ];

        if (Auth::check()) {
            $data['user_name'] = Auth::user()->name;
        } else {
            $data['user_name'] = 'Guest';
        }

        return view('admin_dashboard.admin_dashboard', $data);
    }

    public function getRecentActivities()
    {
        // Get recent activities from different admin tables
        $recent_activities = collect();

        // Recent users (last 5)
        $recent_users = \App\Models\User::where('email', '!=', 'admin@admin.com')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($user) {
                return [
                    'type' => 'new_user',
                    'message' => 'New user added: ' . $user->name,
                    'time' => $user->created_at->diffForHumans(),
                    'created_at' => $user->created_at
                ];
            });

        // Recent services (last 5)
        $recent_services = \App\Models\Service::latest()
            ->take(5)
            ->get()
            ->map(function ($service) {
                return [
                    'type' => 'new_service',
                    'message' => 'New service added: ' . $service->service_name,
                    'time' => $service->created_at->diffForHumans(),
                    'created_at' => $service->created_at
                ];
            });

        // Recent categories (last 5)
        $recent_categories = \App\Models\Category::latest()
            ->take(5)
            ->get()
            ->map(function ($category) {
                return [
                    'type' => 'new_category',
                    'message' => 'New category added: ' . $category->category_name,
                    'time' => $category->created_at->diffForHumans(),
                    'created_at' => $category->created_at
                ];
            });

        // Recent suppliers (last 5)
        $recent_suppliers = \App\Models\Supplier::latest()
            ->take(5)
            ->get()
            ->map(function ($supplier) {
                return [
                    'type' => 'new_supplier',
                    'message' => 'New supplier added: ' . $supplier->company_name,
                    'time' => $supplier->created_at->diffForHumans(),
                    'created_at' => $supplier->created_at
                ];
            });

        // Recent supplies (last 5)
        $recent_supplies = \App\Models\Supply::latest()
            ->take(5)
            ->get()
            ->map(function ($supply) {
                return [
                    'type' => 'new_supply',
                    'message' => 'New supply added: ' . $supply->supply_name,
                    'time' => $supply->created_at->diffForHumans(),
                    'created_at' => $supply->created_at
                ];
            });

        // Combine all activities and sort by created_at (latest first)
        $recent_activities = $recent_users
            ->concat($recent_services)
            ->concat($recent_categories)
            ->concat($recent_suppliers)
            ->concat($recent_supplies)
            ->sortByDesc('created_at')
            ->take(10)
            ->values()
            ->map(function ($activity) {
                unset($activity['created_at']); // Remove created_at from final array
                return $activity;
            })
            ->toArray();

        return response()->json($recent_activities);
    }

    public function getServicesCalendar()
    {
        try {
            $services = \App\Models\Service::select(['id', 'service_name', 'date_provided', 'status', 'barangay'])
                ->get()
                ->map(function ($service) {
                    return [
                        'id' => $service->id,
                        'service_name' => $service->service_name,
                        'service_date' => $service->date_provided,
                        'status' => $service->status, // Use the actual status from database
                        'barangay' => $service->barangay
                    ];
                });

            return response()->json($services);
        } catch (\Exception $e) {
            \Log::error('Services Calendar Error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load services'], 500);
        }
    }

    public function getUnvaccinatedPerBarangay()
    {
        try {
            // Define barangay list (ordered as requested)
            $barangays = [
                'Aplaya','Balabag','San Jose (Balutakay)','Binaton','Cogon','Colorado','Dawis','Dulangan','Goma','Igpit','Kiagot','Lungag','Mahayahay','Matti','Kapatagan (Rizal)','Ruparan','San Agustin','San Miguel (Odaca)','San Roque','Sinawilan','Soong','Tiguman','Tres De Mayo','Zone 1 (Poblacion)','Zone 2 (Poblacion)','Zone 3 (Poblacion)'
            ];

            // We assume schema: animal_info linked to new_survey, which links to barangay_info
            // Count unvaccinated dogs/cats per barangay (case-insensitive)
            $rows = \DB::table('animal_info')
                ->join('new_survey', 'animal_info.new_survey_id', '=', 'new_survey.id')
                ->join('barangay_info', 'new_survey.barangay_info_id', '=', 'barangay_info.id')
                ->selectRaw("barangay_info.barangay_name as barangay, SUM(COALESCE(animal_info.quantity,1)) as total")
                ->whereIn(\DB::raw('LOWER(TRIM(animal_info.type))'), ['dog','cat'])
                ->where(function($q){
                    // Consider unvaccinated: vaccination_status = 'unvaccinated' or NULL/empty
                    $q->whereRaw("LOWER(COALESCE(TRIM(animal_info.vaccination_status), '')) IN ('unvaccinated','not vaccinated','no')")
                      ->orWhereNull('animal_info.vaccination_status')
                      ->orWhereRaw("TRIM(animal_info.vaccination_status) = ''");
                })
                ->groupBy('barangay_info.barangay_name')
                ->get();

            $map = [];
            foreach ($rows as $r) {
                $map[$r->barangay] = (int) $r->total;
            }

            // Normalize to full barangay list order and fill zeros
            $data = [];
            foreach ($barangays as $b) {
                $data[] = [
                    'barangay' => $b,
                    'unvaccinated' => isset($map[$b]) ? $map[$b] : 0,
                ];
            }

            return response()->json($data);
        } catch (\Exception $e) {
            \Log::error('Unvaccinated per Barangay Error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load analytics'], 500);
        }
    }
} 