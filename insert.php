<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);


$db_name = '';       // データベース名
$db_host = '';       // DBホスト
$db_id   = '';       // ユーザー名(さくらサーバはDB名と同一)
$db_pw   = '';       // パスワードxamppはパスワード無し




//1. POSTデータ取得
$book_name = $_POST["book_name"];
$author = $_POST["author"];
$rating = $_POST["rating"];
$url = $_POST["url"];
$book_content = $_POST["book_content"];
// $date = $_POST["date"];

//2. DB接続します
try {
  //ID:'root', Password: xamppは 空白 ''
  
//①ローカル
// $pdo = new PDO('mysql:dbname=gs_db_kadai;charset=utf8;host=localhost','root','');  //ローカル
//  } catch (PDOException $e) {
//   exit('DBConnectError:'.$e->getMessage());
// }

//②本番
  $pdo = new PDO('mysql:dbname=' . $db_name . ';host=' . $db_host . ';charset=utf8', $db_id, $db_pw);
  } catch (PDOException $e) {
      exit('DBConnectError' . $e->getMessage());
}


//３．データ登録SQL作成

// 1. SQL文を用意
$stmt = $pdo->prepare("INSERT INTO gs_bm_table(id, rating, book_name, author, url, book_content, date)VALUES(NULL, :rating, :book_name, :author, :url, :book_content, now() )");

//  2. バインド変数を用意
// Integer 数値の場合 PDO::PARAM_INT
// String文字列の場合 PDO::PARAM_STR

$stmt->bindValue(':book_name', $book_name, PDO::PARAM_STR);
$stmt->bindValue(':author', $author, PDO::PARAM_STR);
$stmt->bindValue(':rating', $rating, PDO::PARAM_STR);
$stmt->bindValue(':url', $url, PDO::PARAM_STR);
$stmt->bindValue(':book_content', $book_content, PDO::PARAM_STR);

//  3. 実行
$status = $stmt->execute();

//４．データ登録処理後
if($status === false){
  //SQL実行時にエラーがある場合（エラーオブジェクト取得して表示）
  $error = $stmt->errorInfo();
  exit('ErrorMessage:'.$error[2]);
} else{
  //５．index.phpへリダイレクト
  header("Location: index.php");
}
?>
