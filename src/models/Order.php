<?php
require_once __DIR__ . '/../core/Database.php';

class Order {
    
    // Инициализация базы данных (все 3 таблицы)
    /**
     * Создание пустых связанных таблиц
     */
    public function createTable(): void 
    {
        $pdo = Database::connection();
        
        // Отключаем проверку внешних ключей, чтобы можно было пересоздать таблицы без ошибок
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");

        // 1. Таблица поваров
        $pdo->exec("CREATE TABLE IF NOT EXISTS chefs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            category VARCHAR(50) NOT NULL
        ) DEFAULT CHARSET=utf8mb4;");

        // 2. Таблица меню
        $pdo->exec("CREATE TABLE IF NOT EXISTS menu (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(150) NOT NULL,
            portions_left SMALLINT UNSIGNED NOT NULL DEFAULT 0,
            price INT UNSIGNED NOT NULL
        ) DEFAULT CHARSET=utf8mb4;");

        // 3. Таблица заказов (со связями)
        $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_date VARCHAR(20) NOT NULL,
            client_name VARCHAR(100) NOT NULL,
            menu_id INT NOT NULL,
            chef_id INT NOT NULL,
            quantity TINYINT UNSIGNED NOT NULL DEFAULT 1,
            FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE RESTRICT,
            FOREIGN KEY (chef_id) REFERENCES chefs(id) ON DELETE RESTRICT
        ) DEFAULT CHARSET=utf8mb4;");

        // Включаем проверку внешних ключей обратно
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    }

    // Вывод истории заказов
    public function getAll(string $search = '', int $minQty = 0): array 
    {
        $pdo = Database::connection();
        $params = [];
        $sql = "SELECT o.id, o.order_date, o.client_name, m.title as dish, c.name as chef, o.quantity 
                FROM orders o 
                JOIN menu m ON o.menu_id = m.id 
                JOIN chefs c ON o.chef_id = c.id 
                WHERE 1=1";

        if ($search !== '') {
            $sql .= " AND (o.client_name LIKE ? OR m.title LIKE ? OR c.name LIKE ?)";
            $searchTerm = "%$search%";
            array_push($params, $searchTerm, $searchTerm, $searchTerm);
        }
        if ($minQty > 0) {
            $sql .= " AND o.quantity >= ?";
            $params[] = $minQty;
        }

        $sql .= " ORDER BY o.id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Создание нового заказа с проверкой порций
    public function create(string $client, int $menuId, int $chefId, int $quantity): void 
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $stmtMenu = $pdo->prepare("SELECT portions_left FROM menu WHERE id = ? FOR UPDATE");
            $stmtMenu->execute([$menuId]);
            $menuItem = $stmtMenu->fetch();

            if (!$menuItem || $menuItem['portions_left'] < $quantity) {
                throw new Exception("not_enough");
            }

            $stmtUpdate = $pdo->prepare("UPDATE menu SET portions_left = portions_left - ? WHERE id = ?");
            $stmtUpdate->execute([$quantity, $menuId]);

            date_default_timezone_set('Europe/Moscow');
            $date = date('d.m.Y H:i');

            $stmtOrder = $pdo->prepare("INSERT INTO orders (order_date, client_name, menu_id, chef_id, quantity) VALUES (?, ?, ?, ?, ?)");
            $stmtOrder->execute([$date, $client, $menuId, $chefId, $quantity]);

            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}