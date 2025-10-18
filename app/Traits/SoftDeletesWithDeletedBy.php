<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

trait SoftDeletesWithDeletedBy
{
    use SoftDeletes;

    /**
     * Boot the soft deleting trait for a model.
     *
     * @return void
     */
    public static function bootSoftDeletes()
    {
        static::addGlobalScope(new \Illuminate\Database\Eloquent\SoftDeletingScope);
        
        static::deleting(function ($model) {
            if (! $model->isForceDeleting()) {
                $model->{$model->getDeletedByColumn()} = auth()->id();
                $model->{$model->getDeletedAtColumn()} = $model->freshTimestamp();
                $model->save();
                return false;
            }
        });
    }

    /**
     * Get the name of the "deleted by" column.
     *
     * @return string
     */
    public function getDeletedByColumn()
    {
        return defined('static::DELETED_BY') ? static::DELETED_BY : 'deleted_by';
    }

    /**
     * Get the fully qualified "deleted by" column.
     *
     * @return string
     */
    public function getQualifiedDeletedByColumn()
    {
        return $this->qualifyColumn($this->getDeletedByColumn());
    }
}
