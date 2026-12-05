<?php
require_once __DIR__ . '/../vendor/autoload.php';

if (Authentication::verify()) {
  require_once ROOT . '/src/pages/home.php';
} else {
  require_once ROOT . '/src/pages/login.php';
}

