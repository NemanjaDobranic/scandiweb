<?php

namespace Scandiweb;

class DatabaseTable
{
    public function __construct(
        private \PDO $pdo,
        private string $table,
        private string $primaryKey,
        private string $className = '\stdClass',
        private array $constructorArgs = []
    ) {
    }

    public function find(
        string $field,
        string $value,
        string $orderBy = null,
        int $limit = 0,
        int $offset = 0
    ): array | object {
        $query  = 'SELECT *
                   FROM ' . $this->table . ' 
                   WHERE `' . $field . '` = :value';

        $values = ['value' => $value];

        if ($orderBy != null) {
            $query .= ' ORDER BY ' . $orderBy;
        }

        if ($limit > 0) {
            $query .= ' LIMIT ' . $limit;
        }

        if ($offset > 0) {
            $query .= ' OFFSET ' . $offset;
        }

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($values);

        return $stmt->fetchAll(
            \PDO::FETCH_CLASS | \PDO::FETCH_PROPS_LATE,
            $this->className,
            $this->constructorArgs
        );
    }

    public function findAll(
        string $orderBy = null,
        int $limit = 0,
        int $offset = 0
    ): array {
        $query = 'SELECT * FROM ' . $this->table;

        if ($orderBy != null) {
            $query .= ' ORDER BY ' . $orderBy;
        }

        if ($limit > 0) {
            $query .= ' LIMIT ' . $limit;
        }

        if ($offset > 0) {
            $query .= ' OFFSET ' . $offset;
        }

        $stmt = $this->pdo->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(
            \PDO::FETCH_CLASS | \PDO::FETCH_PROPS_LATE,
            $this->className,
            $this->constructorArgs
        );
    }

    public function delete(string $field, string $value): void
    {
        $query = 'DELETE FROM ' . $this->table .
            ' WHERE `' . $field . '` = :value';
        $values = ['value' => $value];

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($values);
    }

    public function deleteAll(): void
    {
        $query = 'DELETE FROM ' . $this->table;

        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
    }

    public function save($record): object
    {
        $entity = new $this->className(...$this->constructorArgs);

        try {

            if (empty($record[$this->primaryKey])) {
                unset($record[$this->primaryKey]);
            }
            
            $this->insert($record);
        } catch (\PDOException $ex) {
            $this->update($record);
        }

        foreach ($record as $key => $value) {
            $entity->$key = $value;
        }

        return $entity;
    }

    private function insert($record): void
    {
        $query = 'INSERT INTO `' . $this->table . '` (';

        foreach ($record as $key => $value) {
            $query .= '`' . $key . '`,';
        }

        $query = rtrim($query, ",");
        $query .= ') VALUES (';

        foreach ($record as $key => $value) {
            $query .= ':' . $key . ',';
        }

        $query = rtrim($query, ',');
        $query .= ')';

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($record);
    }

    private function update($record): void
    {
        $query = 'UPDATE `' . $this->table . '` SET ';

        foreach ($record as $key => $value) {
            $query .= '`' . $key . '` = :' . $key . ',';
        }

        $query = rtrim($query, ',');
        $query .= ' WHERE `' . $this->primaryKey . '` = :primaryKey';

        $record['primaryKey'] = $record['id'];
        
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($record);
    }
}
