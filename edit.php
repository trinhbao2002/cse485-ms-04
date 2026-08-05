<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    http_response_code(404);
    exit('Danh muc khong hop le.');
}

$pdo = db();
$stmt = $pdo->prepare('SELECT id, name, description FROM categories WHERE id = :id');
$stmt->execute([':id' => $id]);
$category = $stmt->fetch();
if (!$category) {
    http_response_code(404);
    exit('Khong tim thay danh muc.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $category['name'] = $name;
    $category['description'] = $description;

    if ($name === '') {
        $error = 'Ten danh muc khong duoc de trong.';
    } elseif (mb_strlen($name) > 100) {
        $error = 'Ten danh muc toi da 100 ky tu.';
    } else {
        try {
            $update = $pdo->prepare('UPDATE categories SET name = :name, description = :description WHERE id = :id');
            $update->execute([
                ':name' => $name,
                ':description' => $description !== '' ? $description : null,
                ':id' => $id,
            ]);
            redirect('categories.php?message=updated');
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000'
                ? 'Ten danh muc da ton tai.'
                : 'Khong the cap nhat danh muc. Vui long thu lai.';
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sua danh muc</title><link rel="stylesheet" href="style.css">
</head>
<body><main class="container narrow">
    <header><p class="eyebrow">MINISHOP CSE485</p><h1>Sua danh muc #<?= (int) $category['id'] ?></h1></header>
    <?php if ($error !== ''): ?><p class="notice error"><?= h($error) ?></p><?php endif; ?>
    <section class="card"><form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <label>Ten danh muc<input name="name" value="<?= h($category['name']) ?>" maxlength="100" required></label>
        <label>Mo ta<textarea name="description" rows="4"><?= h($category['description']) ?></textarea></label>
        <div class="actions"><button type="submit">Cap nhat</button><a class="button secondary" href="categories.php">Quay lai</a></div>
    </form></section>
</main></body>
</html>
