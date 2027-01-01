<?php
require __DIR__.'/database.php';
$memberId=(int)($_SESSION['member']['member_id']??0);
if(!$memberId) json_response(['success'=>false,'message'=>'請先登入會員。'],401);
if($_SERVER['REQUEST_METHOD']==='GET'){
 $s=$pdo->prepare('SELECT trip_id,trip_name,start_date,days FROM trips WHERE member_id=? ORDER BY created_at DESC,trip_id DESC');$s->execute([$memberId]);$rows=$s->fetchAll();
 $ids=array_column($rows,'trip_id');$items=[];
 if($ids){$marks=implode(',',array_fill(0,count($ids),'?'));$q=$pdo->prepare("SELECT ii.trip_id,ii.itinerary_item_id AS trip_attraction_id,ii.attraction_id,ii.day_number,ii.sort_order FROM itinerary_items ii JOIN trips t ON t.trip_id=ii.trip_id WHERE t.member_id=? ORDER BY ii.trip_id,ii.day_number,ii.sort_order");$q->execute([$memberId]);$items=$q->fetchAll();}
 json_response(['success'=>true,'trips'=>$rows,'items'=>$items]);
}
require_post();$d=request_data();$action=(string)($d['action']??'');
if($action==='save'){
 $id=(int)($d['trip_id']??0);$name=trim((string)($d['trip_name']??''));$start=(string)($d['start_date']??'');$days=(int)($d['days']??0);
 if($name===''||mb_strlen($name)>80||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$start)||$days<1||$days>30) json_response(['success'=>false,'message'=>'行程資料不正確。'],422);
 if($id){$q=$pdo->prepare('UPDATE trips SET trip_name=?,start_date=?,days=? WHERE trip_id=? AND member_id=?');$q->execute([$name,$start,$days,$id,$memberId]);if(!$q->rowCount()){$v=$pdo->prepare('SELECT trip_id FROM trips WHERE trip_id=? AND member_id=?');$v->execute([$id,$memberId]);if(!$v->fetchColumn())json_response(['success'=>false,'message'=>'找不到此行程。'],404);}}
 else{$q=$pdo->prepare('INSERT INTO trips(member_id,trip_name,start_date,days) VALUES(?,?,?,?)');$q->execute([$memberId,$name,$start,$days]);$id=(int)$pdo->lastInsertId();}
 $q=$pdo->prepare('DELETE FROM itinerary_items WHERE trip_id=? AND day_number>?');$q->execute([$id,$days]);json_response(['success'=>true,'trip_id'=>$id]);
}
if($action==='items'){
 $id=(int)($d['trip_id']??0);$items=$d['items']??[];
 $q=$pdo->prepare('SELECT trip_id FROM trips WHERE trip_id=? AND member_id=?');$q->execute([$id,$memberId]);if(!$q->fetchColumn())json_response(['success'=>false,'message'=>'找不到此行程。'],404);
 if(!is_array($items)||count($items)>300)json_response(['success'=>false,'message'=>'行程景點資料不正確。'],422);
 $pdo->beginTransaction();try{$q=$pdo->prepare('DELETE FROM itinerary_items WHERE trip_id=?');$q->execute([$id]);$ins=$pdo->prepare('INSERT INTO itinerary_items(trip_id,attraction_id,day_number,attraction_key,attraction_name,sort_order) SELECT ?,attraction_id,?,attraction_key,name,? FROM attractions WHERE attraction_id=? AND is_active=1');foreach($items as $item){$aid=(int)($item['attraction_id']??0);$day=(int)($item['day_number']??0);$order=(int)($item['sort_order']??0);if($day<1||$day>30)throw new RuntimeException('行程天數不正確。');$ins->execute([$id,$day,$order,$aid]);if(!$ins->rowCount())throw new RuntimeException('景點不存在或已下架。');}$pdo->commit();json_response(['success'=>true]);}catch(Throwable $e){$pdo->rollBack();json_response(['success'=>false,'message'=>$e->getMessage()],422);}
}
json_response(['success'=>false,'message'=>'不支援的行程操作。'],400);
