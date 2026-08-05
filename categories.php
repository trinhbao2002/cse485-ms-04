<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$pdo = db();
$error = '';
$name = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        if ($name === '') {
            $error = 'Ten danh muc khong duoc de trong.';
        } elseif (mb_strlen($name) > 100) {
            $error = 'Ten danh muc toi da 100 ky tu.';
        } else {
            try {
                $stmt = $pdo->prepare('INSERT INTO categories (name, description) VALUES (:name, :description)');
                $stmt->execute([
                    ':name' => $name,
                    ':description' => $description !== '' ? $description : null,
                ]);
                redirect('categories.php?message=created');
            } catch (PDOException $e) {
                $error = $e->getCode() === '23000'
                    ? 'Ten danh muc da ton tai.'
                    : 'Khong the them danh muc. Vui long thu lai.';
            }
        }
    }

    if ($action === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false || $id === null) {
            $error = 'ID danh muc khong hop le.';
        } else {
            $stmt = $pdo->prepare('DELETE FROM categories WHERE id = :id');
            $stmt->execute([':id' => $id]);
            redirect('categories.php?message=' . ($stmt->rowCount() ? 'deleted' : 'not-found'));
        }
    }
}

$messages = [
    'created' => 'Da them danh muc thanh cong.',
    'updated' => 'Da cap nhat danh muc thanh cong.',
    'deleted' => 'Da xoa danh muc thanh cong.',
    'not-found' => 'Danh muc khong ton tai hoac da bi xoa.',
];
$message = $messages[$_GET['message'] ?? ''] ?? '';
$categories = $pdo->query('SELECT id, name, description, created_at FROM categories ORDER BY id DESC')->fetchAll();
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quan ly danh muc</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <header><p class="eyebrow">MINISHOP CSE485</p><h1>Quan ly danh muc</h1></header>

    <?php if ($message !== ''): ?><p class="notice success"><?= h($message) ?></p><?php endif; ?>
    <?php if ($error !== ''): ?><p class="notice error"><?= h($error) ?></p><?php endif; ?>

    <section class="card">
        <h2>Them danh muc</h2>
        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
            <input type="hidden" name="action" value="create">
            <label>Ten danh muc<input name="name" value="<?= h($name) ?>" maxlength="100" required></label>
            <label>Mo ta<textarea name="description" rows="3"><?= h($description) ?></textarea></label>
            <button type="submit">Them danh muc</button>
        </form>
    </section>

    <section class="card">
        <div class="section-heading"><h2>Danh sach</h2><span><?= count($categories) ?> danh muc</span></div>
        <?php if ($categories === []): ?>
            <p>Chua co danh muc nao.</p>
        <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>ID</th><th>Ten</th><th>Mo ta</th><th>Ngay tao</th><th>Thao tac</th></tr></thead>
            <tbody><?php foreach ($categories as $category): ?><tr>
                <td><?= (int) $category['id'] ?></td>
                <td><strong><?= h($category['name']) ?></strong></td>
                <td><?= h($category['description']) ?></td>
                <td><?= h($category['created_at']) ?></td>
                <td class="actions">
                    <a class="button secondary" href="edit.php?id=<?= (int) $category['id'] ?>">Sua</a>
                    <form method="post" onsubmit="return confirm('Ban co chac muon xoa danh muc nay?');">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                        <button class="danger" type="submit">Xoa</button>
                    </form>
                </td>
            </tr><?php endforeach; ?></tbody>
        </table></div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
