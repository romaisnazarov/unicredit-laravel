<?php

declare(strict_types=1);

namespace Tech\MainKernel\Traits;

use Illuminate\Database\Eloquent\Model;

trait Translatable
{
    protected static function boot(): void
    {
        parent::boot();
        parent::creating(static function (Model $model): void {
            if (!$model->hasAttribute('locale') || $model->getAttribute('locale') === null) {
                $model->setAttribute('locale', config('app.locale'));
            }
        });
    }

    public function getAdminTitleOrDefaultAttribute(): string
    {
        return $this->attributes['admin_title'] ?? $this->attributes['title'];
    }
}
