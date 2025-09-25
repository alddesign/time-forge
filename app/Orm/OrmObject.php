<?php
declare(strict_types = 1);

namespace Alddesign\EzMvc\App\Orm;

use Error;
use Exception;
use PDO;
use ReflectionProperty;

abstract class OrmObject implements IOrm
{
    #region Properties
    private bool $initDone = false;

    /** @var PDO $pdo */
    private PDO $pdo;

    /** @var string Name of the DB Table this object represents */
    private string $table;

    /** @var string[] Names of all object properties which are actual DB Table columns */
    private array $columns;

    /** @var string[] Object property datatypes: `'name' => 'datatype'` */
    private array $datatypes;

    /** @var string[] Names of all object properties which form the DB Table Primary key  */
    private array $pkColumns;

    /** @var bool Specifies if the (only one in this case) pk column is an AUTO_INCREMENT */
    private bool $autoIncrement;

    /**
     * Registers an Event Handler that fires before an object is saved to the DB and before `ormOnSaveProperty`.
     * In this callback changes to the objects properties can still be made, they will be saved to the DB
     * 
     * @param callable $callback
     * The callback function accepts no args.
     */
    public function ormOnBeforeSave(callable $callback){ $this->onBeforeSave = $callback; }
    private $onBeforeSave = false;
    
    /**
     * Registers and Event Handler that fires when an object property´s value is saved into a DB record column.
     * This callback allows to override the default behavior `$dbRecord['name'] = $obj->name`.  
     * This is usefull when dealing with datatypes that cannot be stored in a DB, like arrays.  
     * **Note:** In this callback no changes to object properties should be made!
     * 
     * @param callable $callback
     * The callback function **has to return a value** that is saved in the DB column, and accepts following args:
     * - `$name (string)` The name of the DB field / object property
     * - `$value (mixed)` The current value of the object property
     */
    public function ormOnSaveProperty(callable $callback){ $this->onSaveProperty = $callback; }
    private $onSaveProperty = false;

    /**
     * Registers and Event Handler that fires when DB record column´s value is loaded into an objects property.
     * This overrides the default behavior: `$obj->prop = $dbRec["field"]`.
     * 
     * @param callable $callback 
     * The callback function **has to return the value** that is loaded into the object property, and accepts following args:  
     * - `$name (string)` The name of the DB field / object property
     * - `$value (mixed)` The value for this field that comes from the DB
     * - `$rec (array)` The whole record (row) from the DB
     */
    public function ormOnLoadProperty(callable $callback){ $this->onLoadProperty = $callback; }
    private $onLoadProperty = false;

    /**
     * Registers and Event Handler that fires when DB record column´s value it transformed.
     * This fires before `ormOnLoadProperty`.
     * 
     * @param callable $callback 
     * The callback function **has to return the value** that is loaded into the object property, and accepts following args:
     * - `$name (string)` The name of the DB field / object property
     * - `$value (mixed)` The value for this field that comes from the DB and has already been transformend
     * - `$valueBefore (mixed)` The value for this field that comes from the DB and has not been transformed
     * - `$trans (IOrmTransformation)` The transformation object
     * - `$rec (array)` The whole record (row) from the DB
     */
    ### public function ormOnLoadPropertyTransformation(callable $callback){ $this->onLoadPropertyTransformation = $callback; }
    ### private $onLoadPropertyTransformation = false;

    /**
     * Registers an Event Handler that fires when a DB record was fetched but before it is loaded into an object.
     * 
     * @param callable $callback
     * The callback function accepts following args:
     * - `$rec (array)` The whole record (row) from the DB
     * - `$where (array)` The WHERE condition used to load the record form the DB
     */
    public function ormOnBeforeLoad(callable $callback){ $this->onBeforeLoad = $callback; }
    private $onBeforeLoad = false;

    /**
     * Registers an Event Handler that fires when a DB record was fetched and was loaded into an object.
     * 
     * @param callable $callback
     * The callback function accepts following args:
     * - `$rec (array)` The whole record (row) from the DB
     * - `$old (array)` The previous values of the object properties as key/value array
     * - `$where (array)` The WHERE condition used to load the record form the DB
     */
    public function ormOnAfterLoad(callable $callback){ $this->onAfterLoad = $callback; }
    /** @var callable */
    private $onAfterLoad = false;

