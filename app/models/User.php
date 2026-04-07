<?php

class User extends Model
{
    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->query($sql, [$email]);
        return $stmt->fetch();
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->query($sql, [$id]);
        return $stmt->fetch();
    }

    public function create($name, $email, $hashedPassword)
    {
        $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $this->query($sql, [$name, $email, $hashedPassword]);
        return $this->db->lastInsertId();
    }

    public function emailExists($email)
    {
        $sql = "SELECT COUNT(*) FROM users WHERE email = ?";
        $stmt = $this->query($sql, [$email]);
        return $stmt->fetchColumn() > 0;
    }

    public function updatePassword($email, $hashedPassword)
    {
        $sql = "UPDATE users SET password = ? WHERE email = ?";
        $this->query($sql, [$hashedPassword, $email]);
    }

    public function updateName($id, $name)
    {
        $sql = "UPDATE users SET name = ? WHERE id = ?";
        $this->query($sql, [$name, $id]);
    }

    public function updatePasswordById($id, $hashedPassword)
    {
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        $this->query($sql, [$hashedPassword, $id]);
    }
}