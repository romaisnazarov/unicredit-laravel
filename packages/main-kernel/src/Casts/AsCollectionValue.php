<?php

declare(strict_types=1);

namespace Tech\MainKernel\Casts;

use Illuminate\Contracts\Database\Eloquent\Castable;

/**
 * @template TObject of object
 */
final class AsCollectionValue implements Castable
{
    /**
     * @param array{0: class-string<TObject>} $arguments
     * @return ValueObjectCollectionCastAttribute<TObject>
     */
    public static function castUsing(array $arguments): ValueObjectCollectionCastAttribute
    {
        return new ValueObjectCollectionCastAttribute($arguments[0]);
    }
}
