<?php
require __DIR__ . '/config.php';

$pdo = get_pdo();
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $age = (int) ($_POST['age'] ?? 0);
        $level = $_POST['level'] ?? 'Beginner';
        $notes = trim($_POST['notes'] ?? '');

        if ($name === '' || $age < 5 || $age > 18 || !in_array($level, $levels, true)) {
            $error = 'Please enter a name, an age between 5 and 18, and a valid level.';
        } else {
            // Prepared statement: values are sent separately, so SQL injection is not possible.
            $stmt = $pdo->prepare(
                'INSERT INTO students (name, age, level, notes) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$name, $age, $level, $notes === '' ? null : $notes]);
            header('Location: index.php');
            exit;
        }
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
        $stmt->execute([(int) ($_POST['id'] ?? 0)]);
        header('Location: index.php');
        exit;
    }
}

$students = $pdo->query('SELECT * FROM students ORDER BY created_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Class Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Class Students</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="action" value="add">
        <input name="name" placeholder="Student name" required>
        <input name="age" type="number" min="5" max="18" placeholder="Age" required>
        <select name="level">
            <?php foreach ($levels as $l): ?>
                <option><?= e($l) ?></option>
            <?php endforeach; ?>
        </select>
        <input name="notes" placeholder="Notes (optional)">
        <button type="submit">Add</button>
    </form>

    <table>
        <tr><th>Name</th><th>Age</th><th>Level</th><th>Notes</th><th></th></tr>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?= e($s['name']) ?></td>
                <td><?= (int) $s['age'] ?></td>
                <td><?= e($s['level']) ?></td>
                <td><?= e((string) $s['notes']) ?></td>
                <td>
                    <form method="post" onsubmit="return confirm('Delete this student?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$students): ?>
            <tr><td colspan="5">No students yet.</td></tr>
        <?php endif; ?>
    </table>
</main>
</body>
</html>
