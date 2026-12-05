<?php

/**
 * DB Model
 * 
 * @author Andrey Litviakov
 */

abstract class DataBaseAbstract implements DataBaseInterface
{
    private const string DB_LOCATION = 'localhost';
    private const string DB_NAME = 'forecast';
    private const string DB_USER = 'andrey';
    private const string DB_PASSWORD = 'password!';
    abstract protected string $tableName { get; }

    protected function openDB(): mysqli|bool
    {
        $dbConnect = mysqli_connect(self::DB_LOCATION, self::DB_USER, self::DB_PASSWORD);
        if (!$dbConnect) {
            return false;
        }
        if (!mysqli_select_db($dbConnect, self::DB_NAME)) {
            $this->closeDB($dbConnect);
            return false;
        }
        return $dbConnect;
    }

    public function create(array $data): bool
    {
        if (($dbConnect = $this->openDB()) === false) {
            return false;
        }

        $sql = sprintf("INSERT INTO %s (%s) VALUES (%s);", $this->tableName, implode(', ', array_keys($data)), "'" . implode("', '", array_values($data)) . "'");

        if ($dbConnect->query($sql) === false) {
            $this->closeDB($dbConnect);
            return false;
        }

        $this->closeDB($dbConnect);
        return true;
    }

    public function update(array $data, string $where = ''): bool
    {
        if (($dbConnect = $this->openDB()) === false) {
            return false;
        }

        $setFormat = '';

        foreach ($data as $column => $value) {
            $setFormat .= sprintf('%s=%s,', $column, '"' . $value . '"');
        }
        $setFormat = substr($setFormat, 0, -1); //remove last ','

        $sql = sprintf("UPDATE %s SET %s WHERE %s;", $this->tableName, $setFormat, $where);

        if ($dbConnect->query($sql) === false) {
            $this->closeDB($dbConnect);
            return false;
        }

        $this->closeDB($dbConnect);
        return true;
    }

    public function select($columns, $where = ''): array
    {
        $return = [];

        if (($dbConnect = $this->openDB()) === false) {
            return [];
        }

        $sql = sprintf("SELECT %s FROM %s %s;", $columns, $this->tableName, !empty($where) ? 'WHERE ' . $where : '');

        if (($result = $dbConnect->query($sql)) === false) {
            $this->closeDB($dbConnect);
            return [];
        }
        $row = $result->fetch_assoc();

        if ($row && count($row) > 0) {
            $return = $row;
        }

        $result->free_result();
        $this->closeDB($dbConnect);

        return $return;
    }

    public function delete(string $where): bool
    {

        if (($dbConnect = $this->openDB()) === false) {
            return false;
        }

        $sql = sprintf("DELETE FROM %s %s;", $this->tableName, !empty($where) ? 'WHERE ' . $where : '');

        if ($dbConnect->query($sql) === false) {
            $this->closeDB($dbConnect);
            return false;
        }

        $this->closeDB($dbConnect);
        return true;
    }

    public function getDBServerDateTimeNow(): string
    {
        if (($dbConnect = $this->openDB()) === false) {
            return '';
        }
        if (($result = $dbConnect->query("SELECT NOW();")) === false) {
            $this->closeDB($dbConnect);
            return '';
        }
        $this->closeDB($dbConnect);

        return $result->fetch_assoc()["NOW()"];
    }

    public function getDBServerDateTimestamp()
    {
        if (($dbConnect = $this->openDB()) === false) {
            return false;
        }
        if (($result = $dbConnect->query("SELECT UNIX_TIMESTAMP();")) === false) {
            $this->closeDB($dbConnect);
            return false;
        }

        return $result->fetch_assoc()["UNIX_TIMESTAMP()"];
    }

    private function closeDB($dbConnect): void
    {
        mysqli_close($dbConnect);
    }

}
