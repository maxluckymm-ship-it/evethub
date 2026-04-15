<?php
include 'config.php';
?>

<?php include 'header.php'; ?>

<!-- ОБЯЗАТЕЛЬНАЯ ОБЁРТКА -->
<div class="container my-4">
    <!-- Главный заголовок -->
    <div id="home">
        <h1 class="text-center mb-4">Найдите исполнителя для праздника</h1>
    </div>

    <!-- Фильтр -->
    <form method="GET" class="mb-4">
        <div class="row g-3 align-items-end">

            <!-- Категория -->
            <div class="col-md-3">
                <label class="form-label">Категория</label>
                <select name="category_id" class="form-select">
                    <option value="">Все категории</option>
                    <?php
                    $cats = $pdo->query("SELECT * FROM categories ORDER BY name");
                    while ($cat = $cats->fetch()): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($_GET['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Цена от -->
            <div class="col-md-3">
                <label class="form-label">Цена от</label>
                <input type="number" name="price_min" class="form-control" value="<?= $_GET['price_min'] ?? '' ?>" placeholder="₽">
            </div>

            <!-- Цена до -->
            <div class="col-md-3">
                <label class="form-label">Цена до</label>
                <input type="number" name="price_max" class="form-control" value="<?= $_GET['price_max'] ?? '' ?>" placeholder="₽">
            </div>

            <!-- Город -->
            <div class="col-md-3">
                <label for="city" class="form-label">Город</label>
                <select name="city" id="city" class="form-select">
                    <option value="">Все города</option>
                    <?php
                    $cities = $pdo->query("SELECT * FROM cities ORDER BY name");
                    while ($city = $cities->fetch()):
                        $selected = (string)($city['id']) === ($_GET['city'] ?? '') ? ' selected' : '';
                    ?>
                        <option value="<?= $city['id'] ?>"<?= $selected ?>>
                            <?= htmlspecialchars($city['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Кнопка поиска -->
            <div class="col-12">
                <div class="d-grid">
                    <button type="submit" class="btn btn-pink">Найти</button>
                </div>
            </div>

        </div>
    </form>

    <!-- Результаты -->
    <div class="row g-4" id="catalog">
        <?php
        $sql = "SELECT p.*, c.name as category_name, ci.name as city_name 
        FROM performers p
        JOIN categories c ON p.category_id = c.id
        JOIN cities ci ON p.city_id = ci.id
        WHERE p.status = 'approved'";
        $params = [];

        if (!empty($_GET['category_id'])) {
            $sql .= " AND p.category_id = ?";
            $params[] = $_GET['category_id'];
        }
        if (!empty($_GET['city'])) {
            $sql .= " AND p.city_id = ?";
            $params[] = $_GET['city'];
        }
        if (!empty($_GET['price_min'])) {
            $sql .= " AND p.price_min >= ?";
            $params[] = $_GET['price_min'];
        }
        if (!empty($_GET['price_max'])) {
            $sql .= " AND p.price_max <= ?";
            $params[] = $_GET['price_max'];
        }

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            if ($stmt->rowCount() == 0) {
                echo '<div class="col-12"><p class="text-center text-muted">Исполнители не найдены.</p></div>';
            }

            while ($perf = $stmt->fetch()): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= htmlspecialchars($perf['avatar_url']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($perf['name']) ?></h5>
                            <p class="text-muted small">
                                <?= htmlspecialchars($perf['category_name']) ?> • <?= htmlspecialchars($perf['city_name']) ?>
                            </p>
                            <p class="fw-bold text-pink">
                                от <?= number_format($perf['price_min'], 0, '', ' ') ?> ₽
                            </p>
                            <?php if ($perf['rating'] > 0): ?>
                                <div class="rating-stars mb-1"><?= str_repeat('⭐', (int)$perf['rating']) ?> <small>(<?= $perf['rating'] ?>)</small></div>
                            <?php endif; ?>
                            <p class="text-muted small"><?= mb_substr($perf['description'], 0, 100) ?>...</p>
                            <a href="profile.php?id=<?= $perf['id'] ?>" class="btn btn-outline-pink mt-auto">Посмотреть профиль</a>
                        </div>
                    </div>
                </div>
            <?php endwhile;
        } catch (Exception $e) {
            echo '<div class="col-12"><div class="alert alert-danger">Ошибка базы данных: ' . $e->getMessage() . '</div></div>';
        }
        ?>
    </div>
</div> <!-- конец .container -->

<!-- Как это работает -->
<div class="container my-5" id="how-it-works">
    <h2 class="text-center mb-4">Как это работает</h2>
    <div class="row text-center">
        <div class="col-md-4">
            <div class="display-4 text-pink mb-3">1</div>
            <h5>Выберите исполнителя</h5>
            <p>Подберите подходящего специалиста по цене, городу и отзывам</p>
        </div>
        <div class="col-md-4">
            <div class="display-4 text-pink mb-3">2</div>
            <h5>Свяжитесь с ним</h5>
            <p>Позвоните или напишите через сайт, чтобы обсудить детали</p>
        </div>
        <div class="col-md-4">
            <div class="display-4 text-pink mb-3">3</div>
            <h5>Оцените после события</h5>
            <p>Оставьте отзыв — это поможет другим клиентам</p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>