<?php
declare(strict_types = 1);
namespace Alddesign\EzMvc\App\Orm;

use stdClass;

class OrmTransformJson implements IOrmTransformation
{
    private bool $assoc;

    /**
     * This Transformation is usefull for properties like array or object which contain simple datatypes (string, int,...)
     * 
     * @param bool $assoc Param for json decoding. 
     * If `TRUE` json will be decoded to an associative array, otherwise to an object of type `stdClass`.
     */
    public function __construct(bool $assoc = true)
    {
        $this->assoc = $assoc;
    }

    public function load($value, OrmObject $obj, array $rec) : mixed
    {
        if($value === '' || $value === null || !is_string($value))
        {
            return $this->assoc ? [] : new stdClass();
        }
        else
        {
            return json_decode($value, $this->assoc);
        }
    }

    public function save($value, OrmObject $obj) : mixed
    {
        if(!is_object($value) && !is_array($value))
        {
            return '{}';
        }
        else
        {
            return json_encode($value);
        }
    }
}