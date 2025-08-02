<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/database.php';
require_once '../models/Order.php';
require_once '../models/Product.php';
require_once '../utils/jwt_helper.php';
require_once '../utils/whatsapp_helper.php';
require_once '../config/razorpay_config.php';

$database = new Database();
$db = $database->getConnection();
$order = new Order($db);
$product = new Product($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Check authorization
        $headers = getallheaders();
        $token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : '';
        
        if(isset($_GET['admin']) && $_GET['admin'] === 'true') {
            // Admin endpoint - get all orders
            if(!$token) {
                http_response_code(401);
                echo json_encode(array("message" => "Access denied. No token provided."));
                exit;
            }
            
            $payload = JWTHelper::verifyToken($token);
            if(!$payload || !isset($payload['is_admin']) || !$payload['is_admin']) {
                http_response_code(401);
                echo json_encode(array("message" => "Access denied. Admin privileges required."));
                exit;
            }
            
            if(isset($_GET['search'])) {
                $stmt = $order->search($_GET['search']);
            } elseif(isset($_GET['status'])) {
                $stmt = $order->getByStatus($_GET['status']);
            } else {
                $stmt = $order->read();
            }
        } else {
            // Customer endpoint - get orders by email
            if(!$token) {
                http_response_code(401);
                echo json_encode(array("message" => "Access denied. No token provided."));
                exit;
            }
            
            $payload = JWTHelper::verifyToken($token);
            if(!$payload || !isset($payload['email'])) {
                http_response_code(401);
                echo json_encode(array("message" => "Access denied. Invalid token."));
                exit;
            }
            
            $stmt = $order->readByCustomer($payload['email']);
        }
        
        $num = $stmt->rowCount();
        if($num > 0) {
            $orders_arr = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $order_item = array(
                    "id" => $id,
                    "customerInfo" => array(
                        "name" => $customer_name,
                        "email" => $customer_email,
                        "phone" => $customer_phone,
                        "address" => $customer_address,
                        "city" => $customer_city,
                        "pincode" => $customer_pincode
                    ),
                    "items" => json_decode($items_json, true),
                    "total" => (float)$total,
                    "paymentMethod" => $payment_method,
                    "status" => $status,
                    "razorpayOrderId" => $razorpay_order_id,
                    "createdAt" => $created_at
                );
                array_push($orders_arr, $order_item);
            }
            http_response_code(200);
            echo json_encode($orders_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "No orders found."));
        }
        break;
        
    case 'POST':
        // Create order
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->items) && !empty($data->customerInfo) && !empty($data->paymentMethod)) {
            // Validate stock availability
            foreach($data->items as $item) {
                $product->id = $item->product->id;
                if($product->readOne()) {
                    if($product->stock < $item->quantity) {
                        http_response_code(400);
                        echo json_encode(array("message" => "Insufficient stock for product: " . $product->name));
                        exit;
                    }
                } else {
                    http_response_code(400);
                    echo json_encode(array("message" => "Product not found: " . $item->product->id));
                    exit;
                }
            }
            
            // Calculate total
            $total = 0;
            foreach($data->items as $item) {
                $total += $item->product->price * $item->quantity;
            }
            
            // Create Razorpay order if payment method is razorpay
            $razorpay_order_id = null;
            if($data->paymentMethod === 'razorpay') {
                $razorpay_order_id = self::createRazorpayOrder($total);
            }
            
            // Create order in database
            $order->customer_name = $data->customerInfo->name;
            $order->customer_email = $data->customerInfo->email;
            $order->customer_phone = $data->customerInfo->phone;
            $order->customer_address = $data->customerInfo->address;
            $order->customer_city = $data->customerInfo->city;
            $order->customer_pincode = $data->customerInfo->pincode;
            $order->items_json = json_encode($data->items);
            $order->total = $total;
            $order->payment_method = $data->paymentMethod;
            $order->status = 'pending';
            $order->razorpay_order_id = $razorpay_order_id;
            
            $order_id = $order->create();
            
            if($order_id) {
                // Update stock
                foreach($data->items as $item) {
                    $product->id = $item->product->id;
                    $product->updateStock($item->quantity);
                }
                
                // Send WhatsApp notifications
                $orderData = array(
                    "id" => $order_id,
                    "customerInfo" => $data->customerInfo,
                    "items" => $data->items,
                    "total" => $total,
                    "paymentMethod" => $data->paymentMethod,
                    "status" => 'pending'
                );
                
                $customerWhatsAppUrl = WhatsAppHelper::sendOrderNotification($orderData);
                $adminWhatsAppUrl = WhatsAppHelper::sendAdminNotification($orderData);
                
                http_response_code(201);
                echo json_encode(array(
                    "message" => "Order created successfully.",
                    "orderId" => $order_id,
                    "razorpayOrderId" => $razorpay_order_id,
                    "whatsappUrl" => $customerWhatsAppUrl
                ));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to create order."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to create order. Data is incomplete."));
        }
        break;
        
    case 'PUT':
        // Update order status (admin only)
        $headers = getallheaders();
        $token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : '';
        
        if(!$token) {
            http_response_code(401);
            echo json_encode(array("message" => "Access denied. No token provided."));
            exit;
        }
        
        $payload = JWTHelper::verifyToken($token);
        if(!$payload || !isset($payload['is_admin']) || !$payload['is_admin']) {
            http_response_code(401);
            echo json_encode(array("message" => "Access denied. Admin privileges required."));
            exit;
        }
        
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->id) && !empty($data->status)) {
            $order->id = $data->id;
            $order->status = $data->status;
            
            if($order->updateStatus()) {
                http_response_code(200);
                echo json_encode(array("message" => "Order status updated successfully."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to update order status."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to update order. ID and status are required."));
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed."));
        break;
}

function createRazorpayOrder($amount) {
    // In a real implementation, you would use the Razorpay PHP SDK
    // For now, we'll return a mock order ID
    return 'order_' . uniqid();
}
?> 