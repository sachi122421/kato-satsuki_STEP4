<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>書籍フォーム</title>
    <style>
        body {
            background-color: #f3f5f9;
            font-family: sans-serif;
            margin: 40px auto;
            padding: 20px;
            width: 60%;
            max-width: 700px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #ffffff;
        }

        h1 {
            text-align: center;
            color: #445a7c;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        label {
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #aaa;
            border-radius: 5px;
        }

        input[type="submit"] {
            margin-top: 15px;
            padding: 10px;
            background-color: #556b8e;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            opacity: 0.9;
        }

        .error {
            color: red;
            font-size: 0.9em;
        }

    </style>
</head>

<body>

    <h1>書籍貸出フォーム</h1>

    <?php
        // エラーメッセージの初期化
        $errors = [];

        // POST送信時のみバリデーション
        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            // 利用者名：日本語 or 英字 or スペース
            if (empty($_POST["user_name"])) {
                $errors[] = "利用者名を入力してください。";
            } else if (!preg_match("/^[ぁ-んァ-ヶ一-龠a-zA-Z\s]+$/u", $_POST["user_name"])) {
                $errors[] = "利用者名は日本語または英字のみで入力してください。";
            }

            // 書籍タイトル：必須
            if (empty($_POST["book_title"])) {
                $errors[] = "書籍タイトルを入力してください。";
            }

            // 図書コード：英字のみ／10文字以内
            if (empty($_POST["book_code"])) {
                $errors[] = "図書コードを入力してください。";
            } else if (!preg_match("/^[a-zA-Z]{1,10}$/", $_POST["book_code"])) {
                $errors[] = "図書コードは英字のみで10文字以内で入力してください。";
            }

            // 貸出期間：整数で 1〜30 日
            if (empty($_POST["lend_days"])) {
                $errors[] = "貸出期間を入力してください。";
            } else if (!filter_var($_POST["lend_days"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 30]])) {
                $errors[] = "貸出期間は1〜30日の間の整数で入力してください。";
            }

            // エラーがなければ display_book.php へ送信
            if (empty($errors)) {
                header("Location: display_book.php");
                exit;
            }
        }
    ?>

    <!-- エラーメッセージ表示 -->
    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $err): ?>
                <p><?php echo htmlspecialchars($err, ENT_QUOTES, "UTF-8"); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">

        <label for="user_name">利用者名（必須）</label>
        <input type="text" name="user_name" id="user_name" value="<?php echo $_POST['user_name'] ?? '';?>">

        <label for="book_title">書籍タイトル（必須）</label>
        <input type="text" name="book_title" id="book_title" value="<?php echo $_POST['book_title'] ?? '';?>">

        <label for="book_code">図書コード（英字のみ/10文字以内）</label>
        <input type="text" name="book_code" id="book_code" value="<?php echo $_POST['book_code'] ?? '';?>">

        <label for="lend_days">貸出期間（日数 1〜30）</label>
        <input type="number" name="lend_days" id="lend_days" min="1" max="30" value="<?php echo $_POST['lend_days'] ?? '';?>">

        <label for="note">備考</label>
        <textarea name="note" id="note" rows="4"><?php echo $_POST['note'] ?? '';?></textarea>

        <input type="submit" value="送信">

    </form>

</body>
</html>
