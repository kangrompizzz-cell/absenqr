<?php
require __DIR__ . '/../vendor/autoload.php';
use Config\Database;
$config = new Database();
var_export($config->default);
