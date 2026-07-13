<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/User.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->username) && !empty($data->password)) {
    $user->username = $data->username;
    $user->password = $data->password;

    if($user->login()) {
        http_response_code(200);
        echo json_encode(array(
            "message" => "登入成功。",
            "user_id" => $user->id
        ));
    } else {
        http_response_code(401);
        echo json_encode(array("message" => "登入失敗。"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "無法登入。數據不完整。"));
}
?> 