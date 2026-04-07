<?php

class Order extends Model
{
    public function create($userId, $totalPrice, $address, $phone)
    {
        $sql = "INSERT INTO orders (user_id, total_price, address, phone) VALUES (?, ?, ?, ?)";
        $this->query($sql, [$userId, $totalPrice, $address, $phone]);
        return $this->db->lastInsertId();
    }

    public function getByUser($userId)
    {
        $sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $this->query($sql, [$userId]);
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE o.id = ?";
        $stmt = $this->query($sql, [$id]);
        return $stmt->fetch();
    }

    public function getAll()
    {
        $sql = "SELECT o.*, u.name as user_name 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                ORDER BY o.created_at DESC";
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status)
    {
        $allowedStatuses = ['pending', 'confirmed', 'shipped', 'completed', 'cancelled'];
        if (!in_array($status, $allowedStatuses)) {
            return false;
        }
        
        $sql = "UPDATE orders SET status = ? WHERE id = ?";
        $this->query($sql, [$status, $id]);
        return true;
    }
}