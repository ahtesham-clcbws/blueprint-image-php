<?php

namespace Ahtesham\BlueprintImage\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Ahtesham\BlueprintImage\BlueprintImage
 */
class BlueprintImage extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'blueprint-image';
    }
}
