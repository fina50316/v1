<?php
require __DIR__.'/database.php';
if(empty($_SESSION['member']['member_id'])) json_response(['success'=>false,'message'=>'請先登入會員。'],401);
$s=$pdo->prepare("SELECT f.item_type,f.item_key,a.attraction_id,a.name,a.city,a.description,a.image,a.latitude,a.longitude FROM favorites f LEFT JOIN attractions a ON f.item_type='attraction' AND a.attraction_key=f.item_key WHERE f.member_id=? ORDER BY f.created_at DESC");
$s->execute([$_SESSION['member']['member_id']]);json_response(['success'=>true,'items'=>$s->fetchAll()]);
