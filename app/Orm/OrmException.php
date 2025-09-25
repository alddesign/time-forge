<?php
declare(strict_types = 1);
namespace Alddesign\EzMvc\App\Orm;

use Exception;

class OrmException extends Exception
{
    public static string $prefix = 'Orm';

    public static function throw(string $msg, ...$params)
    {
        $msg = vsprintf($msg, $params);
        throw new OrmException(sprintf('[%s] %s', self::$prefix, $msg));
    }
}