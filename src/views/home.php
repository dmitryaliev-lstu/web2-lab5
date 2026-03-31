<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Ресторан - ЛР4 (MVC)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f9; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #007bff; color: white; }
        .success-msg { color: green; background: #d4edda; padding: 10px; margin-bottom: 10px; border: 1px solid #c3e6cb; border-radius: 4px; }
        .error-msg { color: #721c24; background: #f8d7da; padding: 10px; margin-bottom: 10px; border: 1px solid #f5c6cb; border-radius: 4px; }
        .forms { display: flex; gap: 20px; margin-bottom: 20px; }
        .form-box { flex: 1; padding: 15px; border: 1px solid #eee; background: #fafafa; border-radius: 8px; }
        input, button { padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; width: 90%; }
        button { cursor: pointer; }
        .btn-submit { background: green; color: white; border: none; width: 95%; }
        .btn-search { width: 45%; }
        .reset-link { font-size: 14px; margin-left: 10px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Управление заказами (Архитектура MVC)</h2>

    <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] === 'success'): ?>
            <div class="success-msg">✅ Заказ успешно записан в базу данных!</div>
        <?php elseif ($_GET['status'] === 'error'): ?>
            <div class="error-msg">❌ Ошибка при сохранении заказа! Проверьте введенные данные.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="forms">
        <div class="form-box">
            <h3>Новый заказ</h3>
            <form action="/order/store" method="POST">
                <input type="text" name="client_name" maxlength="255" placeholder="Клиент" required><br>
                <input type="text" name="dish" maxlength="255" placeholder="Блюдо" required><br>
                <input type="text" name="chef" maxlength="255" placeholder="Повар" required><br>
                <input type="number" name="quantity" value="1" min="1" max="2147483647" required><br>
                <button type="submit" class="btn-submit">Отправить в БД</button>
            </form>
        </div>

        <div class="form-box">
            <h3>Поиск и фильтры</h3>
            <form action="/" method="GET">
                <input type="text" name="search" placeholder="Поиск..." value="<?= htmlspecialchars($search) ?>">
                <input type="number" name="min_qty" placeholder="Мин. кол-во порций" value="<?= $minQty > 0 ? $minQty : '' ?>">
                
                <button type="submit" class="btn-search">Применить</button>
                <a href="/" class="reset-link">Сброс</a>
            </form>
        </div>
    </div>

    <h3>Список заказов из MySQL</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Дата</th>
            <th>Клиент</th>
            <th>Блюдо</th>
            <th>Повар</th>
            <th>Кол-во</th>
        </tr>
        <?php if (!empty($orders)): ?>
            <?php foreach ($orders as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['order_date']) ?></td>
                    <td><?= htmlspecialchars($row['client_name']) ?></td>
                    <td><?= htmlspecialchars($row['dish']) ?></td>
                    <td><?= htmlspecialchars($row['chef']) ?></td>
                    <td><?= $row['quantity'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align: center;">Заказов не найдено.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>