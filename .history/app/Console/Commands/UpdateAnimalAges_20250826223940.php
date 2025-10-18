<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AnimalInfo;
use Carbon\Carbon;

class UpdateAnimalAges extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'animals:update-ages';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update animal ages in the database based on current date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting animal age update...');
        
        $animals = AnimalInfo::with('newSurvey')->get();
        $updatedCount = 0;
        
        foreach ($animals as $animal) {
            $originalAge = $animal->age;
            $newAge = $this->calculateCurrentAge($animal);
            
            if ($newAge !== $originalAge && $newAge !== 'N/A') {
                // Use forceFill to avoid undefined property warnings and bypass mass-assignment restrictions
                $animal->forceFill(['age' => $newAge])->save();
                $updatedCount++;
                
                $this->line("Updated animal ID {$animal->id}: {$originalAge} → {$newAge}");
            }
        }
        
        $this->info("Completed! Updated {$updatedCount} animals out of {$animals->count()} total animals.");
    }
    
    private function calculateCurrentAge($animal)
    {
        if ($animal->birthdate) {
            $birth = Carbon::parse($animal->birthdate);
            // TEMPORARY: Test with future date
            $now = Carbon::now(); // Change this to test different dates
            // $now = Carbon::now(); // Uncomment this when done testing
            
            $years = $birth->diffInYears($now);
            $months = $birth->diffInMonths($now) % 12;
            $weeks = $birth->diffInWeeks($now) % 4;
            
            // Auto-convert weeks to months if >= 5 weeks
            if ($weeks >= 5) {
                $months += 1;
                $weeks = 0;
            }
            
            // Auto-convert months to years if >= 12 months
            if ($months >= 12) {
                $years += 1;
                $months = 0;
            }
            
            if ($years > 0) {
                return $years . ' year' . ($years > 1 ? 's' : '');
            } elseif ($months > 0) {
                return $months . ' month' . ($months > 1 ? 's' : '');
            } elseif ($weeks > 0) {
                return $weeks . ' week' . ($weeks > 1 ? 's' : '');
            } else {
                return 'Less than a week';
            }
        } elseif ($animal->age && $animal->newSurvey && $animal->newSurvey->created_at) {
            // Parse age string (e.g., '1 years', '6 months', '3 weeks')
            if (preg_match('/^(\\d+)\\s*(years?|months?|weeks?)$/i', trim($animal->age), $matches)) {
                $ageValue = (int)$matches[1];
                $ageUnit = strtolower($matches[2]);
                $surveyDate = $animal->newSurvey->created_at;
                // TEMPORARY: Test with future date
                $now = Carbon::now(); // Change this to test different dates
                // $now = Carbon::now(); // Uncomment this when done testing
                
                if ($ageUnit === 'year' || $ageUnit === 'years') {
                    $displayAge = $ageValue + Carbon::parse($surveyDate)->diffInYears($now);
                    return $displayAge . ' year' . ($displayAge > 1 ? 's' : '');
                } elseif ($ageUnit === 'month' || $ageUnit === 'months') {
                    $displayAge = $ageValue + Carbon::parse($surveyDate)->diffInMonths($now);
                    
                    // Auto-convert months to years if >= 12 months
                    if ($displayAge >= 12) {
                        $years = floor($displayAge / 12);
                        return $years . ' year' . ($years > 1 ? 's' : '');
                    }
                    
                    return $displayAge . ' month' . ($displayAge > 1 ? 's' : '');
                } elseif ($ageUnit === 'week' || $ageUnit === 'weeks') {
                    $displayAge = $ageValue + Carbon::parse($surveyDate)->diffInWeeks($now);
                    
                    // Auto-convert weeks to months if >= 5 weeks
                    if ($displayAge >= 5) {
                        $months = floor($displayAge / 4.33); // Approximate weeks to months conversion
                        
                        // If months >= 12, convert to years
                        if ($months >= 12) {
                            $years = floor($months / 12);
                            return $years . ' year' . ($years > 1 ? 's' : '');
                        }
                        
                        return $months . ' month' . ($months > 1 ? 's' : '');
                    }
                    
                    return $displayAge . ' week' . ($displayAge > 1 ? 's' : '');
                }
            }
            return $animal->age;
        }
        return 'N/A';
    }
}
