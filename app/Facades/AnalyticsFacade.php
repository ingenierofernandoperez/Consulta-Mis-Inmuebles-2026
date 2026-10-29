<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class AnalyticsFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \Spatie\Analytics\Analytics::class;
    }
}
