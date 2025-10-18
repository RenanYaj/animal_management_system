<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AnimalInfo;
use Carbon\Carbon;

class UpdateVaccinationStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'animals:update-vaccination';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update vaccination status: change vaccinated animals to unvaccinated after 1 year';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting vaccination status update...');
        
        $animals = AnimalInfo::where('vaccination_status', 'Vaccinated')
                            ->whereNotNull('vaccination_date')
                            ->get();
        
        $updatedCount = 0;
        $today = Carbon::now();
        
        foreach ($animals as $animal) {
            $vaccinationDate = Carbon::parse($animal->vaccination_date);
            $daysSinceVaccination = $vaccinationDate->diffInDays($today);
            
            // Check if more than 1 year (365 days) has passed
            if ($daysSinceVaccination >= 365) {
                $originalStatus = $animal->vaccination_status;
                $animal->vaccination_status = 'Unvaccinated';
                $animal->save();
                $updatedCount++;
                
                $this->line("Updated animal ID {$animal->id}: {$originalStatus} → Unvaccinated (vaccinated {$daysSinceVaccination} days ago)");
            } else {
                $remainingDays = 365 - $daysSinceVaccination;
                $this->line("Animal ID {$animal->id}: Still vaccinated for {$remainingDays} more days");
            }
        }
        
        $this->info("Completed! Updated {$updatedCount} animals out of {$animals->count()} vaccinated animals.");
        
        if ($updatedCount > 0) {
            $this->info("Animals that were vaccinated more than 1 year ago have been marked as Unvaccinated.");
        } else {
            $this->info("No animals needed vaccination status updates.");
        }
    }
}
