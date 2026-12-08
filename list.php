<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>レシピ仮｜一覧ページ</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://unpkg.com/scroll-hint@latest/css/scroll-hint.css">
</head>
<body>
<!-- ここにheader.phpを呼び出す -->
<?php include __DIR__.'/header.php';?>

<main>
<h2>登録レシピ一覧</h2>

<div class="table-wrapper js-scrollable">

<table class="recipe-table">
<tr><th>ID</th><th>料理名</th><th>カテゴリ</th><th>難易度</th><th>予算</th><th></th><th></th><th></th></tr>

<?php
//データベースと接続する
 include __DIR__.'/config.php';

$user = db_user;
$pass = db_pass;「・
try {
  $dbh = new PDO('mysql:host=localhost;dbname=db1;charset=utf8', $user, $pass);
  $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  //データベースからデータを取り出す
  $sql = 'SELECT * FROM recipes';
  $stmt = $dbh->query($sql);
  $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

  foreach($result as $row){
echo '<tr>' . PHP_EOL;
echo '<td>' . $row['id'] . '</td>' . PHP_EOL;
echo '<td>' . htmlspecialchars($row['recipe_name'], ENT_QUOTES) . '</td>' . PHP_EOL;
echo '<td>' . 
match ($row['category']) {
1 => '和食',
2 => '中華',
3 => '洋食',
default => '不明'
} . '</td>' . PHP_EOL;

echo '<td>' .
match ($row['difficulty']) {
1 => '簡単',
2 => '普通',
3 => '難しい',
default => '不明'
} . '</td>' . PHP_EOL;

echo '<td>' . htmlspecialchars($row['budget'], ENT_QUOTES) . '</td>' . PHP_EOL;

echo '<td>' . PHP_EOL;
echo '<a class="table-btn" href="detail.php?id='.htmlspecialchars($row['id'],ENT_QUOTES).'">詳細</a>' . PHP_EOL;
echo '</td>' . PHP_EOL;

echo '<td>' . PHP_EOL;
echo '<a class="table-btn" href="edit.php?id='.htmlspecialchars($row['id'],ENT_QUOTES).'">編集</a>' . PHP_EOL;
echo '</td>' . PHP_EOL;

echo '<td>' . PHP_EOL;
echo '<a class="table-btn" href="delete.php?id='.$row['id'].'">削除</a>' . PHP_EOL;
echo '</td>' . PHP_EOL;

echo '</tr>' . PHP_EOL;
}
$dbh = null;  
} catch(PDOException $e){
echo 'エラー発生: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES) . '<br>';
exit;
}

?>






</table>

</div>

</main>

<!-- ここにfooter.phpを呼び出す -->
<?php include __DIR__.'/footer.php';?>



<script src="https://unpkg.com/scroll-hint@latest/js/scroll-hint.min.js"></script>
<script>
window.addEventListener('DOMContentLoaded', function () {
new ScrollHint('.js-scrollable',{
i18n:{
scrollable:'スクロールできます'
}
});
});
</script>
</body>
</html>