    /** @var OrmRelation[] */
    private array $relations = [];

    /** @var array<string,IOrmTransformation> */
    private array $transformations = [];
    #endregion

    protected function ormInit()
    {
        if($this->initDone)
        {
            return;
        }

        $ormSettings = $this::ormSettings();
        $this->pdo = $ormSettings->pdo;
        $this->table = $ormSettings->table;
        $this->columns = $ormSettings->columns;
        $this->pkColumns = $ormSettings->pkColumns;
        $this->relations = $ormSettings->relations;
        $this->transformations = $ormSettings->transformations;
        $this->autoIncrement = $ormSettings->autoIncrement;

        $this->validateSettings();
        $this->ormEvents();

        $this->initDone = true;
    }
    

    #region Delete
    /**
     * Deletes the corresponding record from the DB
     * @return bool
     */
    public function ormDelete(bool $withRelations = false)
    {
        $this->ormInit();

        $where = [];
        foreach($this->pkColumns as $name)
        {
            $value = $this->propertyValue($name);
            $where[] = [$name, '=', $value];
        }

        return OrmSql::delete($this->pdo, $this->table, $where) > 0;
    }
    #endregion

    #region New
    /**
     * Creates a new object of the specified class by loading it from the DB.
     * 
     * @param array $pkValues The primary key values for loading the record.   
     * These are not object properties, just values which will get passed to a SQL Query!
     * @return OrmObject|false `FALSE` if no record was found, otherwise the object
     * 
     * **Note:** Before loading data into the object, an "empty" one is created based on `$constructorArgs` in `OrmSettings`!  
     * **Note:** This method has to be called from a subclass of `OrmObjct`.  
     */
    public static function ormNew(array $pkValues, bool $withRelations = false)
    {
        $childClassname = get_called_class();
        if($childClassname === OrmObject::class)
        {
            OrmException::throw('Method has to be called from a subclass, not from the baseclass "%s".', OrmObject::class);
        }

        /** @var OrmSettings */
        $ormSettings = $childClassname::ormSettings();
        if(count($ormSettings->pkColumns) !== count($pkValues))
        {
            OrmException::throw('The number primary key values (%s) does not match the number specified in the subclass "%s" (%s)', 
            count($pkValues), $childClassname, count($ormSettings->pkColumns));
        }

        //Build WHERE constraint
        $where = [];
        foreach($pkValues as $i => $value)
        {
            $where[] = [$ormSettings->pkColumns[$i], '=', $value];
        }

        /** @var OrmObject */
        $obj = new $childClassname(...$ormSettings->constructorArgs);
        $result = $obj->ormLoadBy($where, $withRelations);

        return $result !== false ? $obj : false;
    }

    /**
     * Samee as `OrmObj::ormMultipleNew()`, only for a single object
     * 
     * @return OrmObject|false 
     */
    public static function ormNewBy(array $where, bool $withRelations = false)
    {
        $objs = self::newBy($where, get_called_class(), 1, $withRelations);
        return count($objs) === 1 ? $objs[0] : false;
    }

    /**
     * Creates an array of multiple new object by loading it from the DB.
     * 
     * @param array[] $where Array of WHERE conditons (and linked). Example: `[['name','=','tom'], ['age', '<=', 18], ...]`
     * @return OrmObject[]
     * 
     * **Note:** Before loading data into the objects, "empty" ones are created based on fixed $constrArgs in `OrmSettings` of the subclass
     * **Note:** This method has to be called from a subclass of `OrmObjct`
     */
    public static function ormMultipleNew(array $where, bool $withRelations = false)
    {
        return self::newBy($where, get_called_class(), 0, $withRelations);
    }

