<?php
declare(strict_types = 1);
namespace Alddesign\EzMvc\App;

use Alddesign\EzMvc\System\Helper;
use Alddesign\EzMvc\System\IApp;
use Alddesign\EzMvc\System\IEzMvcApp;
use Alddesign\EzMvc\System\Route;
use Alddesign\EzMvc\System\Router;


abstract class App implements IEzMvcApp
{

    public static function onBeforeSessionStart()
    {
        
    }

    public static function onAfterSessionStart()
    {
    
    }

    public static function onRequest()
    {

    }

    public static function onBeforeValidate()
    {
        
    }

    public static function onAfterValidate()
    {
        /** Shorthand for htmlspecialchars() */
        function h($v){ return htmlspecialchars(strval($v)); }
        /** Shorthand for Helper::url() */
        function u($v){ return Helper::url(strval($v)); }
        /** Shorthand for htmlspecialchars(Helper::url()) */
        function hu($v) { return htmlspecialchars(Helper::url(strval($v))); }
    }

    public static function onAfterRequest(&$result)
    {
        
    }
}