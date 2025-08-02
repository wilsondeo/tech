<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/database.php';
require_once '../models/Product.php';
require_once '../utils/jwt_helper.php';

$database = new Database();
$db = $database->getConnection();
$product = new Product($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Get all products or search
        if(isset($_GET['search'])) {
            $stmt = $product->search($_GET['search']);
        } elseif(isset($_GET['category'])) {
            $stmt = $product->getByCategory($_GET['category']);
        } elseif(isset($_GET['featured'])) {
            $stmt = $product->getFeatured();
        } elseif(isset($_GET['id'])) {
            $product->id = $_GET['id'];
            if($product->readOne()) {
                http_response_code(200);
                echo json_encode([
                    "id" => $product->id,
                    "name" => $product->name,
                    "description" => $product->description,
                    "price" => $product->price,
                    "originalPrice" => $product->original_price,
                    "image" => $product->image_url,
                    "category" => $product->category,
                    "stock" => $product->stock,
                    "featured" => $product->featured
                ]);
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Product not found."]);
            }
            exit;
        } else {
            $stmt = $product->read();
        }
        
        $num = $stmt->rowCount();
        if($num > 0) {
            $products_arr = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                $product_item = array(
                    "id" => $id,
                    "name" => $name,
                    "description" => $description,
                    "price" => (float)$price,
                    "originalPrice" => (float)$original_price,
                    "image" => $image_url,
                    "category" => $category,
                    "stock" => (int)$stock,
                    "featured" => (bool)$featured
                );
                array_push($products_arr, $product_item);
            }
            http_response_code(200);
            echo json_encode($products_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "No products found."));
        }
        break;
        
    case 'POST':
        // Check admin authorization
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
        
        // Create product
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->name) && !empty($data->price)) {
            $product->name = $data->name;
            $product->description = $data->description ?? '';
            $product->price = $data->price;
            $product->original_price = $data->originalPrice ?? $data->price;
            $product->image_url = $data->image ?? '';
            $product->category = $data->category ?? '';
            $product->stock = $data->stock ?? 0;
            $product->featured = $data->featured ?? false;
            
            if($product->create()) {
                http_response_code(201);
                echo json_encode(array("message" => "Product created successfully."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to create product."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to create product. Data is incomplete."));
        }
        break;
        
    case 'PUT':
        // Check admin authorization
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
        
        // Update product
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->id)) {
            $product->id = $data->id;
            $product->name = $data->name ?? '';
            $product->description = $data->description ?? '';
            $product->price = $data->price ?? 0;
            $product->original_price = $data->originalPrice ?? $data->price ?? 0;
            $product->image_url = $data->image ?? '';
            $product->category = $data->category ?? '';
            $product->stock = $data->stock ?? 0;
            $product->featured = $data->featured ?? false;
            
            if($product->update()) {
                http_response_code(200);
                echo json_encode(array("message" => "Product updated successfully."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to update product."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to update product. ID is required."));
        }
        break;
        
    case 'DELETE':
        // Check admin authorization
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
        
        // Delete product
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->id)) {
            $product->id = $data->id;
            
            if($product->delete()) {
                http_response_code(200);
                echo json_encode(array("message" => "Product deleted successfully."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to delete product."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to delete product. ID is required."));
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed."));
        break;
}
?> 