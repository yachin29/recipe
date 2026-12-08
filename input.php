<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>レシピアプリ（仮）|入力ページ</title>
</head>
<body>

<!-- ここにheader.phpを呼び出す -->
<?php include __DIR__.'/header.php';?>

<main>
<h2>入力画面</h2>
<form action="receive.php" method="post" enctype="multipart/form-data">
料理名：<input type="text" name="recipe_name" required placeholder="料理名を記入して下さい">
<br>
カテゴリ：
<select name="category" required>
<option hidden>選択して下さい</option>
<option value="1">和食</option>
<option value="2">中華</option>
<option value="3">洋食</option>
</select>
<br>
難易度：
<label for="list-1">
<input type="radio" name="difficulty" id="list-1" value="1" required>簡単
</label>

<label for="list-2">
<input type="radio" name="difficulty" id="list-2" value="2" required checked>普通
</label>

<label for="list-3">
<input type="radio" name="difficulty" id="list-3" value="3" required>難しい
</label>
<br>
予算：<input type="number" name="budget" min="1" max="99999" required>円
<br>
作り方：
<textarea name="howto" cols="40" rows="4" maxlength="320" required></textarea>
<br>
料理の画像：
<input type="file" name="recipe_image" accept="image/*">

<button type="submit">確認する</button>
</form>
</main>

<!-- ここにfooter.phpを呼び出す -->
<?php include __DIR__.'/footer.php';?>


</body>
</html>