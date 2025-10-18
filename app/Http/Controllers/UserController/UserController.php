<?php

namespace App\Http\Controllers\UserController;

use App\Http\Controllers\Controller;
use App\Models\NewSurvey;
use Illuminate\Http\Request;
use Carbon\Carbon;

class UserController extends Controller
{
    // Remove the auth middleware constructor if it exists
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    public function dashboard()
    {
        // Get the actual count of surveys for the current user
        $my_surveys = NewSurvey::where('user_id', auth()->id())->count();
        
        // Keep pending surveys as dummy data for now
        $pending_surveys = 0; // Dummy data
        
        // Get the 3 most recent surveys with owner information
        $recent_activities = NewSurvey::where('user_id', auth()->id())
            ->with(['ownerInfo'])
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($survey) {
                $ownerName = $survey->ownerInfo ? 
                    trim($survey->ownerInfo->firstname . ' ' . 
                         ($survey->ownerInfo->middlename ? $survey->ownerInfo->middlename . ' ' : '') . 
                         $survey->ownerInfo->lastname . 
                         ($survey->ownerInfo->suffix ? ' ' . $survey->ownerInfo->suffix : '')) : 
                    'Unknown Owner';
                
                return [
                    'type' => 'new_survey',
                    'message' => $ownerName . ' survey submitted successfully',
                    'time' => $survey->created_at->diffForHumans()
                ];
            })
            ->toArray();
        
        $data = [
            'my_surveys' => $my_surveys,
            'pending_surveys' => $pending_surveys,
            'recent_activities' => $recent_activities
        ];

        return view('user_dashboard.user_dashboard', $data);
    }
}
