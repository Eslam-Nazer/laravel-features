<?php

namespace Modules\Cart\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait SafeRelationLoad
{
    protected static function bootSafeRelationLoad()
    {
        Builder::macro('withSafe', function (array $relations): Builder {
            $model = $this->getModel();

            $safe = collect($relations)->filter(static function ($relation) use ($model) {
                return method_exists($model, $relation);
            })->all();

            return $this->with($safe);
        });

        Builder::macro('loadSafe', function (array $relations): Model {
            $model = $this->getModel();
            $safe = collect($relations)->filter(static function ($relation) use ($model) {
                return $this->checkLoadRelation($relation, $model);
            })->all();

            return $model->load($safe);
        });
    }

    protected function checkLoadRelation($relation, $model): bool
    {
        return method_exists($model, $relation) && class_exists(get_class($this->{$relation}()->getRelated())) && get_class($this->{$relation}()->getRelated()) instanceof Model;
    }
}
