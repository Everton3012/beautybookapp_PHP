<?php

use App\Controllers\HelloController;

require_once __DIR__ . '/../vendor/autoload.php';

$helloControler = new HelloController();
$helloControler->dizerOi();