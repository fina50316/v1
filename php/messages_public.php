<?php
require __DIR__.'/database.php';
$s=$pdo->query("SELECT member_name,subject,content,created_at FROM messages WHERE status<>'unread' OR status='unread' ORDER BY created_at DESC,message_id DESC LIMIT 6");
json_response(['success'=>true,'items'=>$s->fetchAll()]);
