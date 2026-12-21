<?php
require __DIR__.'/database.php';
function admin_only(): void {
 if (empty($_SESSION['member']['member_id']) || ($_SESSION['member']['role'] ?? '') !== 'admin') json_response(['success'=>false,'message'=>'需要管理員權限。'],403);
}
if ($_SERVER['REQUEST_METHOD']==='GET') {
 $city=trim((string)($_GET['city']??'')); $sql='SELECT attraction_id,attraction_key,name,city,description,image,latitude,longitude,is_active FROM kt_attractions WHERE is_active=1'; $args=[];
 if($city!==''){ $sql.=' AND city=?'; $args[]=$city; }
 $sql.=' ORDER BY city,name'; $s=$pdo->prepare($sql);$s->execute($args);
 json_response(['success'=>true,'items'=>$s->fetchAll()]);
}
admin_only(); require_post(); $d=request_data(); $action=(string)($d['action']??'save');
if($action==='delete'){ $id=(int)($d['attraction_id']??0);$s=$pdo->prepare('UPDATE kt_attractions SET is_active=0 WHERE attraction_id=?');$s->execute([$id]);json_response(['success'=>true,'message'=>'景點已下架。']);}
$id=(int)($d['attraction_id']??0);$key=trim((string)($d['attraction_key']??''));$name=trim((string)($d['name']??''));$city=trim((string)($d['city']??''));$description=trim((string)($d['description']??''));$image=trim((string)($d['image']??''));$lat=($d['latitude']??'')===''?null:(float)$d['latitude'];$lng=($d['longitude']??'')===''?null:(float)$d['longitude'];
if($key===''||$name===''||$city==='')json_response(['success'=>false,'message'=>'景點代碼、名稱與城市為必填。'],422);
if($id){$s=$pdo->prepare('UPDATE kt_attractions SET attraction_key=?,name=?,city=?,description=?,image=?,latitude=?,longitude=?,is_active=1 WHERE attraction_id=?');$s->execute([$key,$name,$city,$description,$image,$lat,$lng,$id]);}
else{$s=$pdo->prepare('INSERT INTO kt_attractions(attraction_key,name,city,description,image,latitude,longitude) VALUES(?,?,?,?,?,?,?)');$s->execute([$key,$name,$city,$description,$image,$lat,$lng]);}
json_response(['success'=>true,'message'=>'景點資料已儲存。']);
