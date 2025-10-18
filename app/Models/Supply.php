<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\SoftDeletesWithDeletedBy;

class Supply extends Model
{
    use HasFactory, SoftDeletesWithDeletedBy;

    protected $fillable = [
        'name',
        'description',
        'category_id',
        'supplier_id',
        'quantity',
        'unit',
        'expiration_date',
        'deleted_by'
    ];

    protected $casts = [
        'expiration_date' => 'date'
    ];

    protected $dates = ['deleted_at'];

    // 👇 This will make stock_level automatically available
    protected $appends = ['stock_level'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    // Accessor for stock_level
    public function getStockLevelAttribute()
    {
        if ($this->quantity < 50) {
            return 'Low';
        } elseif ($this->quantity <= 70) {
            return 'Medium';
        }
        return 'Excellent';
    }
}