    /** @return OrmObject[] */
    private static function newBy(array $where, string $subclass, int $hardLimit, bool $withRelations)
    {
        if(!is_subclass_of($subclass, OrmObject::class) || $subclass === OrmObject::class)
        {
            OrmException::throw('Method has to be called from a subclass of baseclass "%s".', OrmObject::class);
        }

        /** @var OrmSettings */
        $ormSettings = $subclass::ormSettings();

        $records = OrmSql::select($ormSettings->pdo, $ormSettings->table, $ormSettings->columns, $where, true);
        if($hardLimit > 0 && count($records) > $hardLimit)
        {
            OrmException::throw('Trying to load %s object(s) from %s DB records. Incorrect $where condition?', $hardLimit, count($records));
        }

        /** @var OrmObject[] */
        $objs = [];
        foreach($records as $rec)
        {
            /** @var OrmObject */
            $obj = new $subclass(...$ormSettings->constructorArgs);
            $obj->loadProperties($rec, $where, $withRelations);
            $objs[] = $obj;
        }

        return $objs;
    }
    #endregion

    #region Load
    /**
     * Loads the the data from a single DB record into the objects properties, based on a WHERE condition that should return a single record.
     * 
     * @param array[] $where Array of WHERE conditons. Example: `[['name','=','tom'], ['age', '<=', 18], ...]`
     * @throws Exception If more than 1 record was fetched from the DB
     * @return bool Succes = TRUE, Record not found = FALSE
     */
    public function ormLoadBy(array $where, bool $withRelations = false)
    {   
        $this->ormInit();
        return $this->load($where, $withRelations);
    }

    /**
     * Loads DB date into the objects properties, based on primary key values in the objects properties.
     * 
     * @throws Exception If more than 1 record was fetched from the DB
     * @return bool Succes = TRUE, Record not found = FALSE
     */
    public function ormLoad(bool $withRelations = false)
    {   
        $this->ormInit();

        $where = [];
        foreach($this->pkColumns as $name)
        {
            $value = $this->propertyValue($name);
            $where[] = [$name, '=', $value];
        }

        return $this->load($where, $withRelations);
    }

    /**
     * Loads a recrods from the DB and loads it into the object properties
     * 
     * @return bool Succes = TRUE, Record not found = FALSE
     * @throws Exception On Error
     */
    private function load(array $where, bool $withRelations)
    {
        $this->ormInit();

        $rec = OrmSql::select($this->pdo, $this->table, $this->columns, $where, true);
        $c = count($rec);
        
        //Basic checks
        if($c <= 0) return false;
        if($c > 1) OrmException::throw('Trying to load %s object(s) from %s DB records. Incorrect $where condition?', 1, $c);

        return $this->loadProperties($rec[0], $where, $withRelations);
    }

    /**
     * Loads a given DB record into the object properties
     * @param array $rec A single record (Row) from the DB
     * @param array $where The underlying where array (only needed in case of an Event handler)
     * 
     * @throws Exception On Error
     * @return true
     */
    private function loadProperties(array $rec, array $where, bool $withRelations)
    {
        $this->ormInit();

         //Event
        if(is_callable($this->onBeforeLoad))
        {
            ($this->onBeforeLoad)($rec);
        }

        //Set vaue
        $old = [];
        foreach($rec as $name => $value)
        {
            $old[$name] = $this->{$name} ?? null;
            try
            { 
                $this->{$name} = $this->columnValue($name, $value, $rec); 
            }
            catch(Error $err){ OrmException::throw('Type conflict: %s', $err->getMessage()); }
        }

        //Load realtions
        if($withRelations)
        {
            $this->loadRelations();
        }

        //Event
        if(is_callable($this->onAfterLoad))
        {
            ($this->onAfterLoad)($rec, $old, $where);
        }

        return true;
    }

    private function loadRelations()
    {
        $this->ormInit();

        foreach($this->relations as $relation)
        {
            $where = [];
            foreach($relation->relation as $thisField => $otherField) 
            {
                $where[] = [$otherField, '=', $this->{$thisField} ?? null];
            }

            /** @var OrmObject */
            $relClass = $relation->relatedClass;
            /** @var OrmObject */
            $relObj = $relation->many ? $relClass::ormMultipleNew($where, true) : $relClass::ormNewBy($where, true);
            if($relObj !== false)
            {
                $this->{$relation->name} = $relObj;
            }
        }
    }
    #endregion

