<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\SoftDeletesWithDeletedBy;

class AnimalInfo extends Model
{
    use SoftDeletesWithDeletedBy;
    protected $table = 'animal_info';
    
    protected $fillable = [
        'new_survey_id',
        'name',
        'type',
        'breed',
        'gender',
        'age',
        'quantity',
        'vaccination_status',
        'birthdate',
        'vaccination_date',
        'deleted_by'
    ];

    protected $dates = ['deleted_at'];

    public function survey()
    {
        return $this->belongsTo(NewSurvey::class, 'new_survey_id');
    }

    public function newSurvey()
    {
        return $this->belongsTo(NewSurvey::class, 'new_survey_id');
    }
} 