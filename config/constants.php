<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
define("ROOT_URL", "http://localhost:8080/PhpBlog/");
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'blog');

