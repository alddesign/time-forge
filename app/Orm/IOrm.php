<?php
declare(strict_types = 1);
namespace Alddesign\EzMvc\App\Orm;

interface IOrm
{
    /**
     * Has to return the information needed to init the ORM Object.
     * No other ORM related code should be put inside this method.
     * 
     * @return OrmSettings
     */
    public static function ormSettings() : OrmSettings;

    /**
     * In this method allows to register event handler defined in the OrmObject class
     */
    public function ormEvents();
}