<?php
declare(strict_types = 1);

namespace Alddesign\EzMvc\App\Orm;

use Exception;
use PDO;

class OrmSql
{
    private function __construct()
    {
        throw new Exception('Static class');    
    }

    /**
     * Inserts or updates (REPLACE INTO) into the DB
     * 
     * @param array $columns Array of DB column names
     * @param array $values
     * @throws Exception On Error
     * @return string|false The auto increment id as string or FALSE
     */
    public static function insertOrUpdate(PDO $pdo, string $table, array $columns, array $values)
    {
        $columnsSql = self::getColumnsSql($pdo, $columns);
        $placeholders = self::getPlaceholdersSql(count($columns));
        $query = sprintf('REPLACE INTO %s (%s) VALUES(%s);', self::escIdentifier($pdo, $table), $columnsSql, $placeholders);

        $statement = $pdo->prepare($query);
        $statement->execute($values);

        return $pdo->lastInsertId();
    }

    /**
     * Selects record(s) from the database
     * 
     * @param string[] $columns Array of DB column names
     * @param array[] $where Array of WHERE conditons. Example: `[['name','=','tom'], ['age', '<=', 18], ...]`
     * @param bool $and WHERE conditions linked with AND
     * @throws Exception On Error
     * @return array The record(s)
     */
    public static function select(PDO $pdo, string $table, array $columns = [], array $where = [], bool $and = true)
    {
        self::getWhereSql($pdo, $where, $and, $whereSql, $params);
        $columnsSql = self::getColumnsSql($pdo, $columns);

        $query = sprintf('SELECT %s FROM %s%s;', $columnsSql, self::escIdentifier($pdo, $table), $whereSql);
        $statement = $pdo->prepare($query);
        $statement->execute($params);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return int Number of rows affected */
    public static function delete(PDO $pdo, string $table, array $where)
    {
        self::getWhereSql($pdo, $where, true, $whereSql, $params);

        $query = sprintf('DELETE FROM %s%s', self::escIdentifier($pdo, $table), $whereSql);
        $statement = $pdo->prepare($query);
        $statement->execute($params);
        
        return $statement->rowCount();
    }

    /** 
     * Transforms a $where array into a SQL ready string, plus the params
     */
    public static function getWhereSql(PDO $pdo, array $where, bool $and, &$whereSql, &$params)
    {
        $whereSql = '';
        $params = [];
        if(!empty($where))
        {
            $whereSql .= ' WHERE ';
            foreach($where as $i => $w)
            {
                $params[] = $w[2];
                $whereSql .= $i > 0 ? ($and ? ' AND ' : ' OR ') : '';
                $whereSql .= sprintf('%s %s ?', self::escIdentifier($pdo, $w[0]), $w[1]);
            }
        }
    }

    /**
     * Get table columns as SQL ready comma separated string
     * @return string 
     */
    public static function getColumnsSql(PDO $pdo, array $columns)
    {
        $columnsSql = '';
        if(!empty($columns))
        {
            foreach($columns as $i => $column)
            {
                $columnsSql .= $i > 0 ? ',' : '';
                $columnsSql .= self::escIdentifier($pdo, $column);
            }
        }

        return $columnsSql;
    }

    /** 
     * Get a set of ?,?,?... placeholders
     * 
     * @return string 
     */
    public static function getPlaceholdersSql(int $number)
    {
        return implode(',', array_fill(0, $number, '?'));
    }

    /** 
     * Escapes a table or field name with the DB specific delimiters
     * @return string
     */
    public static function escIdentifier(PDO $pdo, string $name)
    {
        switch($pdo->getAttribute(PDO::ATTR_DRIVER_NAME))
        {
            case 'sqlsrv': 
            {
                //Delimiters in the name: escape with doubling the closing ]
                $name = str_replace(']', ']]', $name);
                return sprintf('[%s]', $name);
            }
            case 'mysql': 
            {
                //Delimiters in the name: escape with doubling the `
                $name = str_replace('`', '``', $name);
                return sprintf('`%s`', $name);
            }
            default : 
            {
                //Delimiters in the name: escape with doubling the "
                $name = str_replace('"', '"', $name);
                return sprintf('"%s"', $name);
            }
        }
    }
}