<?php
require __DIR__.'/database.php';
$q=$pdo->query('SELECT kt_news_id,title,category,summary,content,image,published_at FROM kt_news WHERE is_published=1 ORDER BY published_at DESC LIMIT 8');
json_response(['success'=>true,'items'=>$q->fetchAll()]);
