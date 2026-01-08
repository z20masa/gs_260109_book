<?php

// function h($str){
//     return htmlspecialchars($str,ENT_QUOTES);
// }
require_once('funcs.php');


//1.  DB接続します

// use LDAP\Result;

//本番環境設定
$db_name = '';       // データベース名
$db_host = '';       // DBホスト
$db_id   = '';       // ユーザー名(さくらサーバはDB名と同一)
$db_pw   = '';       // パスワードxamppはパスワード無し




try {
  //Password:MAMP='root',XAMPP=''
  
//①ローカル
//   $pdo = new PDO('mysql:dbname=gs_db_kadai;charset=utf8;host=localhost','root',''); 
//  } catch (PDOException $e) {
//   exit('DBConnectError'.$e->getMessage());
// }

//②本番
    $pdo = new PDO('mysql:dbname=' . $db_name . ';host=' . $db_host . ';charset=utf8', $db_id, $db_pw);
    } catch (PDOException $e) {
        exit('DBConnectError' . $e->getMessage());
}

$count_stmt = $pdo->prepare("SELECT count(*) FROM gs_bm_table");
$count_status = $count_stmt->execute();
$count = $count_stmt->fetchColumn();


//２．データ取得SQL作成
$stmt = $pdo->prepare("SELECT * FROM gs_bm_table");
$status = $stmt->execute();

//３．データ表示
$view="";
if ($status==false) {
    //execute（SQL実行時にエラーがある場合）
  $error = $stmt->errorInfo();
  exit("ErrorQuery:".$error[2]);

}else{
  //Selectデータの数だけ自動でループしてくれる
  //FETCH_ASSOC=http://php.net/manual/ja/pdostatement.fetch.php
  while( $result = $stmt->fetch(PDO::FETCH_ASSOC)){
    $view .= '<p>';
    $view .= $result['date'] . '  ' .  h($result['book_name'])  .'  ' .  h($result['author']) . '  ' . h($result['rating']) . '  ' . h($result['url']) . '  ' . h($result['book_content'] );
    $view .= '</p>';
  }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> 📚 MY BOOK Memo 📚 </title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- 装飾要素 -->
    <div class="decoration"></div>
    <div class="decoration"></div>

    <!-- ヘッダー -->
    <header class="header">
        <div class="nav-container">
            <a href="#" class="logo">
                <i class="fas fa-chart-bar"></i>
                読了一覧
            </a>
            <a href="index.php" class="nav-link">
                <i class="fas fa-plus"></i>
                登録画面へ
            </a>
        </div>
    </header>

    <!-- メインコンテンツ -->
    <main class="main-container">
        <div class="content-card">
            <h1 class="page-title">📚 MY BOOK Memo 📚</h1>
            <p class="page-subtitle">書籍一覧</p>
            
            <div class="data-container">
                <?php if(empty($view)): ?>
                    <!-- もし $view データがない場合の表示 -->
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <p>まだデータがありません</p>
                        <p style="margin-top: 0.5rem; font-size: 0.9rem; color: #999;">
                            最初の登録をしてみましょう！
                        </p>
                    </div>
                <?php else: ?>
                    <!-- もし $view データが存在する場合 -->
                    <?= $view ?>
                <?php endif; ?>
                <p>合計件数: <?= $count ?></p>
            </div>
        </div>
    </main>
</body>

</html>