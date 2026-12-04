<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (!in_array($path, ['/', '/index.php'], true)) { http_response_code(404); exit('Page not found.'); }
header('Location: /login.php'); exit;
