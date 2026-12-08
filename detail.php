<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>レシピ｜詳細ページ</title>
</head>
<body>
<!-- ここにheader.phpを呼び出す -->
<?php include __DIR__.'/header.php';?>
<main>
<?php
//データベースと接続する
 include __DIR__.'/config.php';

$user = db_user;
$pass = db_pass;


if (empty($_GET['id'])) {
echo 'IDを正しく入力してください。';
exit;
}
try {
$id = (int)$_GET['id'];
$dbh = new PDO('mysql:host=localhost;dbname=db1;charset=utf8', $user, $pass);
$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sql = 'SELECT * FROM recipes WHERE id = ?';
$stmt = $dbh->prepare($sql);
$stmt->bindValue(1, $id, PDO::PARAM_INT);
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);
echo '<dt>料理名</dt>' . PHP_EOL;
echo '<dd>'.htmlspecialchars($result['recipe_name'], ENT_QUOTES).'</dd>' . PHP_EOL;

// 画像表示
    echo '<dt>料理の画像</dt>' . PHP_EOL;
    echo '<dd>';
    if (!empty($result['image_name']) && file_exists(__DIR__ . '/uploads/' . $result['image_name'])) {
        echo '<img src="uploads/' . htmlspecialchars($result['image_name'], ENT_QUOTES) . '" alt="料理画像" style="max-width:300px; height:auto;">';
    } else {
        echo '画像はありません';
    }
    echo '</dd>' . PHP_EOL;

echo '<dt>カテゴリ</dt>'.  PHP_EOL;
echo '<dd>'.
match ($result['category']) {
1 => '和食',
2 => '中華',
3 => '洋食',
} . '</dd>' . PHP_EOL;
echo '<dt>予算</dt>' . PHP_EOL;
echo '<dd>' . htmlspecialchars($result['budget'],ENT_QUOTES) . '</dd>' . PHP_EOL;
echo '<dt>難易度</dt>' . PHP_EOL;
echo '<dd>' .
match ($result['difficulty']) {
1 => '簡単',
2 => '普通',
3 => '難しい',
} . '</dd>' . PHP_EOL;
echo '<dt>作り方</dt>' . PHP_EOL;
echo '<dd>' . nl2br(htmlspecialchars($result['howto'], ENT_QUOTES)) . '</dd>' . PHP_EOL;
$dbh = null;
} catch (PDOException $e) {
echo 'エラー発生: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES) . '<br>';
exit;
}
?>


</main>
<!-- ここにfooter.phpを呼び出す -->
<?php include __DIR__.'/footer.php';?>

</body>
</html>