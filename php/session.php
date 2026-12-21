<?php
require __DIR__.'/database.php';
json_response(['success'=>true,'member'=>$_SESSION['member']??null]);
