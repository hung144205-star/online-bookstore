<?php

class Book extends Model
{
    public function getAll($limit = 10, $offset = 0)
    {
        $sql = "SELECT * FROM books ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $stmt = $this->query($sql, [$limit, $offset]);
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM books WHERE id = ?";
        $stmt = $this->query($sql, [$id]);
        return $stmt->fetch();
    }

    public function getByCategory($categoryId, $limit = 10, $offset = 0)
    {
        $sql = "SELECT * FROM books WHERE category_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $stmt = $this->query($sql, [$categoryId, $limit, $offset]);
        return $stmt->fetchAll();
    }

    public function search($keyword)
    {
        $sql = "SELECT * FROM books WHERE title LIKE ? OR author LIKE ?";
        $searchTerm = '%' . $keyword . '%';
        $stmt = $this->query($sql, [$searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }

    public function getFeatured($limit = 8)
    {
        $sql = "SELECT * FROM books ORDER BY created_at DESC LIMIT ?";
        $stmt = $this->query($sql, [$limit]);
        return $stmt->fetchAll();
    }

    public function create($data)
    {
        $sql = "INSERT INTO books (
            google_id, category_id, title, author, description, 
            cover, isbn, publisher, published_year, price, stock
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $params = [
            $data['google_id'] ?? null,
            $data['category_id'] ?? null,
            $data['title'],
            $data['author'] ?? null,
            $data['description'] ?? null,
            $data['cover'] ?? null,
            $data['isbn'] ?? null,
            $data['publisher'] ?? null,
            !empty($data['published_year']) ? (int)$data['published_year'] : null,
            $data['price'],
            $data['stock'] ?? 0
        ];

        $this->query($sql, $params);
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $fields = [];
        $params = [];

        if (isset($data['category_id'])) {
            $fields[] = "category_id = ?";
            $params[] = $data['category_id'];
        }
        if (isset($data['title'])) {
            $fields[] = "title = ?";
            $params[] = $data['title'];
        }
        if (isset($data['author'])) {
            $fields[] = "author = ?";
            $params[] = $data['author'];
        }
        if (isset($data['description'])) {
            $fields[] = "description = ?";
            $params[] = $data['description'];
        }
        if (isset($data['cover'])) {
            $fields[] = "cover = ?";
            $params[] = $data['cover'];
        }
        if (isset($data['isbn'])) {
            $fields[] = "isbn = ?";
            $params[] = $data['isbn'];
        }
        if (isset($data['publisher'])) {
            $fields[] = "publisher = ?";
            $params[] = $data['publisher'];
        }
        if (isset($data['published_year'])) {
            $fields[] = "published_year = ?";
            $params[] = !empty($data['published_year']) ? (int)$data['published_year'] : null;
        }
        if (isset($data['price'])) {
            $fields[] = "price = ?";
            $params[] = $data['price'];
        }
        if (isset($data['stock'])) {
            $fields[] = "stock = ?";
            $params[] = $data['stock'];
        }

        if (empty($fields)) {
            return;
        }

        $sql = "UPDATE books SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = ?";
        $params[] = $id;
        $this->query($sql, $params);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM books WHERE id = ?";
        $this->query($sql, [$id]);
    }

    public function decreaseStock($id, $quantity)
    {
        $sql = "UPDATE books SET stock = stock - ? WHERE id = ? AND stock >= ?";
        $stmt = $this->query($sql, [$quantity, $id, $quantity]);
        return $stmt->rowCount() > 0;
    }
}
