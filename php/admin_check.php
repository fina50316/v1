<?php
require __DIR__.'/database.php';
if(empty($_SESSION['member']['member_id'])||($_SESSION['member']['role']??'')!=='admin')json_response(['success'=>false,'message'=>'請以管理員帳號登入。'],403);
json_response(['success'=>true,'member'=>$_SESSION['member']]);
