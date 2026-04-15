<?php
include 'config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name, ci.name as city_name 
    FROM performers p
    JOIN categories c ON p.category_id = c.id
    JOIN cities ci ON p.city_id = ci.id
    WHERE p.id = ?
");
$stmt->execute([$id]);
$perf = $stmt->fetch();

if (!$perf) {
    die("Исполнитель не найден.");
}

// Работы
$media = $pdo->prepare("SELECT * FROM media WHERE performer_id = ? ORDER BY created_at DESC");
$media->execute([$id]);

// Отзывы (только одобренные)
$reviews = $pdo->prepare("SELECT * FROM reviews WHERE performer_id = ? AND status = 'approved' ORDER BY created_at DESC");
$reviews->execute([$id]);
?>

<?php include 'header.php'; ?>

<div class="row">
    <div class="col-lg-4">
        <img src="<?= htmlspecialchars($perf['avatar_url']) ?>" class="w-100 rounded mb-3" style="height: 300px; object-fit: cover;">
        <h4><?= htmlspecialchars($perf['name']) ?></h4>
        <p class="text-muted">
            <?= htmlspecialchars($perf['category_name']) ?><br>
            <?= htmlspecialchars($perf['city_name']) ?><br>
            <strong><?= number_format($perf['price_min'], 0, '', ' ') ?> ₽</strong> — <?= number_format($perf['price_max'], 0, '', ' ') ?> ₽
        </p>
        <?php if ($perf['rating'] > 0): ?>
            <div class="rating-stars mb-2"><?= str_repeat('⭐', (int)$perf['rating']) ?> <small>(<?= $perf['rating'] ?>)</small></div>
        <?php endif; ?>
        <?php if ($perf['phone']): ?>
            <p><strong>Телефон:</strong> <?= htmlspecialchars($perf['phone']) ?></p>
        <?php endif; ?>
        <?php if ($perf['website']): ?>
            <p><a href="<?= htmlspecialchars($perf['website']) ?>" target="_blank">Сайт</a></p>
        <?php endif; ?>
    </div>

    <div class="col-lg-8">
        <h5>О себе</h5>
        <p><?= nl2br(htmlspecialchars($perf['description'])) ?></p>

        <h5 class="mt-4">Работы</h5>
        <div class="row g-2">
            <?php while ($m = $media->fetch()): ?>
    <div class="col-6 col-md-4 position-relative">
        <!-- Форма с правильным путём -->
        <form method="POST" action="/cabinet/delete-media.php" style="position: absolute; top: 5px; right: 5px; z-index: 10;">
            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить это фото/видео?')">
                ×
            </button>
            <input type="hidden" name="media_id" value="<?= $m['id'] ?>">
        </form>

        <?php if ($m['type'] === 'image'): ?>
            <img src="<?= htmlspecialchars($m['url']) ?>" class="w-100" style="height: 150px; object-fit: cover;" data-bs-toggle="modal" data-bs-target="#mediaModal" data-src="<?= htmlspecialchars($m['url']) ?>">
        <?php else: ?>
            <video src="<?= htmlspecialchars($m['url']) ?>" class="w-100" style="height: 150px; object-fit: cover;" controls></video>
        <?php endif; ?>
    </div>
<?php endwhile; ?>
        </div>

        
        <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'user'): ?>
            <?php
            $has_reviewed = $pdo->prepare("SELECT id FROM reviews WHERE performer_id = ? AND user_name = ?");
            $has_reviewed->execute([$id, $_SESSION['user_name'] ?? '']);
            $already_reviewed = $has_reviewed->fetch();
            ?>
            <form method="POST" action="add-favorite.php" class="mt-2">
        <input type="hidden" name="performer_id" value="<?= $perf['id'] ?>">
        <?php
        // Проверим, в избранном ли уже
        $check = $pdo->prepare("SELECT * FROM favorites WHERE user_id = ? AND performer_id = ?");
        $check->execute([$_SESSION['user_id'], $perf['id']]);
        $is_fav = $check->fetch();
        ?>
        <button type="submit" class="btn btn-outline-pink btn-sm w-100">
            <?= $is_fav ? '✓ В избранном' : '♡ В избранное' ?>
        </button>
    </form>
            <?php if (!$already_reviewed): ?>
            <h5 class="mt-4">Отзывы</h5>
                <div class="card mb-4">
                    <div class="card-body">
                        <h6>Оставить отзыв</h6>
                        <form method="POST" action="add-review.php">
                            <input type="hidden" name="performer_id" value="<?= $id ?>">
                            <div class="mb-3">
                                <label>Ваше имя</label>
                                <input type="text" name="user_name" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Оценка</label>
                                <div class="rating">
                                    <input type="radio" id="star5_<?= $id ?>" name="rating" value="5"><label for="star5_<?= $id ?>">⭐</label>
                                    <input type="radio" id="star4_<?= $id ?>" name="rating" value="4"><label for="star4_<?= $id ?>">⭐</label>
                                    <input type="radio" id="star3_<?= $id ?>" name="rating" value="3"><label for="star3_<?= $id ?>">⭐</label>
                                    <input type="radio" id="star2_<?= $id ?>" name="rating" value="2"><label for="star2_<?= $id ?>">⭐</label>
                                    <input type="radio" id="star1_<?= $id ?>" name="rating" value="1"><label for="star1_<?= $id ?>">⭐</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label>Текст отзыва</label>
                                <textarea name="text" class="form-control" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-pink">Отправить</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <p><em>Вы уже оставили отзыв.</em></p>
            <?php endif; ?>
        <?php elseif (!isset($_SESSION['user_id'])): ?>
            <p><a href="login.php">Войдите</a>, чтобы оставить отзыв.</p>
        <?php endif; ?>

        <div class="reviews-list">
            <?php if ($reviews->rowCount() == 0): ?>
                <p>Пока нет отзывов. Будьте первым!</p>
            <?php endif; ?>

            <?php while ($r = $reviews->fetch()): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong><?= htmlspecialchars($r['user_name']) ?></strong>
                            <small class="text-muted"><?= date('d.m.Y', strtotime($r['created_at'])) ?></small>
                        </div>
                        <div class="rating-stars mb-2"><?= str_repeat('⭐', $r['rating']) ?></div>
                        <p class="mb-0"><?= nl2br(htmlspecialchars($r['text'])) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<!-- Модальное окно для фото -->
<div class="modal fade" id="mediaModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <img src="" class="modal-img" id="modalImage" style="max-height: 90vh;">
        </div>
    </div>
</div>

<script>
    var mediaModal = document.getElementById('mediaModal');
    mediaModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var src = button.getAttribute('data-src');
        var modalImg = document.getElementById('modalImage');
        modalImg.src = src;
    });
</script>

<?php include 'footer.php'; ?>