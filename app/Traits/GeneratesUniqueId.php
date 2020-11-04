<?php

namespace App\Traits;

trait GeneratesUniqueId
{
    public abstract function uniqueIdColumn();

    public static function bootGeneratesUniqueId()
    {
        static::creating(function ($model) {
                $model->saveUnique($model);
        });
    }

    protected function saveUnique($model)
    {
        $model->{$this->uniqueIdColumn()} = $this->generate($model);
    }

    protected function generate($model)
    {
        $key = uniqid();

        if ($model->where($this->uniqueIdColumn(), $key)->exists()) {
            return $this->generate();
        }

        return $key;
    }
}