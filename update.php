<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>レシピ仮｜更新ページ</title>
</head>
<body>
<!-- ここにheader.phpを呼び出す -->
<?php include __DIR__.'/header.php';?>

<main>
<?php

$user = 'root';
$pass = 'root';


if (!isset($_GET['id'])) {
    echo 'IDが入力されていません。';
    exit;
}
if (!preg_match('/\A[0-9]{1,4}\z/', $_GET['id'])) {
    echo 'IDを正しく入力してください';
    exit;
}
$id = (int) $_GET['id'];
if (($id < 1) || ($id) > 1000 ) {
    echo 'IDが範囲外です。';
    exit;
}
$error = require 'error_chk.php';
if (!empty($error)) {
    foreach($error as $value) {
        echo $value . '<br>' . PHP_EOL;
    }
    exit;
}
$recipe_name = $_POST['recipe_name'];
$howto = $_POST['howto'];
$category = (int) $_POST['category'];
$difficulty = (int) $_POST['difficulty'];
$budget = (int) $_POST['budget'];

$image_name = $_POST['existing_image_name'] ?? null;

// 新しい画像がアップロードされた場合のみ処理
if (isset($_FILES['recipe_image']) && $_FILES['recipe_image']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['recipe_image']['name'], PATHINFO_EXTENSION);
    $image_name = date('YmdHis') . '_' . uniqid() . '.' . $ext;
    
    $target_dir = __DIR__ . '/uploads/';
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    move_uploaded_file($_FILES['recipe_image']['tmp_name'], $target_dir . $image_name);
}

try {
    $dbh = new PDO('mysql:host=localhost;dbname=db1;charset=utf8', $user, $pass);
    $dbh->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = 'UPDATE recipes SET recipe_name = ?, category = ?, difficulty = ?, budget = ?, howto = ?, image_name = ? WHERE id = ?';
    $stmt = $dbh->prepare($sql);
    $stmt->bindValue(1, $recipe_name, PDO::PARAM_STR);
    $stmt->bindValue(2, $category, PDO::PARAM_INT);
    $stmt->bindValue(3, $difficulty, PDO::PARAM_INT);
    $stmt->bindValue(4, $budget, PDO::PARAM_INT);
    $stmt->bindValue(5, $howto, PDO::PARAM_STR);
    $stmt->bindValue(6, $image_name, PDO::PARAM_STR);
    $stmt->bindValue(7, $id, PDO::PARAM_INT);
    $stmt->execute();
    $dbh = null;
    echo 'ID: ' . htmlspecialchars($id,ENT_QUOTES,'UTF-8') . 'レシピの更新が完了しました。<br>';
 
} catch (PDOException $e) {
    echo 'エラー発生: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '<br>';
    exit;
}
?>

</main>

<!-- ここにfooter.phpを呼び出す -->
<?php include __DIR__.'/footer.php';?>
</body>
</html>