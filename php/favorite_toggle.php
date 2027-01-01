<?php
require __DIR__.'/database.php';require_post();
if(empty($_SESSION['member']['member_id'])) json_response(['success'=>false,'message'=>'請先登入會員再收藏。'],401);
$d=request_data();$type=(string)($d['item_type']??'');$key=trim((string)($d['item_key']??''));
if(!in_array($type,['attraction','product'],true)||$key==='') json_response(['success'=>false,'message'=>'收藏資料不正確。'],422);
$m=(int)$_SESSION['member']['member_id'];
$s=$pdo->prepare('SELECT favorite_id FROM favorites WHERE member_id=? AND item_type=? AND item_key=?');$s->execute([$m,$type,$key]);$id=$s->fetchColumn();
if($id){$q=$pdo->prepare('DELETE FROM favorites WHERE favorite_id=?');$q->execute([$id]);$on=false;}else{$q=$pdo->prepare('INSERT INTO favorites(member_id,item_type,item_key) VALUES(?,?,?)');$q->execute([$m,$type,$key]);$on=true;}
json_response(['success'=>true,'favorited'=>$on]);
