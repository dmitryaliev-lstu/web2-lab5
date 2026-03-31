<?php

require_once __DIR__ . '/../core/Database.php';

class Order {
    public function createTable(): void 
    {
        $pdo = Database::connection();
        $sql = "CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_date VARCHAR(50),
            client_name VARCHAR(255),
            dish VARCHAR(255),
            chef VARCHAR(255),
            quantity INT
        ) DEFAULT CHARSET=utf8mb4;";
        
        $pdo->exec($sql);
    }

    public function getAll(string $search = '', int $minQty = 0): array 
    {
        $pdo = Database::connection();
        $params = [];

        $sql = "SELECT * FROM orders WHERE 1=1";

        if ($search !== '') {
            $sql .= " AND (client_name LIKE ? OR dish LIKE ? OR chef LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if ($minQty > 0) {
            $sql .= " AND quantity >= ?";
            $params[] = $minQty;
        }

        $sql .= " ORDER BY id DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function create(string $client, string $dish, string $chef, int $quantity): void 
    {
        $pdo = Database::connection();
        
        date_default_timezone_set('Europe/Moscow');
        $date = date('d.m.Y H:i');

        $sql = "INSERT INTO orders (order_date, client_name, dish, chef, quantity) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$date, $client, $dish, $chef, $quantity]);
    }
}