<?php
require_once __DIR__ . '/../vendor/autoload.php';

switch (Authentication::authenticate()) {
  case 'verified':
    require_once ROOT . '/src/pages/home.php';
    break;
  case 'logged_in':
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
  default:
    require_once ROOT . '/src/pages/login.php';
    break;
}