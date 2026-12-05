<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Дозволено лише надсилання форми методом POST.');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$questions = [
    'Періодичність використання комп’ютера' => trim($_POST['q1'] ?? ''),
    'Основна мета використання' => trim($_POST['q2'] ?? ''),
    'Операційна система' => trim($_POST['q3'] ?? ''),
    'Цікавий напрям ІТ' => trim($_POST['q4'] ?? ''),
];
$comment = trim($_POST['comment'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Перевірте ім’я та правильність email.');
}
foreach ($questions as $answer) {
    if ($answer === '') {
        http_response_code(400);
        exit('Будь ласка, дайте відповідь на всі обов’язкові питання.');
    }
}

$submittedAt = new DateTimeImmutable('now');
$data = [
    'name' => $name,
    'email' => $email,
    'answers' => $questions,
    'comment' => $comment,
    'submitted_at' => $submittedAt->format('d.m.Y H:i:s'),
];

$directory = __DIR__ . '/survey';
if (!is_dir($directory) && !mkdir($directory, 0775, true)) {
    http_response_code(500);
    exit('Не вдалося створити папку для відповідей.');
}
$fileName = 'response_' . $submittedAt->format('Y-m-d_H-i-s') . '_' . bin2hex(random_bytes(3)) . '.json';
$filePath = $directory . '/' . $fileName;
$json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

if ($json === false || file_put_contents($filePath, $json . PHP_EOL, LOCK_EX) === false) {
    http_response_code(500);
    exit('Не вдалося зберегти відповідь. Перевірте права доступу до папки survey.');
}

$pageTitle = 'Відповідь збережено';
include __DIR__ . '/includes/header.php';
?>
<main class="container result">
    <h1>Дякуємо за участь!</h1>
    <p>Вашу відповідь успішно збережено.</p>
    <p><strong>Дата заповнення:</strong> <?= h($data['submitted_at']) ?></p>
    <p><strong>Ім’я:</strong> <?= h($name) ?></p>
    <p><strong>Email:</strong> <?= h($email) ?></p>
    <h2>Ваші відповіді</h2>
    <ul>
        <?php foreach ($questions as $question => $answer): ?>
            <li><strong><?= h($question) ?>:</strong> <?= h($answer) ?></li>
        <?php endforeach; ?>
    </ul>
    <?php if ($comment !== ''): ?>
        <p><strong>Коментар:</strong> <?= h($comment) ?></p>
    <?php endif; ?>
    <a class="back-link" href="index.php">Повернутися до анкети</a>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
