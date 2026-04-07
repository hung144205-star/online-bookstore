<?php

class Cart extends Model
{
    public function getByUser($userId)
    {
        $sql = "SELECT c.*, b.title, b.author, b.price, b.cover 
                FROM cart c 
                JOIN books b ON c.book_id = b.id 
                WHERE c.user_id = ? 
                ORDER BY b.title";
        $stmt = $this->query($sql, [$userId]);
        return $stmt->fetchAll();
    }

    public function add($userId, $bookId, $quantity)
    {
        // Check if item already exists in cart
        $sql = "SELECT quantity FROM cart WHERE user_id = ? AND book_id = ?";
        $stmt = $this->query($sql, [$userId, $bookId]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update quantity
            $newQuantity = $existing['quantity'] + $quantity;
            $sql = "UPDATE cart SET quantity = ? WHERE user_id = ? AND book_id = ?";
            $this->query($sql, [$newQuantity, $userId, $bookId]);
        } else {
            // Insert new item
            $sql = "INSERT INTO cart (user_id, book_id, quantity) VALUES (?, ?, ?)";
            $this->query($sql, [$userId, $bookId, $quantity]);
        }
    }

    public function update($userId, $bookId, $quantity)
    {
        if ($quantity <= 0) {
            $this->remove($userId, $bookId);
            return;
        }
        
        $sql = "UPDATE cart SET quantity = ? WHERE user_id = ? AND book_id = ?";
        $this->query($sql, [$quantity, $userId, $bookId]);
    }

    public function remove($userId, $bookId)
    {
        $sql = "DELETE FROM cart WHERE user_id = ? AND book_id = ?";
        $this->query($sql, [$userId, $bookId]);
    }

    public function clear($userId)
    {
        $sql = "DELETE FROM cart WHERE user_id = ?";
        $this->query($sql, [$userId]);
    }

    public function countItems($userId)
    {
        $sql = "SELECT SUM(quantity) FROM cart WHERE user_id = ?";
        $stmt = $this->query($sql, [$userId]);
        return (int)$stmt->fetchColumn() ?: 0;
    }
}