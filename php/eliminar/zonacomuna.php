<?php
require '../controller.php';
$c = new Controller();
session_start();

if (!isset($_SESSION['USER_ID'])) {
    http_response_code(401);
    echo 0;
    exit;
}

if (isset($_POST['id'])) {
    $comuna = (int) $_POST['id'];
    $c->eliminarzonacomuna($comuna, $_SESSION['USER_ID']);
    echo 1;
} else {
    http_response_code(400);
    echo 0;
}
