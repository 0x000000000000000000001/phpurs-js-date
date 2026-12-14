<?php
declare(strict_types=1);

namespace Test\Main;

function myDate(): object
{
    if (\class_exists(\Data\JSDate\Ffi\PursJSDate::class)) {
        return new \Data\JSDate\Ffi\PursJSDate(\microtime(true) * 1000.0);
    }
    return new \Data\JSDate\PursJSDate(\microtime(true) * 1000.0);
}
