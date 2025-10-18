<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\SoftDeletesWithDeletedBy;

class NewSurvey extends Model
{
    use SoftDeletesWithDeletedBy;
    protected $table = 'new_survey';
    
    protected $fillable = [
        'barangay_info_id',
        'owner_info_id',
        'household_info_id',
        'animal_info_id',
        'user_id',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    public function barangayInfo()
    {
        return $this->belongsTo(BarangayInfo::class);
    }

    public function ownerInfo()
    {
        return $this->belongsTo(OwnerInfo::class);
    }

    public function householdInfo()
    {
        return $this->belongsTo(HouseholdInfo::class);
    }

    public function animalInfo()
    {
        return $this->hasMany(AnimalInfo::class);
    }

    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
} 