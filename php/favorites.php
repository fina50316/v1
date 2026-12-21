<?php
require __DIR__.'/database.php';
if(empty($_SESSION['member']['member_id']))json_response(['success'=>true,'items'=>[]]);
$mid=(int)$_SESSION['member']['member_id'];
$q=$pdo->prepare("SELECT f.item_type,f.item_key,a.attraction_id,a.name,a.city,a.description,a.image,a.latitude,a.longitude FROM member_favorites f LEFT JOIN attractions a ON f.item_type='attraction' AND a.attraction_key=f.item_key AND a.is_active=1 WHERE f.member_id=?");
$q->execute([$mid]);json_response(['success'=>true,'items'=>$q->fetchAll()]);
