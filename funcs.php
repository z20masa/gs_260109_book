<?php

// funcs.phpファイルで全体の関数を指定する
// select.php 37行目のXSS（クロスサイトスクリプティング）対策として、関数h を指定、対策。
// $strを htmlspecialcharsとして、外で使えるようにreturnで返す。

function h($str){
    return htmlspecialchars($str,ENT_QUOTES);
}
