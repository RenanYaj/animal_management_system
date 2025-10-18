<?php

namespace App\Http\Controllers\UserController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PendingSurveyController extends Controller
{
    /**
     * Display the pending surveys page
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('user_dashboard.pending_survey');
    }

    /**
     * Get pending surveys from IndexedDB (this will be called by JavaScript)
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPendingSurveys()
    {
        // This endpoint is for getting the count or basic info
        // The actual data will be loaded from IndexedDB by JavaScript
        return response()->json(['message' => 'Use client-side IndexedDB']);
    }

    /**
     * Sync a single survey from IndexedDB to database
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sync(Request $request)
    {
        try {
            $surveyData = $request->all();
            
            // Debug: Log the received data
            Log::info('Raw survey data received:', $surveyData);
            
            // Debug: Check animal age data specifically
            if (isset($surveyData['animals']) && is_array($surveyData['animals'])) {
                Log::info('Animal age data received:');
                foreach ($surveyData['animals'] as $index => $animal) {
                    Log::info("Animal {$index} age: " . ($animal['age'] ?? 'NULL') . " (Type: " . gettype($animal['age'] ?? null) . ")");
                }
            }
            
            // Use the same approach as NewSurveyController - delegate to storeApi
            $newSurveyController = new \App\Http\Controllers\UserController\NewSurveyController();
            $result = $newSurveyController->storeApi($request);
            
            Log::info('Survey synced successfully', ['offline_id' => $surveyData['id'] ?? 'unknown']);
            
            return $result;

        } catch (\Exception $e) {
            Log::error('Error syncing survey: ' . $e->getMessage());
            Log::error('Survey data received: ' . json_encode($surveyData));
            
            return response()->json([
                'success' => false,
                'message' => 'Error syncing survey: ' . $e->getMessage()
            ], 500);
        }
    }



    /**
     * Sync multiple surveys at once
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function syncMultiple(Request $request)
    {
        try {
            $surveys = $request->input('surveys', []);
            $syncedCount = 0;
            $errors = [];

            foreach ($surveys as $surveyData) {
                try {
                    $response = $this->sync(new Request($surveyData));
                    if ($response->getData()->success) {
                        $syncedCount++;
                    } else {
                        $errors[] = [
                            'id' => $surveyData['id'] ?? 'unknown',
                            'error' => $response->getData()->message
                        ];
                    }
                } catch (\Exception $e) {
                    $errors[] = [
                        'id' => $surveyData['id'] ?? 'unknown',
                        'error' => $e->getMessage()
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Synced {$syncedCount} surveys successfully",
                'synced_count' => $syncedCount,
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            Log::error('Error syncing multiple surveys: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error syncing surveys: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a pending survey
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request)
    {
        // This will be handled by the client-side JavaScript
        return response()->json(['message' => 'Delete handled by client']);
    }
} 