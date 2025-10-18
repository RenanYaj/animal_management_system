<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\SoftDeletesWithDeletedBy;

class BarangayInfo extends Model
{
    use HasFactory, SoftDeletesWithDeletedBy;

    protected $table = 'barangay_info';
    
    protected $fillable = [
        'barangay_name',
        'zipcode',
        'city',
        'province',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    public function newSurvey()
    {
        return $this->hasOne(NewSurvey::class);
    }
} 