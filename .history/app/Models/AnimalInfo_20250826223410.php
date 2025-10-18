<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int|null $new_survey_id
 * @property string|null $name
 * @property string|null $type
 * @property string|null $breed
 * @property string|null $gender
 * @property string|null $age
 * @property int|null $quantity
 * @property string|null $vaccination_status
 * @property string|null $birthdate
 * @property string|null $vaccination_date
 *
 * @property-read NewSurvey|null $newSurvey
 * @mixin \Eloquent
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

    /**
     * Back-compat alias. Prefer newSurvey().
     */
    public function survey(): BelongsTo
    {
        return $this->belongsTo(NewSurvey::class, 'new_survey_id');
    }

    public function newSurvey(): BelongsTo
    {
        return $this->belongsTo(NewSurvey::class, 'new_survey_id');
    }
}