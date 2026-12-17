<?php

namespace Kdev203\UniversalAdmin\Observers;

use Illuminate\Database\Eloquent\Model;
use Kdev203\UniversalAdmin\Support\ActivityLogger;

class ModelActivityObserver
{
    /**
     * @param string $label           Description me dikhne wala naam (jaise "User")
     * @param string $nameAttribute   Record ko pehchanne wala column (jaise "name")
     * @param array  $hidden          Jinki value log me nahi jayegi (jaise "password")
     * @param array  $ignore          Jin columns ke change ko ignore karna hai
     */
    public function __construct(
        private string $label,
        private string $nameAttribute = 'name',
        private array $hidden = [],
        private array $ignore = ['created_at', 'updated_at', 'remember_token'],
    ) {
    }

    public function created(Model $model): void
    {
        ActivityLogger::log(
            'created',
            "{$this->label} {$this->nameOf($model)} created",
            $model,
            ['attributes' => $this->clean($model->getAttributes())]
        );
    }

    public function updated(Model $model): void
    {
        $changes = array_diff_key($model->getChanges(), array_flip($this->ignore));

        if ($changes === []) {
            return;
        }

        $old = array_intersect_key($model->getOriginal(), $changes);

        ActivityLogger::log(
            'updated',
            "{$this->label} {$this->nameOf($model)} updated",
            $model,
            ['old' => $this->clean($old), 'new' => $this->clean($changes)]
        );
    }

    public function deleted(Model $model): void
    {
        ActivityLogger::log('deleted', "{$this->label} {$this->nameOf($model)} deleted", $model);
    }

    private function nameOf(Model $model): string
    {
        return (string) ($model->{$this->nameAttribute} ?? $model->getKey());
    }

    private function clean(array $attributes): array
    {
        $attributes = array_diff_key($attributes, array_flip($this->ignore));

        foreach ($this->hidden as $key) {
            if (array_key_exists($key, $attributes)) {
                $attributes[$key] = '[hidden]';
            }
        }

        return $attributes;
    }
}