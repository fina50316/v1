<?php
require __DIR__.'/database.php';
header('Content-Type: application/json; charset=utf-8');
$city=trim((string)($_GET['city']??''));$category=trim((string)($_GET['category']??''));
$sql='SELECT product_id,name,city,category,description,price FROM products WHERE is_active=1';$args=[];
if($city!==''&&$city!=='all'){$sql.=' AND city=?';$args[]=$city;}
if($category!==''&&$category!=='all'){$sql.=' AND category=?';$args[]=$category;}
$sql.=' ORDER BY created_at DESC,product_id DESC';
$s=$pdo->prepare($sql);$s->execute($args);json_response(['success'=>true,'items'=>$s->fetchAll()]);
