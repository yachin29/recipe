<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>レシピ｜削除ページ</title>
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
    echo '<p class="error">IDを正しく入力してください。</p>';
    exit;
} 
try { 
    $id = (int)$_GET['id'];
    $dbh = new PDO('mysql:host=localhost;dbname=db1;charset=utf8', $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = 'DELETE FROM recipes WHERE id = ?';
    $stmt = $dbh->prepare($sql);
    $stmt->bindValue(1, $id, PDO::PARAM_INT);
    $stmt->execute();
    $dbh = null;
    echo '<p class="error">ID: ' . htmlspecialchars($id, ENT_QUOTES) . 'の削除が完了しました。</p>';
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