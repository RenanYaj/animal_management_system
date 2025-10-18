<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\SoftDeletesWithDeletedBy;

class HouseholdInfo extends Model
{
    use HasFactory, SoftDeletesWithDeletedBy;

    protected $table = 'household_info';
    
    protected $fillable = [
        'household_number',
        'household_type',
        'purok',
        'survey_date',
        'owner_signature',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    public function newSurveys()
    {
        return $this->hasMany(NewSurvey::class);
    }
} 