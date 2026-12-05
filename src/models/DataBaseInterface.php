<?php

interface DataBaseInterface
{
    public function create(array $data): bool;
    public function update(array $data, string $where = ''): bool;
    public function select(string $columns, string $where = ''): array;
    public function delete(string $where): bool;

}