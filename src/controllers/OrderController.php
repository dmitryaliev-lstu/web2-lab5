<?php

// Подключаем все ТРИ модели
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/Chef.php';

class OrderController {
    
    private Order $orderModel;
    private Menu $menuModel;
    private Chef $chefModel;

    public function __construct() {
        // Создаем экземпляры всех трех моделей
        $this->orderModel = new Order();
        $this->menuModel = new Menu();
        $this->chefModel = new Chef();
    }

    /**
     * Отображение главной страницы
     */
    public function index(): void 
    {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $minQty = isset($_GET['min_qty']) ? (int)$_GET['min_qty'] : 0;

        // Собираем данные со всех трех моделей
        $ordersList = $this->orderModel->getAll($search, $minQty);
        $menuList = $this->menuModel->getAll();
        $chefsList = $this->chefModel->getAll();

        // Передаем ВСЕ данные в View
        $this->render('home', [
            'orders' => $ordersList,
            'menu' => $menuList,
            'chefs' => $chefsList,
            'search' => $search,
            'minQty' => $minQty
        ]);
    }

    /**
     * Обработка данных формы
     */
    public function store(): void 
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /");
            exit();
        }

        // Теперь мы получаем из формы не текст (Борщ), а ID из выпадающего списка (1)
        $client = htmlspecialchars(trim($_POST['client_name'] ?? ''));
        $menuId = (int)($_POST['menu_id'] ?? 0);
        $chefId = (int)($_POST['chef_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);

        if (!$client || $menuId <= 0 || $chefId <= 0 || $quantity <= 0) {
            header("Location: /?status=error");
            exit();
        }

        try {
            // Пытаемся сохранить заказ
            $this->orderModel->create($client, $menuId, $chefId, $quantity);
            header("Location: /?status=success");
            exit();
        } catch (Exception $e) {
            // Если Модель бросила ошибку "not_enough" (порции закончились)
            if ($e->getMessage() === "not_enough") {
                header("Location: /?status=not_enough");
            } else {
                header("Location: /?status=error");
            }
            exit();
        }
    }

    /**
     * Инициализация БД
     */
    public function init(): void 
    {
        $this->orderModel->createTable();
        echo "✅ База данных (3 таблицы) успешно создана и заполнена! <br><a href='/'>Вернуться на главную</a>";
    }

    /**
     * Подключение шаблона
     */
    private function render(string $view, array $data = []): void 
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../views/' . $view . '.php';
    }
}