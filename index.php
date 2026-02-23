<?php

require_once "config.php";
require_once "Controller/MainController.php";

$controller = new MainController();
$controller->handle();