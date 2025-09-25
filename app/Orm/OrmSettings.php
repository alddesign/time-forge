<?php
declare(strict_types=1);
namespace Alddesign\EzMvc\App\Orm;

use PDO;

/**
 * Describes the mapping between its PHP object to the DB Table.  
 */
class OrmSettings
{
    /** @var PDO The PDO object for DB connection */
    public readonly PDO $pdo;
    /** @var string Name of the DB Table the object represents */
    public readonly string $table;
    /** @var string[] Array of Column/property names. These columns/properties need to exist on the object and in the table (same names) */
    public readonly array $columns;
    /** @var string[] Columns/properties names that represent primary key of the Table. */
    public readonly array $pkColumns;

    /**  @param mixed[] Array of parameters. These parameters will be used by Orm to create an "empty" instance of the object before loading data into it. */
    public array $constructorArgs = [];
    /** @var OrmRelation[] Define relations between differnet objects/tables. See constructor of `OrmRelation` for details. */
    public array $relations = [];
    /** @var bool Set to `TRUE` if the primary key column is an AUTO_INCREMENT. In this case there can be only one primary key column.*/
    public bool $autoIncrement = false;
    /** 
     * @var array<string,IOrmTransformation> Array of `IOrmTransformation`, where the array key is the name of the property/column that transfromation applies to.
     * **Note:** Transformations are applied to the raw value of the DB Column / Object property.
     * It it done before the automatic typecasting and before the `ormOnLoadProperty` event.
     */
    public array $transformations = [];

    /**
     * Creates a new instance of `OrmSettings` which describes the mapping between its PHP object to the DB Table.  
     * 
     * There can always be more columns/properties than specified here on either side.
     * But all columns/properties specified here have to exist on both sides, with the same exact names.  
     * **Note:** It helps if you declare object properties with a type, so Orm can automatically cast them. 
     * Example: ```public string $name;``` instead of just ```public $name;``` or ```public $name = '';```
     * 
     * @param PDO $pdo
     * @param string $table Name of the DB Table the object represents
     * @param string[] $columns Array of Column/property names. These columns/properties need to exist on the object and in the table (same names)
     * @param string[] $pkColumns Columns/properties names that represent primary key of the Table.
     */
    public function __construct(PDO $pdo, string $table, array $columns, array $pkColumns)
    {
        $this->pdo = $pdo;
        $this->table = $table;
        $this->columns = $columns;
        $this->pkColumns = $pkColumns;
    }
}
