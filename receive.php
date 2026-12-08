<?php
//postで送信されたデータを受け取り、変数に代入
$recipe_name = htmlspecialchars($_POST['recipe_name'], ENT_QUOTES);
$category = $_POST['category'];
$difficulty = $_POST['difficulty'];
$budget = $_POST['budget'];
$howto = nl2br(htmlspecialchars($_POST['howto'], ENT_QUOTES));

// 画像の一時保存処理
$tmp_image_name = '';
if (isset($_FILES['recipe_image']) && $_FILES['recipe_image']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['recipe_image']['name'], PATHINFO_EXTENSION);
    $tmp_image_name = 'tmp_' . date('YmdHis') . '_' . uniqid() . '.' . $ext;
    
    $tmp_dir = __DIR__ . '/uploads/tmp/';
    if (!is_dir($tmp_dir)) {
        mkdir($tmp_dir, 0755, true);
    }
    move_uploaded_file($_FILES['recipe_image']['tmp_name'], $tmp_dir . $tmp_image_name);
}


?>
<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>レシピアプリ（仮）|確認ページ</title>
</head>
<body>

<!-- ここにheader.phpを呼び出す -->
<?php include __DIR__.'/header.php';?>

<main>
<h2>確認画面</h2>

料理名：
<?php echo $recipe_name; ?>
<br>
カテゴリ：
<?php
echo match ($category) {
  '1', 1 => '和食',
  '2', 2 => '中華',
  '3', 3 => '洋食',
  default => '未選択',
}
?>
<br>
難易度：
<?php
echo match ($difficulty) {
  '1', 1 => '簡単',
  '2', 2 => '普通',
  '3', 3 => '難しい',
  default => '未選択',
}
?>
<br>
予算：
<?php echo $budget; ?>円
<br>
作り方
<?php echo $howto; ?>
<br>
料理の画像
<?php if (!empty($tmp_image_name) && file_exists(__DIR__ . '/uploads/tmp/' . $tmp_image_name)): ?>
  <img src="uploads/tmp/<?php echo htmlspecialchars($tmp_image_name, ENT_QUOTES); ?>" alt="料理画像" style="max-width:300px; height:auto;">
<?php else: ?>
  画像なし
<?php endif; ?>



<form action="add.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="recipe_name" value="<?php echo $recipe_name; ?>">
<input type="hidden" name="category" value="<?php echo $category; ?>">
<input type="hidden" name="difficulty" value="<?php echo $difficulty; ?>">
<input type="hidden" name="budget" value="<?php echo $budget; ?>">
<input type="hidden" name="howto" value="<?php echo $howto; ?>">
<!-- 一時保存した画像ファイル名を hidden で add.php へ送信 -->
<input type="hidden" name="tmp_image_name" value="<?php echo htmlspecialchars($tmp_image_name, ENT_QUOTES); ?>">

<button type="submit" class="button-54">送信する</button>
<button type="button" onclick="history.back()" class="button-1">戻る</button>

</form>



</main>

<!-- ここにfooter.phpを呼び出す -->
<?php include __DIR__.'/footer.php';?>


</body>
</html>