<?php
declare(strict_types = 1);
namespace Alddesign\EzMvc\App\Orm;

interface IOrmTransformation
{
    /** 
     * Transforms a value after its loaded from the DB
     * 
     * @param mixed $value The value coming from the DB record
     * @param OrmObject $obj The object.
     * @param array $rec The whole DB record.
     * @return mixed Has to return the transformed value 
     */
    public function load($value, OrmObject $obj, array $rec) : mixed;

    /** 
     * Transforms a value before its saved to the DB
     * 
     * @param mixed $value The value coming from the DB record
     * @param OrmObject $obj The object.
     * @return mixed Has to return the transformed value 
     */
    public function save($value, OrmObject $obj) : mixed;
}