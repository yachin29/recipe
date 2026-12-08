<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>レシピ仮｜編集ページ</title>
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


if (!isset($_GET['id'])) {
    echo 'IDが入力されていません。';
    exit;
}
if (!preg_match('/\A[0-9]{1,4}\z/', $_GET['id'])) {
    echo 'IDを正しく入力してください';
    exit;
}
$id = (int)$_GET['id'];
if (($id < 1) || ($id) > 1000 ) {
    echo 'IDが範囲外です。';
    exit;
}
try {
    $dbh = new PDO('mysql:host=localhost;dbname=db1;charset=utf8', $user, $pass);
    $dbh->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = 'SELECT * FROM recipes WHERE id = ?';
    $stmt = $dbh->prepare($sql);
    $stmt->bindValue(1, $id, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $dbh = null;
} catch (PDOException $e) {
    echo 'エラー発生: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '<br>';
    exit;
}
?>





<h2>レシピの編集</h2>
    <form method="post" action="update.php?id=<?= htmlspecialchars($result['id'], ENT_QUOTES, 'UTF-8') ?>" enctype="multipart/form-data">
        料理名：<input type="text" name="recipe_name" value="<?= htmlspecialchars($result['recipe_name'], ENT_QUOTES, 'UTF-8') ?>"><br>
        カテゴリ：
        <select name="category">
            <option hidden>選択してください</option>
            <option value="1" <?php if ($result['category'] === 1) echo 'selected' ?>>和食</option>
            <option value="2" <?php if ($result['category'] === 2) echo 'selected' ?>>中華</option>
            <option value="3" <?php if ($result['category'] === 3) echo 'selected' ?>>洋食</option>
        </select>
        <br>
        難易度：
        <input type="radio" name="difficulty" value="1" <?php if ($result['difficulty'] === 1) echo 'checked' ?>>簡単
        <input type="radio" name="difficulty" value="2" <?php if ($result['difficulty'] === 2) echo 'checked' ?>>普通
        <input type="radio" name="difficulty" value="3" <?php if ($result['difficulty'] === 3) echo 'checked' ?>>難しい
        <br>
        予算：<input type="number" name="budget" value="<?= htmlspecialchars($result['budget'], ENT_QUOTES, 'UTF-8') ?>">円
        <br>
        作り方：
        <textarea name="howto" cols="40" rows="4" maxlength="320"><?= htmlspecialchars($result['howto'], ENT_QUOTES, 'UTF-8') ?></textarea>
        <br>
        <br>
        料理の画像：<br>
        <?php if (!empty($result['image_name']) && file_exists(__DIR__ . '/uploads/' . $result['image_name'])): ?>
            <p>現在の画像</p>
            <img src="uploads/<?= htmlspecialchars($result['image_name'], ENT_QUOTES, 'UTF-8') ?>" alt="料理画像" style="max-width:300px; height:auto;"><br>
        <?php else: ?>
            <p>画像なし</p>
        <?php endif; ?>
        <p>新しい画像をアップロード（変更する場合のみ）：</p>
        <input type="file" name="recipe_image" accept="image/*"><br>
        <input type="hidden" name="existing_image_name" value="<?= htmlspecialchars($result['image_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

        <br>
        <button type="submit">編集する</button>
    </form>



</main>

<!-- ここにfooter.phpを呼び出す -->
<?php include __DIR__.'/footer.php';?>
</body>
</html>