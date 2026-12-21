<?php
require __DIR__.'/database.php';
if(empty($_SESSION['member']['member_id']))json_response(['success'=>false,'message'=>'請先登入會員才能收藏。'],401);
require_post();$d=request_data();$type=(string)($d['item_type']??'');$key=trim((string)($d['item_key']??''));if(!in_array($type,['attraction','product'],true)||$key==='')json_response(['success'=>false,'message'=>'收藏資料不正確。'],422);
$mid=(int)$_SESSION['member']['member_id'];$q=$pdo->prepare('SELECT favorite_id FROM member_favorites WHERE member_id=? AND item_type=? AND item_key=?');$q->execute([$mid,$type,$key]);$row=$q->fetch();
if($row){$pdo->prepare('DELETE FROM member_favorites WHERE favorite_id=?')->execute([$row['favorite_id']]);json_response(['success'=>true,'favorited'=>false]);}
$pdo->prepare('INSERT INTO member_favorites(member_id,item_type,item_key) VALUES(?,?,?)')->execute([$mid,$type,$key]);json_response(['success'=>true,'favorited'=>true]);
