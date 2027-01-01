<?php
require __DIR__.'/database.php';
$s=$pdo->query('SELECT news_id,title,category,summary,content,published_at FROM news WHERE is_published=1 ORDER BY published_at DESC,news_id DESC LIMIT 8');
json_response(['success'=>true,'items'=>$s->fetchAll()]);
