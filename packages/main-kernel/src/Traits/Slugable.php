<?php

declare(strict_types=1);

namespace Tech\MainKernel\Traits;

use Str;
use InvalidArgumentException;

trait Slugable
{
    public function setSlugAttribute(?string $inputSlug, string $generateFromAttribute = 'name'): void
    {
        if ($this->slug !== null & $this->slug === $inputSlug) {
            return;
        }

        if (empty($inputSlug)) {
            if (! $this->hasAttribute($generateFromAttribute)) {
                throw new InvalidArgumentException("Slug attribute can't set.");
            }

            $inputSlug = $this->getAttribute($generateFromAttribute);
        }

        $slug = $this->strSlug($inputSlug);

        $latest = static::whereRaw("slug ~ '^{$slug}(-[0-9]+)?$'")
            ->latest('id')
            ->value('slug');

        if ($latest) {
            $pieces = explode('-', $latest);
            $number = (int) end($pieces);
            $slug .= '-'.($number + 1);
        }

        $this->attributes['slug'] = $slug;
    }

    protected function strSlug(string $inputSlug): string
    {
        if (defined('self::SAVE_SLUG_CASE') && (self::SAVE_SLUG_CASE === true)) {
            $title = str_replace([' ', "\t", "\n", "\r"], '_', $inputSlug);
            $title = str_replace('__', '_', $inputSlug);

            return mb_trim($inputSlug);
        }

        return Str::slug($inputSlug);
    }
}
