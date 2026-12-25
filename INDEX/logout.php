<?php
include dirname(__DIR__).'/adventureloop_db/db.php';include dirname(__DIR__).'/adventureloop_db/functions.php';
$_SESSION=[];session_destroy();redirect('index.php');
