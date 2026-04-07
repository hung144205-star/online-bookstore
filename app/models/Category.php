<?php

class Category extends Model
{
    public function getAll()
    {
        $sql = "SELECT * FROM categories ORDER BY name";
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }

    public function create($name)
    {
        $sql = "INSERT INTO categories (name) VALUES (?)";
        $this->query($sql, [$name]);
        return $this->db->lastInsertId();
    }

    public function update($id, $name)
    {
        $sql = "UPDATE categories SET name = ? WHERE id = ?";
        $this->query($sql, [$name, $id]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM categories WHERE id = ?";
        $this->query($sql, [$id]);
    }
}