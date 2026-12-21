<?php
require __DIR__.'/database.php';
$memberId=(int)($_SESSION['member']['member_id']??0);
if(!$memberId)json_response(['success'=>false,'message'=>'請先登入會員。'],401);
if($_SERVER['REQUEST_METHOD']==='GET'){
 $q=$pdo->prepare('SELECT trip_id,trip_name,start_date,days FROM kt_trips WHERE member_id=? ORDER BY created_at,trip_id');$q->execute([$memberId]);$kt_trips=$q->fetchAll();
 $items=$pdo->prepare('SELECT ii.trip_attraction_id,ii.trip_id,ii.day_number,ii.attraction_id,ii.sort_order,a.attraction_key,a.name,a.city,a.description,a.image,a.latitude,a.longitude FROM kt_trip_kt_attractions ii JOIN kt_trips t ON t.trip_id=ii.trip_id JOIN kt_attractions a ON a.attraction_id=ii.attraction_id WHERE t.member_id=? ORDER BY ii.trip_id,ii.day_number,ii.sort_order');$items->execute([$memberId]);
 json_response(['success'=>true,'kt_trips'=>$kt_trips,'items'=>$items->fetchAll()]);
}
require_post();$d=request_data();$action=(string)($d['action']??'save');
if($action==='delete'){$id=(int)($d['trip_id']??0);$s=$pdo->prepare('DELETE FROM kt_trips WHERE trip_id=? AND member_id=?');$s->execute([$id,$memberId]);json_response(['success'=>true,'message'=>'行程已刪除。']);}
if($action==='save'){
 $id=(int)($d['trip_id']??0);$name=trim((string)($d['trip_name']??''));$start=(string)($d['start_date']??'');$days=(int)($d['days']??0);
 if($name===''||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$start)||$days<1||$days>30)json_response(['success'=>false,'message'=>'行程名稱、出發日期或天數不正確。'],422);
 if($id){$s=$pdo->prepare('UPDATE kt_trips SET trip_name=?,start_date=?,days=? WHERE trip_id=? AND member_id=?');$s->execute([$name,$start,$days,$id,$memberId]);if(!$s->rowCount()&&!$pdo->query('SELECT 1')->fetchColumn()){} }
 else{$s=$pdo->prepare('INSERT INTO kt_trips(member_id,trip_name,start_date,days) VALUES(?,?,?,?)');$s->execute([$memberId,$name,$start,$days]);$id=(int)$pdo->lastInsertId();}
 $s=$pdo->prepare('DELETE FROM kt_trip_kt_attractions WHERE trip_id=? AND day_number>?');$s->execute([$id,$days]);
 json_response(['success'=>true,'trip_id'=>$id,'message'=>'行程已儲存。']);
}
if($action==='items'){
 $tripId=(int)($d['trip_id']??0);$items=$d['items']??[];
 $own=$pdo->prepare('SELECT trip_id,days FROM kt_trips WHERE trip_id=? AND member_id=?');$own->execute([$tripId,$memberId]);$trip=$own->fetch();if(!$trip)json_response(['success'=>false,'message'=>'找不到行程。'],404);
 if(!is_array($items)||count($items)>300)json_response(['success'=>false,'message'=>'景點清單格式錯誤。'],422);
 $pdo->beginTransaction();try{$del=$pdo->prepare('DELETE FROM kt_trip_kt_attractions WHERE trip_id=?');$del->execute([$tripId]);$ins=$pdo->prepare('INSERT INTO kt_trip_kt_attractions(trip_id,day_number,attraction_id,sort_order) SELECT ?,?,attraction_id,? FROM kt_attractions WHERE attraction_id=? AND is_active=1');foreach($items as $it){$day=(int)($it['day_number']??0);$aid=(int)($it['attraction_id']??0);$order=(int)($it['sort_order']??0);if($day<1||$day>(int)$trip['days'])throw new RuntimeException('景點天數超出行程範圍。');$ins->execute([$tripId,$day,$order,$aid]);if(!$ins->rowCount())throw new RuntimeException('景點不存在或已下架。');}$pdo->commit();json_response(['success'=>true,'message'=>'行程景點已同步儲存。']);}catch(Throwable $e){$pdo->rollBack();json_response(['success'=>false,'message'=>$e instanceof RuntimeException?$e->getMessage():'儲存行程景點失敗。'],422);}
}
json_response(['success'=>false,'message'=>'未知操作。'],400);
