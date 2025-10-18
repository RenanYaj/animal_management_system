<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\SoftDeletesWithDeletedBy;

class Service extends Model
{
    use HasFactory, SoftDeletesWithDeletedBy;

    protected $fillable = [
        'service_name',
        'date_provided',
        'barangay', // changed from barangay_id
        'service_provider',
        'total_animals',
        'animal_type', // changed from animal_info_id
        'status',
        'description',
        'deleted_by'
    ];

    protected $casts = [
        'date_provided' => 'date'
    ];

    protected $dates = ['deleted_at'];

    public function supplies()
    {
        return $this->belongsToMany(Supply::class, 'service_supplies')
                    ->withPivot('quantity_used')
                    ->withTimestamps();
    }

    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
