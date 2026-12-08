<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>レシピアプリ（仮）|送信ページ</title>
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


$recipe_name = $_POST['recipe_name'];
$howto = $_POST['howto'];
$category = (int)$_POST['category'];
$difficulty = (int)$_POST['difficulty'];
$budget = (int)$_POST['budget'];


// 一時画像の正式保存処理
$image_name = null;
if (!empty($_POST['tmp_image_name'])) {
    $tmp_image_name = basename($_POST['tmp_image_name']);
    $tmp_file_path = __DIR__ . '/uploads/tmp/' . $tmp_image_name;
    
if (file_exists($tmp_file_path)) {
    // "tmp_" の接頭辞を取って正式なファイル名にする
    $image_name = preg_replace('/^tmp_/', '', $tmp_image_name);
    $target_dir = __DIR__ . '/uploads/';
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    // 一時フォルダから正規フォルダへ移動
    rename($tmp_file_path, $target_dir . $image_name);
 }
}

try {
    $dbh = new PDO('mysql:host=localhost;dbname=db1;charset=utf8', $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = 'INSERT INTO recipes (recipe_name, category, difficulty, budget, howto, image_name) VALUES (?, ?, ?, ?, ?, ?)';
    $stmt = $dbh->prepare($sql);
    $stmt->bindValue(1, $recipe_name, PDO::PARAM_STR);
    $stmt->bindValue(2, $category, PDO::PARAM_INT);
    $stmt->bindValue(3, $difficulty, PDO::PARAM_INT);
    $stmt->bindValue(4, $budget, PDO::PARAM_INT);
    $stmt->bindValue(5, $howto, PDO::PARAM_STR);
    $stmt->bindValue(6, $image_name, PDO::PARAM_STR);
    $stmt->execute();
    $dbh = null;
    echo'<p class="thanks">レシピの登録が完了しました。</p>';
    echo '<a href="input.php" class="to-home">入力画面に戻る</a>';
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