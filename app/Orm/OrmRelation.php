<?php

declare(strict_types=1);

namespace Alddesign\EzMvc\App\Orm;


class OrmRelation
{
    public readonly string $name;
    public readonly string $relatedClass;
    /** @var Array<string,string> */
    public readonly array $relation;
    public readonly bool $many;

    /**
     * Defines a relation between this `OrmObject` and another `OrmObject` and therefor table.
     * This allows to autmatically load properties which have a type that extends `OrmObject` as well,
     * 
     * @param string $name Name of the property of this object. 
     * **Note:** This property should not be included in `$columns` of the `OrmSettings` as it is an object, and not a DB column.
     * @param string $relatedClass Name of the related class
     * @param Array<string,string> $relation Key/value array which describes the realtion between both objects/tables. 
     * The key is the propertyname of this object, the value the propertyname of the realted object.
     * Example: ```['id' => 'itemId',...]```
     * @param bool $many Set to `false` if you expect exactly one realted object. 
     * Set to `true` if you expect multiple realted objects (1 to N). In this case the property behind `$name` should be an array.
     */
    public function __construct(string $name, string $relatedClass, array $relation, bool $many = false)
    {
        $this->name = $name;
        $this->relatedClass = $relatedClass;
        $this->relation = $relation;
        $this->many = $many;
    }
}
