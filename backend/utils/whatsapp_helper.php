<?php
require_once '../config/razorpay_config.php';

class WhatsAppHelper {
    public static function sendOrderNotification($orderData) {
        $message = self::formatOrderMessage($orderData);
        $phone = $orderData['customerInfo']['phone'];
        
        // Remove any non-numeric characters from phone
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Add country code if not present
        if (strlen($phone) === 10) {
            $phone = '91' . $phone;
        }
        
        $whatsappUrl = WHATSAPP_API_URL . "?phone=" . $phone . "&text=" . urlencode($message);
        
        // In a real implementation, you would use cURL to send the message
        // For now, we'll just return the URL
        return $whatsappUrl;
    }
    
    public static function sendAdminNotification($orderData) {
        $message = self::formatAdminMessage($orderData);
        $adminPhone = WHATATSAPP_PHONE;
        
        $whatsappUrl = WHATSAPP_API_URL . "?phone=" . $adminPhone . "&text=" . urlencode($message);
        
        return $whatsappUrl;
    }
    
    private static function formatOrderMessage($orderData) {
        $message = "🛒 *ShopEasy Order Confirmation*\n\n";
        $message .= "Order ID: *#" . $orderData['id'] . "*\n";
        $message .= "Status: *" . ucfirst($orderData['status']) . "*\n";
        $message .= "Total: *₹" . number_format($orderData['total']) . "*\n";
        $message .= "Payment: *" . strtoupper($orderData['paymentMethod']) . "*\n\n";
        
        $message .= "*Items:*\n";
        foreach ($orderData['items'] as $item) {
            $message .= "• " . $item['product']['name'] . " x" . $item['quantity'] . " - ₹" . number_format($item['product']['price'] * $item['quantity']) . "\n";
        }
        
        $message .= "\n*Delivery Address:*\n";
        $message .= $orderData['customerInfo']['name'] . "\n";
        $message .= $orderData['customerInfo']['address'] . "\n";
        $message .= $orderData['customerInfo']['city'] . " - " . $orderData['customerInfo']['pincode'] . "\n";
        $message .= "Phone: " . $orderData['customerInfo']['phone'] . "\n\n";
        
        $message .= "Thank you for shopping with ShopEasy! 🎉";
        
        return $message;
    }
    
    private static function formatAdminMessage($orderData) {
        $message = "🔔 *New Order Received*\n\n";
        $message .= "Order ID: *#" . $orderData['id'] . "*\n";
        $message .= "Customer: *" . $orderData['customerInfo']['name'] . "*\n";
        $message .= "Phone: *" . $orderData['customerInfo']['phone'] . "*\n";
        $message .= "Total: *₹" . number_format($orderData['total']) . "*\n";
        $message .= "Payment: *" . strtoupper($orderData['paymentMethod']) . "*\n\n";
        
        $message .= "*Items:*\n";
        foreach ($orderData['items'] as $item) {
            $message .= "• " . $item['product']['name'] . " x" . $item['quantity'] . "\n";
        }
        
        return $message;
    }
}
?> 