    #region Save
    /**
     * Saves multiple `OrmObjects` into the DB
     * @throws Exception On Error or if the objects are not of type `OrmObject`
     * @param OrmObject[] $objs
     */
    public static function ormSaveMultiple(array $objs, bool $withRelations = false)
    {
        foreach($objs as $obj)
        {
            if(!is_subclass_of($obj, OrmObject::class))
            {
                OrmException::throw('Supplied object has to be a subclass of "%s"', OrmObject::class);
            }

            $obj->ormSave($withRelations);
        }
    }

    /**
     * Saves the object into the DB, based on the object properties that represent the primary key.
     * If the record does not exist, it will be insert, otherwise updated.
     * AUTO_INCREMENT: if the corresponding object property is NULL, 
     * auto increment will happen, otherwise its a normal INSERT or UPDATE.
     * In the case an auto increment happens, the new (next) number will be loaded directly into the object property, 
     * and can be accessed right after calling this function.
     * 
     * @throws Exception If more than 1 record was fetched from the DB
     * @return void
     */
    public function ormSave(bool $withRelations = false)
    {
        $this->ormInit();

        //Event
        if(is_callable($this->onBeforeSave))
        {
            ($this->onBeforeSave)();
        }

        $values = [];
        foreach($this->columns as $column)
        { 
            $values[] = $this->propertyValue($column);
        }

        //Save Relations
        if($withRelations)
        {
            $this->saveRelations();
        }

        $aiId = OrmSql::insertOrUpdate($this->pdo, $this->table, $this->columns, $values);
        if($this->autoIncrement && ($this->{$this->pkColumns[0]} ?? null) === null && $aiId !== false)
        {
            $this->{$this->pkColumns[0]} = (int)$aiId;
        }

        return;
    }

    private function saveRelations()
    {
        $this->ormInit();
        
        foreach($this->relations as $relation)
        {
            if($relation->many)
            {
                /** @var OrmObject[] */
                $ormObjs = $this->{$relation->name} ?? [];
                foreach($ormObjs as $ormObj)
                {
                    if(is_object($ormObj))
                    {
                        $ormObj->ormSave(true);
                    }
                }
            }
            else
            {
                /** @var OrmObject */
                $ormObj = $this->{$relation->name} ?? null;
                if(is_object($ormObj))
                {
                    $ormObj->ormSave(true);
                }
            }
        }
    }
    #endregion

    #region Validation
    private function validateSettings() 
    {
        $this->validateBaseSettings();
        $this->validateProperties();
        $this->validateRelations();    
        $this->validateTransformations();
    }

    private function validateTransformations()
    {
        OrmException::$prefix = 'Orm Relation';
        foreach($this->transformations as $name => $trans)
        {
            if(!in_array($name, $this->columns))
            {
                OrmException::throw('Transformation column "%s" must be included in columns. Class "%s", Table: "%s"', $name, $this::class, $this->table);
            }
            if(!($trans instanceof IOrmTransformation))
            {
                OrmException::throw('Invalid transformation object. Column "%s", Class "%s", Table: "%s"', $name, $this::class, $this->table);
            }

            $this->validateProperty($name, $datatype);
        }
        OrmException::$prefix = 'Orm';
    }

    private function validateBaseSettings()
    {
        if(empty($this->columns))
        {
            OrmException::throw('Columns must not be empty. Class "%s", Table: "%s"', $this::class, $this->table);
        }
        
        if(empty($this->pkColumns))
        {
            OrmException::throw('Primary Key Columns must not be empty. Class "%s", Table: "%s"', $this::class, $this->table);
        }

        if(!empty(array_diff($this->pkColumns, $this->columns)))
        {
            OrmException::throw('The Primary Key Columns must be included in columns. Class "%s", Table: "%s"', $this::class, $this->table);
        }

        if($this->autoIncrement && count($this->pkColumns) !== 1)
        {
            OrmException::throw('Only one primary key column allowd, when auto increment is true. Class "%s", Table: "%s"', $this::class, $this->table);
        }
    }

    private function validateProperties()
    {
        foreach($this->columns as $column)
        {
            $this->validateProperty($column, $datatype);
            $this->datatypes[$column] = $datatype;
        }
    }

