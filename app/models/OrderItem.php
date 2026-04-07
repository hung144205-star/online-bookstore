<?php

class OrderItem extends Model
{
    public function createBulk($orderId, $items)
    {
        if (empty($items)) {
            return;
        }
        
        $sql = "INSERT INTO order_items (order_id, book_id, quantity, price) VALUES (?, ?, ?, ?)";
        
        foreach ($items as $item) {
            $this->query($sql, [
                $orderId,
                $item['book_id'],
                $item['quantity'],
                $item['price']
            ]);
        }
    }

    public function getByOrder($orderId)
    {
        $sql = "SELECT oi.*, b.title, b.author, b.cover 
                FROM order_items oi 
                JOIN books b ON oi.book_id = b.id 
                WHERE oi.order_id = ? 
                ORDER BY b.title";
        $stmt = $this->query($sql, [$orderId]);
        return $stmt->fetchAll();
    }
}