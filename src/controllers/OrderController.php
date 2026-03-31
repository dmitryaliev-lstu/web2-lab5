<?php
require_once __DIR__ . '/../models/Order.php';

class OrderController {
    
    private Order $orderModel;

    public function __construct() {
        $this->orderModel = new Order();
    }

    public function init(): void 
    {
        $this->orderModel->createTable();
        echo "Таблица 'orders' успешно создана! <br><a href='/'>Вернуться на главную</a>";
    }
    public function index(): void 
    {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $minQty = isset($_GET['min_qty']) ? (int)$_GET['min_qty'] : 0;

        $ordersList = $this->orderModel->getAll($search, $minQty);

        $this->render('home', [
            'orders' => $ordersList,
            'search' => $search,
            'minQty' => $minQty
        ]);
    }

    public function store(): void 
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /");
            exit();
        }

        $client = htmlspecialchars(trim($_POST['client_name'] ?? ''));
        $dish = htmlspecialchars(trim($_POST['dish'] ?? ''));
        $chef = htmlspecialchars(trim($_POST['chef'] ?? ''));
        $quantity = (int)($_POST['quantity'] ?? 1);

        if (!$client || !$dish || !$chef || $quantity <= 0) {
            header("Location: /?status=error");
            exit();
        }

        try {
            $this->orderModel->create($client, $dish, $chef, $quantity);
            header("Location: /?status=success");
            exit();
        } catch (Exception $e) {
            header("Location: /?status=error");
            exit();
        }
    }

    private function render(string $view, array $data = []): void 
    {
        extract($data, EXTR_SKIP);
        
        require __DIR__ . '/../views/' . $view . '.php';
    }
}