<?php
require_once '../config/database.php';

class Order {
    private $conn;
    private $table_name = "orders";

    public $id;
    public $customer_name;
    public $customer_email;
    public $customer_phone;
    public $customer_address;
    public $customer_city;
    public $customer_pincode;
    public $items_json;
    public $total;
    public $payment_method;
    public $status;
    public $razorpay_order_id;
    public $razorpay_payment_id;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create order
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                SET customer_name=:customer_name, customer_email=:customer_email, 
                    customer_phone=:customer_phone, customer_address=:customer_address,
                    customer_city=:customer_city, customer_pincode=:customer_pincode,
                    items_json=:items_json, total=:total, payment_method=:payment_method,
                    status=:status, razorpay_order_id=:razorpay_order_id";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->customer_name = htmlspecialchars(strip_tags($this->customer_name));
        $this->customer_email = htmlspecialchars(strip_tags($this->customer_email));
        $this->customer_phone = htmlspecialchars(strip_tags($this->customer_phone));
        $this->customer_address = htmlspecialchars(strip_tags($this->customer_address));
        $this->customer_city = htmlspecialchars(strip_tags($this->customer_city));
        $this->customer_pincode = htmlspecialchars(strip_tags($this->customer_pincode));
        $this->items_json = htmlspecialchars(strip_tags($this->items_json));
        $this->total = htmlspecialchars(strip_tags($this->total));
        $this->payment_method = htmlspecialchars(strip_tags($this->payment_method));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->razorpay_order_id = htmlspecialchars(strip_tags($this->razorpay_order_id));

        // Bind parameters
        $stmt->bindParam(":customer_name", $this->customer_name);
        $stmt->bindParam(":customer_email", $this->customer_email);
        $stmt->bindParam(":customer_phone", $this->customer_phone);
        $stmt->bindParam(":customer_address", $this->customer_address);
        $stmt->bindParam(":customer_city", $this->customer_city);
        $stmt->bindParam(":customer_pincode", $this->customer_pincode);
        $stmt->bindParam(":items_json", $this->items_json);
        $stmt->bindParam(":total", $this->total);
        $stmt->bindParam(":payment_method", $this->payment_method);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":razorpay_order_id", $this->razorpay_order_id);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Get all orders (admin)
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Get orders by customer email
    public function readByCustomer($email) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE customer_email = ? ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $email);
        $stmt->execute();
        return $stmt;
    }

    // Get single order
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->customer_name = $row['customer_name'];
            $this->customer_email = $row['customer_email'];
            $this->customer_phone = $row['customer_phone'];
            $this->customer_address = $row['customer_address'];
            $this->customer_city = $row['customer_city'];
            $this->customer_pincode = $row['customer_pincode'];
            $this->items_json = $row['items_json'];
            $this->total = $row['total'];
            $this->payment_method = $row['payment_method'];
            $this->status = $row['status'];
            $this->razorpay_order_id = $row['razorpay_order_id'];
            $this->razorpay_payment_id = $row['razorpay_payment_id'];
            $this->created_at = $row['created_at'];
            return true;
        }
        return false;
    }

    // Update order status
    public function updateStatus() {
        $query = "UPDATE " . $this->table_name . " SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->status);
        $stmt->bindParam(2, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Update payment details
    public function updatePayment() {
        $query = "UPDATE " . $this->table_name . " 
                SET status = ?, razorpay_payment_id = ? 
                WHERE razorpay_order_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->status);
        $stmt->bindParam(2, $this->razorpay_payment_id);
        $stmt->bindParam(3, $this->razorpay_order_id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Get orders by status
    public function getByStatus($status) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE status = ? ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $status);
        $stmt->execute();
        return $stmt;
    }

    // Get order statistics
    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total_orders,
                    SUM(total) as total_revenue,
                    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_orders,
                    COUNT(CASE WHEN status = 'confirmed' THEN 1 END) as confirmed_orders,
                    COUNT(CASE WHEN status = 'shipped' THEN 1 END) as shipped_orders,
                    COUNT(CASE WHEN status = 'delivered' THEN 1 END) as delivered_orders
                  FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Search orders
    public function search($keywords) {
        $query = "SELECT * FROM " . $this->table_name . " 
                WHERE customer_name LIKE ? OR customer_email LIKE ? OR customer_phone LIKE ? 
                ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);

        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";

        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);

        $stmt->execute();
        return $stmt;
    }
}
?> 