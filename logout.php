<?php
require __DIR__.'/../app/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']!=='POST' || !valid_csrf()) { http_response_code(403); exit('Invalid request.'); }
$_SESSION=[]; session_regenerate_id(true); flash('You have been logged out.'); redirect('login.php');
