<?php

use App\Http\Controllers\Login\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController\UserController;
use App\Http\Controllers\Admin\AddUserController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\UserController\NewSurveyController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AnimalController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SupplyController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\AdminArchiveController;
use App\Http\Controllers\UserController\PendingSurveyController;
use App\Http\Controllers\UserController\MySurveyController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\PasswordResetRequestController;
use Illuminate\Support\Facades\Log;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route to serve profile pictures
Route::get('/storage/profile_pictures/{filename}', function ($filename) {
    $path = storage_path('app/public/profile_pictures/' . $filename);
    
    if (!file_exists($path)) {
        abort(404);
    }
    
    $file = file_get_contents($path);
    $type = mime_content_type($path);
    
    return response($file, 200)->header('Content-Type', $type);
})->where('filename', '.*');

// Login Routes
Route::get('/', function() {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    }
    // Render login view at root without changing the URL
    session()->regenerateToken();
    return view('login.login');
})->name('home');

Route::get('/login', function() {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    }
    // Regenerate CSRF token to ensure it's fresh
    session()->regenerateToken();
    return view('login.login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Forgot Password Routes
Route::post('/forgot-password', [App\Http\Controllers\ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [App\Http\Controllers\ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/reset-password', [App\Http\Controllers\ForgotPasswordController::class, 'resetPassword'])->name('password.reset');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/add-user', [AddUserController::class, 'create'])->name('admin.users.create');
        Route::post('/add-user', [AddUserController::class, 'store'])->name('admin.users.store');
        Route::put('/users/{user}', [AddUserController::class, 'update'])->name('admin.users.update');
        Route::delete('/users/{user}', [AddUserController::class, 'destroy'])->name('admin.users.destroy');
        Route::get('/inventory', [InventoryController::class, 'index'])->name('admin.inventory');
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('admin.analytics');
        Route::get('/analytics/animal-population', [AnalyticsController::class, 'getAnimalPopulationByBarangay'])->name('admin.analytics.animal-population');
        Route::get('/analytics/population-growth', [AnalyticsController::class, 'getPopulationGrowth'])->name('admin.analytics.population-growth');
        Route::get('/animals', [AnimalController::class, 'index'])->name('admin.animals');
        Route::get('/animals/download', [AnimalController::class, 'downloadCsv'])->name('admin.animals.downloadcsv');
        Route::get('/services', [ServiceController::class, 'index'])->name('admin.services');
        Route::post('/services', [ServiceController::class, 'store'])->name('admin.services.store');
        Route::get('/services/calendar', [DashboardController::class, 'getServicesCalendar'])->name('admin.services.calendar');

    // Unvaccinated pet animals per barangay (dogs & cats)
    Route::get('/analytics/unvaccinated-per-barangay', [\App\Http\Controllers\Admin\DashboardController::class, 'getUnvaccinatedPerBarangay'])
        ->name('admin.analytics.unvaccinated_per_barangay');
        Route::get('/services/{service}', [ServiceController::class, 'show'])->name('admin.services.show');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('admin.services.update');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');
        Route::get('/category', [CategoryController::class, 'index'])->name('admin.category.index');
        Route::post('/category', [CategoryController::class, 'store'])->name('admin.category.store');
        Route::put('/category/{category}', [CategoryController::class, 'update'])->name('admin.category.update');
        Route::delete('/category/{category}', [CategoryController::class, 'destroy'])->name('admin.category.destroy');
        Route::get('/category/create', [CategoryController::class, 'create'])->name('admin.category.create');
        Route::get('/supply', [SupplyController::class, 'index'])->name('admin.supply.index');
        Route::get('/supply/create', [SupplyController::class, 'create'])->name('admin.supply.create');
        Route::get('/supplier', [SupplierController::class, 'index'])->name('admin.supplier.index');
        Route::post('/supplier', [SupplierController::class, 'store'])->name('admin.supplier.store');
        Route::put('/supplier/{id}', [SupplierController::class, 'update'])->name('admin.supplier.update');
        Route::delete('/supplier/{id}', [SupplierController::class, 'destroy'])->name('admin.supplier.destroy');
        
        
        // Reports Routes
        Route::get('/reports', [ReportsController::class, 'index'])->name('admin.reports.index');
        Route::post('/reports/generate', [ReportsController::class, 'generate'])->name('admin.reports.generate');
        Route::get('/reports/download/{id}', [ReportsController::class, 'download'])->name('admin.reports.download');
        Route::get('/reports/view/{id}', [ReportsController::class, 'view'])->name('admin.reports.view');
        Route::get('/reports/unvaccinated', [ReportsController::class, 'unvaccinated'])->name('admin.reports.unvaccinated');
        Route::get('/reports/registered-animals', [ReportsController::class, 'registeredAnimals'])->name('admin.reports.registeredAnimals');
        Route::get('/reports/category-animals', [ReportsController::class, 'categoryAnimals'])->name('admin.reports.categoryAnimals');
        Route::get('/reports/barangay-services', [\App\Http\Controllers\Admin\ReportsController::class, 'barangayServicesReport'])->name('admin.reports.barangayServices');

        // Decision Support Route
        Route::get('/decision-support', [\App\Http\Controllers\Admin\DecisionSupportController::class, 'index'])->name('admin.decision_support');
        Route::get('/decision-support/owner-details/{ownerId}', [\App\Http\Controllers\Admin\DecisionSupportController::class, 'getOwnerDetails'])->name('admin.decision_support.owner_details');

        // CSV Report Routes
        Route::get('/reports/unvaccinated-csv', [\App\Http\Controllers\Admin\ReportsController::class, 'downloadUnvaccinatedCsv']);
        Route::get('/reports/registration-csv', [\App\Http\Controllers\Admin\ReportsController::class, 'downloadRegistrationCsv']);
        Route::get('/reports/category-csv', [\App\Http\Controllers\Admin\ReportsController::class, 'downloadCategoryCsv']);
        Route::get('/reports/barangay-services-csv', [\App\Http\Controllers\Admin\ReportsController::class, 'downloadBarangayServicesCsv']);

        // PDF Report Routes
        Route::get('/reports/unvaccinated-pdf', [\App\Http\Controllers\Admin\ReportsController::class, 'downloadUnvaccinatedPdf']);
        Route::get('/reports/registration-pdf', [\App\Http\Controllers\Admin\ReportsController::class, 'downloadRegistrationPdf']);
        Route::get('/reports/category-pdf', [\App\Http\Controllers\Admin\ReportsController::class, 'downloadCategoryPdf']);
        Route::get('/reports/barangay-services-pdf', [\App\Http\Controllers\Admin\ReportsController::class, 'downloadBarangayServicesPdf']);

        // Pet Animals Blade Route
        Route::get('/petanimals', function() {
            return view('admin_dashboard.Petanimals');
        })->name('admin.petanimals');
        Route::get('/petanimals/{barangay}', [AnimalController::class, 'petAnimalsByBarangay'])->name('admin.petanimals.barangay');
        Route::get('/petanimals/{barangay}/download', [AnimalController::class, 'downloadPetAnimalsCsv'])->name('admin.petanimals.downloadcsv');
        Route::get('/animals/{animal}/edit', [AnimalController::class, 'edit'])->name('admin.animals.edit');
        Route::put('/animals/{animal}', [AnimalController::class, 'update'])->name('admin.animals.update');
        Route::delete('/animals/{animal}', [AnimalController::class, 'destroy'])->name('admin.animals.destroy');
        Route::get('/surveys/{survey}/edit', [AnimalController::class, 'editSurvey'])->name('admin.surveys.edit');
        Route::put('/surveys/{survey}', [AnimalController::class, 'updateSurvey'])->name('admin.surveys.update');
        Route::delete('/surveys/{survey}', [AnimalController::class, 'destroySurvey'])->name('admin.surveys.destroy');

        // Livestock Blade Route
        Route::get('/livestock', function() {
            return view('admin_dashboard.Livestock');
        })->name('admin.livestock');
        Route::get('/livestock/{barangay}', [AnimalController::class, 'livestockByBarangay'])->name('admin.livestock.barangay');
        Route::get('/livestock/{barangay}/download', [AnimalController::class, 'downloadLivestockCsv'])->name('admin.livestock.downloadcsv');

        // Poultry Blade Route
        Route::get('/poultry', function() {
            return view('admin_dashboard.Poultry');
        })->name('admin.poultry');
        Route::get('/poultry/{barangay}', [AnimalController::class, 'poultryByBarangay'])->name('admin.poultry.barangay');
        Route::get('/poultry/{barangay}/download', [AnimalController::class, 'downloadPoultryCsv'])->name('admin.poultry.downloadcsv');

        // Supply Management Routes
        Route::get('/supply', [SupplyController::class, 'index'])->name('admin.supply.index');
        Route::post('/supply', [SupplyController::class, 'store'])->name('admin.supply.store');
        Route::put('/supply/{id}', [SupplyController::class, 'update'])->name('admin.supply.update');
        Route::delete('/supply/{id}', [SupplyController::class, 'destroy'])->name('admin.supply.destroy');
        // Expiring supplies notifications endpoint
        Route::get('/supply/expiring-alerts', [SupplyController::class, 'expiringAlerts'])->name('admin.supply.expiring_alerts');
        // Recent activities notifications endpoint
        Route::get('/recent-activities', [DashboardController::class, 'getRecentActivities'])->name('admin.recent_activities');
        
        // Admin Archive Routes
        Route::get('/archive', [AdminArchiveController::class, 'index'])->name('admin.archive');
        Route::post('/archive/{id}/restore', [AdminArchiveController::class, 'restore'])->name('admin.archive.restore');
        Route::delete('/archive/{id}', [AdminArchiveController::class, 'forceDelete'])->name('admin.archive.forceDelete');
        Route::get('/archive/{id}', [AdminArchiveController::class, 'show'])->name('admin.archive.show');
        
        // Others Blade Route
        Route::get('/others', function() {
            return view('admin_dashboard.others');
        })->name('admin.others');
        Route::get('/others/{barangay}', [AnimalController::class, 'othersByBarangay'])->name('admin.others.barangay');
        Route::get('/others/{barangay}/download', [AnimalController::class, 'downloadOthersCsv'])->name('admin.others.downloadcsv');
    });

    // User Routes
    Route::middleware(['role:user'])->prefix('user')->group(function () {
        Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
        
        // Survey Routes
        Route::get('/new-survey', [NewSurveyController::class, 'index'])->name('survey.create');
        Route::post('/survey/submit', [NewSurveyController::class, 'store'])->name('survey.store');
        Route::post('/survey/test', function() {
            Log::info('Test route hit');
            return response()->json(['message' => 'Test route working']);
        })->name('survey.test');
        
        // My Survey Routes
        Route::get('/my-surveys', [MySurveyController::class, 'index'])->name('user.mysurvey');
        Route::get('/my-surveys/{id}/edit', [MySurveyController::class, 'edit'])->name('user.survey.edit');
        Route::put('/my-surveys/{id}', [MySurveyController::class, 'update'])->name('user.survey.update');
        Route::delete('/my-surveys/{id}', [MySurveyController::class, 'destroy'])->name('user.survey.destroy');
        // Archive Routes
        Route::get('/archive', [MySurveyController::class, 'archiveIndex'])->name('user.archive.index');
        Route::get('/archive/{id}', [MySurveyController::class, 'archiveShow'])->name('user.archive.show');
        Route::post('/archive/{id}/restore', [MySurveyController::class, 'restore'])->name('user.archive.restore');
        Route::delete('/archive/{id}', [MySurveyController::class, 'forceDelete'])->name('user.archive.forceDelete');
        
        Route::get('/pending-survey', [PendingSurveyController::class, 'index'])->name('pending.survey');
        Route::get('/pending-survey/data', [PendingSurveyController::class, 'getPendingSurveys'])->name('pending.data');
        Route::post('/pending-survey/sync', [PendingSurveyController::class, 'sync'])->name('pending.sync');
        Route::post('/pending-survey/sync-multiple', [PendingSurveyController::class, 'syncMultiple'])->name('pending.sync.multiple');
        Route::delete('/pending-survey/{id}', [PendingSurveyController::class, 'destroy'])->name('pending.destroy');
        
        // User Report Routes
        Route::get('/reports', [App\Http\Controllers\UserController\UserReportController::class, 'index'])->name('user.reports');
        Route::get('/reports/{id}', [App\Http\Controllers\UserController\UserReportController::class, 'view'])->name('user.reports.view');
        Route::get('/reports/{id}/download', [App\Http\Controllers\UserController\UserReportController::class, 'download'])->name('user.reports.download');

    });
});

