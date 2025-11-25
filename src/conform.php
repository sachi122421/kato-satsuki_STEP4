<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>確認画面</title>
</head>
<body>

<h1>確認画面</h1>

<?php

$name = $_POST["name"];
$age = $_POST["age"];
$phone = $_POST["phone"];
$email = $_POST["email"];
$address = $_POST["address"];
$question = $_POST["question"];
$gender = $_POST["gender"];

$errors = [];

// 名前：ひらがな、カタカナ、漢字、英字のみ
if (!preg_match("/^[ぁ-んァ-ヶ一-龠a-zA-Z]+$/u", $name)) {
    $errors[] = "名前はひらがな、カタカナ、漢字、英字のみ使用できます。";
}

// 年齢：0〜150
if (!is_numeric($age) || $age < 0 || $age > 150) {
    $errors[] = "年齢は0から150の間で入力してください。";
}

// 電話番号：数字とハイフンのみ
if (!preg_match("/^[0-9\-]+$/", $phone)) {
    $errors[] = "電話番号は半角数字とハイフンのみ使用できます。";
}

// メールアドレス形式
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "メールアドレスの形式が正しくありません。";
}

// 住所：ひらがな、カタカナ、漢字、英字のみ
if (!preg_match("/^[ぁ-んァ-ヶ一-龠a-zA-Z0-9\- ー]+$/u", $address)) {
    $errors[] = "住所はひらがな、カタカナ、漢字、英字のみ使用できます。";
}

// エラーがある時
if (!empty($errors)) {
    echo "<h3>エラーがあります</h3>";
    foreach ($errors as $e) {
        echo "<p>" . $e . "</p>";
    }
    echo '<a href="form.php">戻る</a>';
    exit;
}

// エラーなし → 入力内容表示
?>

<p>名前：<?php echo $name; ?></p>
<p>年齢：<?php echo $age; ?></p>
<p>電話番号：<?php echo $phone; ?></p>
<p>メールアドレス：<?php echo $email; ?></p>
<p>住所：<?php echo $address; ?></p>
<p>質問：<?php echo $question; ?></p>
<p>性別：<?php echo $gender; ?></p>

<a href="form.php">戻る</a>

</body>
</html>