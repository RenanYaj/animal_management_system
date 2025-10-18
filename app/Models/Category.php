<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\SoftDeletesWithDeletedBy;

class Category extends Model
{
    use HasFactory, SoftDeletesWithDeletedBy;

    protected $fillable = [
        'category_name',
        'description',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            $category->category_name = ucfirst($category->category_name);
        });

        static::updating(function ($category) {
            $category->category_name = ucfirst($category->category_name);
        });
    }

    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