// Password Reset Request Routes
Route::post('/password-reset-request', [PasswordResetRequestController::class, 'store'])->name('password.reset.request');
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/password-reset-requests', [PasswordResetRequestController::class, 'getPendingRequests'])->name('admin.password.reset.requests');
    Route::post('/password-reset-request/{id}/process', [PasswordResetRequestController::class, 'processRequest'])->name('admin.password.reset.process');
});

// Service Worker Unregister Route
Route::get('/unregister-sw', function() {
    return response()->json(['message' => 'Service worker unregister endpoint']);
})->name('unregister.sw');

// Add this route for AJAX analytics data
Route::get('/admin/analytics/animal-population-barangay', [AnalyticsController::class, 'getAnimalPopulationByBarangayPeriod'])->name('admin.analytics.animal_population_barangay');
Route::get('/admin/analytics/total-animal-population', [AnalyticsController::class, 'getTotalAnimalPopulationByPeriod'])->name('admin.analytics.total_animal_population');
Route::get('/admin/analytics/vaccination-coverage', [AnalyticsController::class, 'getVaccinationCoverageRates'])->name('admin.analytics.vaccination_coverage');
Route::get('/admin/analytics/service-needs-distribution', [AnalyticsController::class, 'getServiceNeedsDistribution'])->name('admin.analytics.service_needs_distribution');
Route::get('/admin/analytics/supply-usage-trends', [\App\Http\Controllers\Admin\AnalyticsController::class, 'getSupplyUsageTrends'])->name('admin.analytics.supply_usage_trends');
Route::get('/admin/analytics/supply-usage-percentage', [\App\Http\Controllers\Admin\AnalyticsController::class, 'getSupplyUsagePercentage'])->name('admin.analytics.supply_usage_percentage');



