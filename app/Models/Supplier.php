<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\SoftDeletesWithDeletedBy;

class Supplier extends Model
{
    use HasFactory, SoftDeletesWithDeletedBy;

    protected $fillable = [
        'company_name',
        'contact_person',
        'phone',
        'email',
        'address',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
} 