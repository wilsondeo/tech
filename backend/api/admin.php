<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/razorpay_config.php';
require_once '../utils/jwt_helper.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->email) && !empty($data->password)) {
            // Check admin credentials
            if($data->email === ADMIN_EMAIL && $data->password === ADMIN_PASSWORD) {
                // Generate JWT token
                $payload = array(
                    "email" => $data->email,
                    "is_admin" => true,
                    "exp" => time() + (24 * 60 * 60) // 24 hours
                );
                
                $token = JWTHelper::generateToken($payload);
                
                http_response_code(200);
                echo json_encode(array(
                    "message" => "Login successful.",
                    "token" => $token,
                    "user" => array(
                        "email" => $data->email,
                        "isAdmin" => true
                    )
                ));
            } else {
                http_response_code(401);
                echo json_encode(array("message" => "Invalid credentials."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Email and password are required."));
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed."));
        break;
}
?> 