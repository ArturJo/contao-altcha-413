<?php
require __DIR__.'/../../../vendor/autoload.php';
header('Content-Type: application/json');
$data=json_decode(file_get_contents('php://input'),true);
$valid=\Altcha\Validator::verify($data['message'] ?? '');
echo json_encode(['success'=>$valid]);
