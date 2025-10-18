<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
/**
 * @property int $id
 * @property string $name
 * @property string $age
 */
class AnimalInfo extends Model
{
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
    ];

    public function survey()
    {
        return $this->belongsTo(NewSurvey::class, 'new_survey_id');
    }

    public function newSurvey()
    {
        return $this->belongsTo(NewSurvey::class, 'new_survey_id');
    }
} 