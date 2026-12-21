<?php
require __DIR__.'/database.php';
function admin_kt_products_only(): void { if(empty($_SESSION['member']['member_id'])||($_SESSION['member']['role']??'')!=='admin')json_response(['success'=>false,'message'=>'需要管理員權限。'],403); }
if($_SERVER['REQUEST_METHOD']==='GET'){$s=$pdo->query('SELECT product_id,name,city,category,description,price,image,experience_date,is_active FROM kt_products WHERE is_active=1 ORDER BY created_at DESC');json_response(['success'=>true,'items'=>$s->fetchAll()]);}
admin_kt_products_only();require_post();$d=request_data();$action=$d['action']??'save';$id=(int)($d['product_id']??0);
if($action==='delete'){$s=$pdo->prepare('UPDATE kt_products SET is_active=0 WHERE product_id=?');$s->execute([$id]);json_response(['success'=>true,'message'=>'商品已下架。']);}
$name=trim((string)($d['name']??''));$city=trim((string)($d['city']??''));$category=trim((string)($d['category']??''));$desc=trim((string)($d['description']??''));$price=max(0,(float)($d['price']??0));$image=trim((string)($d['image']??''));$date=($d['experience_date']??'')?:null;
if($name===''||$city===''||$category==='')json_response(['success'=>false,'message'=>'商品名稱、分類及城市為必填。'],422);
if($id){$s=$pdo->prepare('UPDATE kt_products SET name=?,city=?,category=?,description=?,price=?,image=?,experience_date=?,is_active=1 WHERE product_id=?');$s->execute([$name,$city,$category,$desc,$price,$image,$date,$id]);}
else{$s=$pdo->prepare('INSERT INTO kt_products(name,city,category,description,price,image,experience_date) VALUES(?,?,?,?,?,?,?)');$s->execute([$name,$city,$category,$desc,$price,$image,$date]);}
json_response(['success'=>true,'message'=>'商品資料已儲存。']);
