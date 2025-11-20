<?php

namespace App\Observers;

class ActivityObserver
{
    /**
     * Handle the Product "created" event.
     */
    public function created($model): void
    {
        $model->recordActivity('created');
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated($model): void
    {
        $changes = $model->getChanges();
        unset($changes['updated_at']);

        if (!empty($changes)) {
            $model->recordActivity('updated', $changes);
        }
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted($model): void
    {
        $model->recordActivity('deleted');
    }
}
