<?php
declare(strict_types = 1);
namespace Alddesign\EzMvc\System;

interface IEzMvcApp
{
    /**
     * Gets called immediately before session_start() is called.
     * Here you can adjust cookie/session settings
     */
    public static function onBeforeSessionStart();

    /**
     * Gets called immediately after session_start() was called.
     */
    public static function onAfterSessionStart();

    /**
     * Gets called before checking Routes, and before the request gets validated. 
     * At this time you can add Routes to the Router. 
     * 
     * @see \Alddesign\EzMvc\System\Router The Router class also has infos about the current request
     */
    public static function onRequest();

    /**
     * Gets called after checking Routes, and before the request gets validated.
     * 
     * @see \Alddesign\EzMvc\System\Router The Router class has infos about the current request
     */
    public static function onBeforeValidate();

    /**
     * Gets called after the request url was checked against user defined routes, and after the request was validated. 
     * At this point the request is valid - it has a valid Controller and Action.
     * 
     * @see \Alddesign\EzMvc\System\Router The Router class has infos about the current request
     */
    public static function onAfterValidate();

    /**
     * Gets called after the request was handled by the respective Controller/Action.
     * 
     * @param mixed $result The return value of the Controller/Action that gets echoed afterwards (can be modifed here)
     */
    public static function onAfterRequest(&$result);
}