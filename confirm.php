<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>入力内容確認</title>
</head>
<body>
    <h1>入力内容確認</h1>
    <?php
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $address = $_POST['address'] ?? '';
    $question = $_POST['question'] ?? '';
    $gender = $_POST['gender'] ?? '';

    if ($name === '' || !preg_match('/^[ぁ-んァ-ヶー一-龠々A-Za-z]+$/u', $name)) {
        echo '<p>名前はひらがな、カタカナ、漢字、英字のみ使用できます。</p>';
        exit;
    }

    if (
        filter_var($age, FILTER_VALIDATE_INT) === false
        || $age < 0
        || $age > 150
    ) {
        echo '<p>年齢は0から150の間で入力してください。</p>';
        exit;
    }

    if ($phone === '' || !preg_match('/^[0-9-]+$/', $phone)) {
        echo '<p>電話番号は半角数字とハイフンのみ使用できます。</p>';
        exit;
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        echo '<p>メールアドレスの形式が正しくありません。</p>';
        exit;
    }

    if ($address === '' || !preg_match('/^[ぁ-んァ-ヶー一-龠々A-Za-z0-9-]+$/u', $address)) {
        echo '<p>住所はひらがな、カタカナ、漢字、英字、半角数字、ハイフンのみ使用できます。</p>';
        exit;
    }

    $items = [
        '名前' => $name,
        '年齢' => $age,
        '電話番号' => $phone,
        'メールアドレス' => $email,
        '住所' => $address,
        '質問' => $question,
        '性別' => $gender
    ];

    foreach ($items as $label => $value) {
        echo '<p>' . $label . '：'
            . htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
            . '</p>';
    }
    ?>
</body>
</html>