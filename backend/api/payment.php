<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/database.php';
require_once '../models/Order.php';
require_once '../config/razorpay_config.php';

$database = new Database();
$db = $database->getConnection();
$order = new Order($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->razorpay_order_id) && !empty($data->razorpay_payment_id) && !empty($data->razorpay_signature)) {
            // Verify Razorpay signature
            $expected_signature = hash_hmac('sha256', $data->razorpay_order_id . '|' . $data->razorpay_payment_id, RAZORPAY_KEY_SECRET);
            
            if($expected_signature === $data->razorpay_signature) {
                // Update order with payment details
                $order->razorpay_order_id = $data->razorpay_order_id;
                $order->razorpay_payment_id = $data->razorpay_payment_id;
                $order->status = 'confirmed';
                
                if($order->updatePayment()) {
                    http_response_code(200);
                    echo json_encode(array(
                        "message" => "Payment verified successfully.",
                        "status" => "confirmed"
                    ));
                } else {
                    http_response_code(503);
                    echo json_encode(array("message" => "Unable to update order."));
                }
            } else {
                http_response_code(400);
                echo json_encode(array("message" => "Invalid payment signature."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Payment verification data is incomplete."));
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed."));
        break;
}
?> 