<?php

namespace App\Core\Repositories;

interface BaseRepositoryInterface
{
    /**
     * Get all records.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all();

    /**
     * Find a record by its primary key.
     *
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function find(int $id);

    /**
     * Create a new record.
     *
     * @param array $data
     * @return \Illuminate\Database\Eloquent\Model
     */
    public function create(array $data);

    /**
     * Update an existing record.
     *
     * @param int $id
     * @param array $data
     * @return \Illuminate\Database\Eloquent\Model|bool
     */
    public function update(int $id, array $data);

    /**
     * Delete a record by its primary key.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id);
}
