<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\SoftDeletesWithDeletedBy;

class OwnerInfo extends Model
{
    use SoftDeletesWithDeletedBy;
    protected $table = 'owner_info';
    
    protected $fillable = [
        'firstname',
        'middlename',
        'lastname',
        'suffix',
        'contact_number',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    public function survey()
    {
        return $this->hasOne(NewSurvey::class);
    }
} 