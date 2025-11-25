<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 必須項目
$required_fields = ['user_name', 'book_title', 'book_code', 'lend_days'];

$errors = [];

// POST送信時のみチェック
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $errors[] = $field . ' が未入力です。';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>入力確認</title>
</head>
<body>
    <h1>入力確認ページ</h1>

    <?php if (!empty($errors)) : ?>
        <div style="color:red;">
            <ul>
                <?php foreach ($errors as $err) : ?>
                    <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <p><a href="form_book.php">戻る</a></p>
    <?php else : ?>
        <p>全ての必須項目が入力されています。</p>
        <!-- ここで display_book.php へ POST 送信する処理など -->
    <?php endif; ?>

</body>
</html>
