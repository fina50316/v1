<?php
require __DIR__.'/database.php';
if(empty($_SESSION['member']['member_id'])||($_SESSION['member']['role']??'')!=='admin')json_response(['success'=>false,'message'=>'需要管理員權限。'],403);
if($_SERVER['REQUEST_METHOD']==='GET'){$q=$pdo->query('SELECT kt_news_id,title,category,summary,content,image,published_at,is_published FROM kt_news ORDER BY published_at DESC');json_response(['success'=>true,'items'=>$q->fetchAll()]);}
require_post();$d=request_data();$action=$d['action']??'save';$id=(int)($d['kt_news_id']??0);
if($action==='delete'){$q=$pdo->prepare('DELETE FROM kt_news WHERE kt_news_id=?');$q->execute([$id]);json_response(['success'=>true,'message'=>'消息已刪除。']);}
$title=trim((string)($d['title']??''));$category=trim((string)($d['category']??'網站公告'));$summary=trim((string)($d['summary']??''));$content=trim((string)($d['content']??''));$image=trim((string)($d['image']??''));$published=!empty($d['is_published'])?1:0;
if($title===''||$content==='')json_response(['success'=>false,'message'=>'消息標題與內容為必填。'],422);
if($id){$q=$pdo->prepare('UPDATE kt_news SET title=?,category=?,summary=?,content=?,image=?,is_published=? WHERE kt_news_id=?');$q->execute([$title,$category,$summary,$content,$image,$published,$id]);}
else{$q=$pdo->prepare('INSERT INTO kt_news(title,category,summary,content,image,is_published) VALUES(?,?,?,?,?,?)');$q->execute([$title,$category,$summary,$content,$image,$published]);}
json_response(['success'=>true,'message'=>'消息已儲存。']);
