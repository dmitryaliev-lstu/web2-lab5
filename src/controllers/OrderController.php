<?php

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/Chef.php';

class OrderController {
    
    private Order $orderModel;
    private Menu $menuModel;
    private Chef $chefModel;

    public function __construct() {
        $this->orderModel = new Order();
        $this->menuModel = new Menu();
        $this->chefModel = new Chef();
    }

    public function index(): void 
    {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $minQty = isset($_GET['min_qty']) ? (int)$_GET['min_qty'] : 0;


        $ordersList = $this->orderModel->getAll($search, $minQty);
        $menuList = $this->menuModel->getAll();
        $chefsList = $this->chefModel->getAll();

        $this->render('home', [
            'orders' => $ordersList,
            'menu' => $menuList,
            'chefs' => $chefsList,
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
        $menuId = (int)($_POST['menu_id'] ?? 0);
        $chefId = (int)($_POST['chef_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);

        if (!$client || $menuId <= 0 || $chefId <= 0 || $quantity <= 0) {
            header("Location: /?status=error");
            exit();
        }

        try {
            $this->orderModel->create($client, $menuId, $chefId, $quantity);
            header("Location: /?status=success");
            exit();
        } catch (Exception $e) {
            if ($e->getMessage() === "not_enough") {
                header("Location: /?status=not_enough");
            } else {
                header("Location: /?status=error");
            }
            exit();
        }
    }

    public function init(): void 
    {
        $this->orderModel->createTable();
        echo "✅ База данных (3 таблицы) успешно создана и заполнена! <br><a href='/'>Вернуться на главную</a>";
    }

    private function render(string $view, array $data = []): void 
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../views/' . $view . '.php';
    }
}