    private function validateProperty(string $name, &$datatype, string $class = '')
    {
        $datatype = '';
        $class = $class ? $class : $this::class;

        if(!property_exists($class, $name))
        {
            OrmException::throw('The class "%s" does not have a property "%s".', $class, $name);
        }

        $rp = new ReflectionProperty($class, $name);
        $msg = 'Property "%s" from class "%s" is %s. It has to be either public or protected.';
        if($rp->isPrivate())
        {
            OrmException::throw($msg, $name, gettype($class), 'private');
        }
        if($rp->isStatic())
        {
            OrmException::throw($msg, $name, gettype($class), 'static');
        }
        if($rp->isReadOnly())
        {
            OrmException::throw($msg, $name, gettype($class), 'readonly');
        }

        $datatype = $rp->hasType() ? $rp->getType()->getName() : '';
    }

    private function validateRelations()
    {
        OrmException::$prefix = 'Orm Relation';
        foreach($this->relations as $relation)
        {
            $this->validateRelation($relation);
        }
        OrmException::$prefix = 'Orm';
    }

    private function validateRelation(OrmRelation $relation)
    {
        $class = $this::class;
        $this->validateProperty($relation->name, $propertyType);
        
        if(in_array($relation->name, $this->columns, true))
        {
            OrmException::throw('Property "%s" of class "%s" must not be included in columns. A relation property should represents object(s), not DB columns.', 
            $relation->name, $class);
        }
        if(!$relation->relatedClass || !is_subclass_of($relation->relatedClass, OrmObject::class))
        {
            OrmException::throw('The related class "%s" does not extend OrmObject.', $relation->relatedClass);
        }
        if($relation->many && !in_array($propertyType, ['','array', true]))
        {
            OrmException::throw('Property "%s" of class "%s" has to have either not type, or "array" (many relation). "%s" given.', 
            $relation->name, $class, $propertyType);
        }
        if(!$relation->many && $propertyType != '' && !is_subclass_of($propertyType, OrmObject::class))
        {
            OrmException::throw('Property "%s" of class "%s" has to have either not type, or a class that extends OrmObject (single relation). "%s" given.', 
            $relation->name, $class, $propertyType);
        }

        foreach($relation->relation as $key => $value)
        {
            $this->validateProperty($key, $type0);
            $this->validateProperty($value, $type1, $relation->relatedClass);

            if(!in_array($type0, ['', 'string','int','float','bool']))
            {
                OrmException::throw('Properties used in the relation array need to be simple types. Property "%s", class "%s" is %s', 
                $key, $this::class, $type0);
            }

            if(!in_array($type1, ['', 'string','int','float','bool']))
            {
                OrmException::throw('Properties used in the relation array need to be simple types. Property "%s", class "%s" is %s', 
                $value, $relation->relatedClass, $type1);
            }
        }
    }
    #endregion

    /**
     * Gets the value of DB record column (incl. transformations and event handler modifications)
     * 
     * @param string $name Name of the property
     * @return mixed 
     */
    private function columnValue(string $name, $value, array $rec)
    {
        //Transformation
        if($this->transformations[$name] ?? false)
        {
            $value = $this->transformations[$name]->load($value, $this, $rec);
        }

        //Event
        if(is_callable($this->onLoadProperty))
        {
            $value = ($this->onLoadProperty)($name, $value, $rec);
        }

        //Type castring
        switch($this->datatypes[$name])
        {
            case 'string'   : return (string)$value;
            case 'int'      : return (int)$value;
            case 'float'    : return (float)$value;
            case 'bool'     : return (bool)$value;
            default         : return $value;
        }
    }

    /**
     * Gets the value of an object property (incl. transformations and event handler modifications)
     * 
     * @param string $name Name of the property
     * @return mixed 
     */
    private function propertyValue(string $name)
    {
        $value = $this->{$name} ?? null;

        //Transformation
        if($this->transformations[$name] ?? false)
        {
            $value = $this->transformations[$name]->save($value, $this);
        }

        //Event
        if(is_callable($this->onSaveProperty))
        {
            $value = ($this->onSaveProperty)($name, $value);
        }

        return $value;
    }
}