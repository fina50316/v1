<?php
require __DIR__.'/database.php';
header('Content-Type: application/json; charset=utf-8');
$city=trim((string)($_GET['city']??''));
$sql='SELECT attraction_id,attraction_key,name,city,description,image,latitude,longitude FROM attractions WHERE is_active=1';
$args=[];
if($city!==''){$sql.=' AND city=?';$args[]=$city;}
$sql.=' ORDER BY city,name';
$s=$pdo->prepare($sql);$s->execute($args);
json_response(['success'=>true,'items'=>$s->fetchAll()]);
