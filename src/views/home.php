<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление рестораном - ЛР4</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f9; }
        .container { max-width: 1000px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 30px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #007bff; color: white; }
        .success-msg { color: #155724; background: #d4edda; padding: 10px; margin-bottom: 10px; border: 1px solid #c3e6cb; border-radius: 4px; }
        .error-msg { color: #721c24; background: #f8d7da; padding: 10px; margin-bottom: 10px; border: 1px solid #f5c6cb; border-radius: 4px; }
        .warning-msg { color: #856404; background: #fff3cd; padding: 10px; margin-bottom: 10px; border: 1px solid #ffeeba; border-radius: 4px; }
        .forms { display: flex; gap: 20px; margin-bottom: 20px; }
        .form-box { flex: 1; padding: 15px; border: 1px solid #eee; background: #fafafa; border-radius: 8px; }
        
        /* Исправленная ширина элементов формы */
        input, select, button { 
            width: 100%; 
            padding: 10px; 
            margin-bottom: 15px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            box-sizing: border-box; /* Это свойство выравнивает select и input пиксель в пиксель */
            font-size: 14px;
        }
        button { cursor: pointer; font-weight: bold; }
        .btn-submit { background: #28a745; color: white; border: none; }
        .btn-submit:hover { background: #218838; }
        .btn-search { background: #007bff; color: white; border: none; }
        .btn-search:hover { background: #0069d9; }
        
        .filter-actions { display: flex; gap: 10px; align-items: center; }
        .reset-link { font-size: 14px; color: #dc3545; text-decoration: none; white-space: nowrap; }
        .reset-link:hover { text-decoration: underline; }
        h3 { margin-bottom: 10px; border-bottom: 2px solid #eee; padding-bottom: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Управление заказами</h2>

    <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] === 'success'): ?>
            <div class="success-msg">✅ Заказ успешно сохранен!</div>
        <?php elseif ($_GET['status'] === 'not_enough'): ?>
            <div class="warning-msg">⚠️ Извините, на кухне не хватает порций для этого заказа.</div>
        <?php elseif ($_GET['status'] === 'error'): ?>
            <div class="error-msg">❌ Ошибка сохранения. Проверьте данные.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="forms">
        <div class="form-box">
            <h3>Новый заказ</h3>
            <form action="/order/store" method="POST">
                <input type="text" name="client_name" maxlength="100" placeholder="Имя клиента" required>
                
                <select name="menu_id" required>
                    <option value="" disabled selected>Выберите блюдо...</option>
                    <?php foreach ($menu as $item): ?>
                        <option value="<?= $item['id'] ?>">
                            <?= htmlspecialchars($item['title']) ?> (Осталось: <?= $item['portions_left'] ?> шт. | <?= $item['price'] ?> руб.)
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="chef_id" required>
                    <option value="" disabled selected>Выберите повара...</option>
                    <?php foreach ($chefs as $chef): ?>
                        <option value="<?= $chef['id'] ?>">
                            <?= htmlspecialchars($chef['name']) ?> (<?= htmlspecialchars($chef['category']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="number" name="quantity" value="1" min="1" max="255" placeholder="Количество порций" required>
                <button type="submit" class="btn-submit">Отправить заказ</button>
            </form>
        </div>

        <div class="form-box">
            <h3>Поиск и фильтры</h3>
            <form action="/" method="GET">
                <input type="text" name="search" placeholder="Поиск по клиенту, блюду или повару..." value="<?= htmlspecialchars($search) ?>">
                <input type="number" name="min_qty" placeholder="Мин. кол-во порций" value="<?= $minQty > 0 ? $minQty : '' ?>">
                <div class="filter-actions">
                    <button type="submit" class="btn-search">Применить</button>
                    <a href="/" class="reset-link">Сбросить фильтры</a>
                </div>
            </form>
        </div>
    </div>

    <!-- ТАБЛИЦА 1: Заказы -->
    <h3>Журнал заказов (Связанная таблица)</h3>
    <table>
        <tr>
            <th style="width: 50px;">ID</th>
            <th>Дата</th>
            <th>Клиент</th>
            <th>Блюдо</th>
            <th>Повар</th>
            <th style="width: 80px;">Кол-во</th>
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

    <!-- ТАБЛИЦА 2: Меню -->
    <h3>Справочник: Меню ресторана</h3>
    <table>
        <tr>
            <th style="width: 50px;">ID</th>
            <th>Название блюда</th>
            <th>Остаток порций на кухне</th>
            <th>Цена за порцию</th>
        </tr>
        <?php foreach ($menu as $item): ?>
            <tr>
                <td><?= $item['id'] ?></td>
                <td><?= htmlspecialchars($item['title']) ?></td>
                <td><strong><?= $item['portions_left'] ?> шт.</strong></td>
                <td><?= $item['price'] ?> руб.</td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- ТАБЛИЦА 3: Повара -->
    <h3>Справочник: Персонал (Повара)</h3>
    <table>
        <tr>
            <th style="width: 50px;">ID</th>
            <th>Имя сотрудника</th>
            <th>Должность (Категория)</th>
        </tr>
        <?php foreach ($chefs as $chef): ?>
            <tr>
                <td><?= $chef['id'] ?></td>
                <td><?= htmlspecialchars($chef['name']) ?></td>
                <td><?= htmlspecialchars($chef['category']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>

</body>
</html>