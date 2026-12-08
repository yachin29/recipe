<?php

// .envファイルを読み込み、改行と空行を無視して環境変数に設定
foreach (file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
// envファイルのコメントアウト行を無視する
if ($line[0] != '#') putenv(str_replace(' ', '', $line));
}

//データベース接続情報
define('db_user', getenv('DB_USER'));
define('db_pass', getenv('DB_PASS'));





?>