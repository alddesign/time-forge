<?php
declare(strict_types = 1);
namespace Alddesign\EzMvc\App\Orm;

use \Doctrine\DBAL\Connection;
use \Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Schema\AbstractSchemaManager;
use Doctrine\DBAL\Types\TypeRegistry;

class OrmClassGenertor
{
    private Connection $con;
    private AbstractSchemaManager $schemaManager;

    public static function createPdoMySql(string $host, string $db, string $user, string $password)
    {
        $params = ['dbname' => $db, 'user' => $user, 'password' => $password, 'host' => $host, 'driver' => 'pdo_mysql'];
        return new self($params);
    }

    public static function createPdoSqlite(string $path)
    {
        $params = ['path' => $path, 'driver' => 'pdo_sqlite'];
        return new self($params);
    }   

    public function __construct(array $params)
    {
        $this->con = DriverManager::getConnection($params);
        $this->schemaManager = $this->con->createSchemaManager();
    }

    public function generateClasses(array $includeTables, string $outDir, string $namespace = '', array $excludeTables = [])
    {
        $tables = $this->schemaManager->listTables();
        $c = 0;
        foreach ($tables as $table) 
        {
            $tablename = $table->getName();
            if((empty($includeTables) || in_array($tablename, $includeTables, true)) && !in_array($tablename, $excludeTables, true))
            {
                $this->generateClass($tablename, $namespace, $outDir);
            }
        }
    }

    private function generateClass(string $table, string $ns, string $outDir)
    {
        $classname = self::phpSafeName($table);
        $namespace = $ns ? sprintf('namespace %s;%s', $ns, "\n") : '';
        
        $properties = '';
        $columns = $this->schemaManager->listTableColumns($table);
        foreach($columns as $column)
        {
            $type = self::phpType($column->getType());
            $name = Self::phpSafeName($column->getName());

            $properties .= sprintf('    public %s $%s;%s', $type, $name, "\n");
        }

        $pkColumns = '';
        $pk = $this->schemaManager->introspectTable($table)->getPrimaryKeyConstraint();
        if($pk && count($pk->getColumnNames()) > 0)
        {
            $pkColumnNamesArray = [];
            foreach($pk->getColumnNames() as $pkColumn)
            {
                $pkColumnNamesArray[] = $pkColumn->getIdentifier()->getValue();
            }

            $pkColumns = sprintf('\'%s\'', implode('\',\'', $pkColumnNamesArray));
        }

        $content = file_get_contents(__DIR__ . '/OrmClass.template.txt');
        $content = str_replace(
            ['{namespace}', '{classname}', '{properties}', '{table}', '{pkColumns}'],
            [$namespace, $classname, $properties, $table, $pkColumns],
            $content
        );

        $outPath = sprintf('%s/%s.php', $outDir, $classname);
        file_put_contents($outPath, $content);
        chmod($outPath, 0777);
    }

    private static function phpType(\Doctrine\DBAL\Types\Type $type)
    {
        $name = $type->lookupName($type);
        switch($name)
        {
            case 'integer' : return 'int';
            case 'decimal' :
            case 'number' :
            case 'smallfloat' :
            case 'float' : return 'float';
            case 'boolean' : return 'bool';
        }

        return 'string';
    }

    private static function phpSafeName(string $name)
    {
        $n = $name;
        $n = preg_replace('/[^0-9a-zA-Z_]/', '_', $n);
        $n = preg_replace('/^([0-9])/', '_$0', $n);

        return $n;
    }
}