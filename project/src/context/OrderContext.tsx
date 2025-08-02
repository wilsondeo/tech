import React, { createContext, useContext, useState, ReactNode } from 'react';
import { Order, CustomerInfo, CartItem } from '../types';

interface OrderContextType {
  orders: Order[];
  createOrder: (items: CartItem[], customerInfo: CustomerInfo, paymentMethod: 'razorpay' | 'cod') => Promise<Order>;
  updateOrderStatus: (orderId: string, status: Order['status']) => void;
  getOrderById: (orderId: string) => Order | undefined;
}

const OrderContext = createContext<OrderContextType | undefined>(undefined);

export const OrderProvider: React.FC<{ children: ReactNode }> = ({ children }) => {
  const [orders, setOrders] = useState<Order[]>([]);

  const createOrder = async (items: CartItem[], customerInfo: CustomerInfo, paymentMethod: 'razorpay' | 'cod'): Promise<Order> => {
    const total = items.reduce((sum, item) => sum + (item.product.price * item.quantity), 0);
    
    const newOrder: Order = {
      id: `ORDER-${Date.now()}`,
      items,
      total,
      customerInfo,
      paymentMethod,
      status: paymentMethod === 'cod' ? 'confirmed' : 'pending',
      createdAt: new Date().toISOString(),
    };

    setOrders(prev => [...prev, newOrder]);
    
    // Send WhatsApp notification
    await sendWhatsAppNotification(newOrder);
    
    return newOrder;
  };

  const updateOrderStatus = (orderId: string, status: Order['status']) => {
    setOrders(prev => prev.map(order => 
      order.id === orderId ? { ...order, status } : order
    ));
  };

  const getOrderById = (orderId: string) => {
    return orders.find(order => order.id === orderId);
  };

  const sendWhatsAppNotification = async (order: Order) => {
    const message = `🛒 New Order Received!
    
Order ID: ${order.id}
Customer: ${order.customerInfo.name}
Phone: ${order.customerInfo.phone}
Total: ₹${order.total}
Payment: ${order.paymentMethod.toUpperCase()}

Items:
${order.items.map(item => `• ${item.product.name} x${item.quantity}`).join('\n')}

Address: ${order.customerInfo.address}, ${order.customerInfo.city} - ${order.customerInfo.pincode}`;

    // In a real app, this would send to your WhatsApp Business API
    console.log('WhatsApp notification:', message);
  };

  return (
    <OrderContext.Provider value={{
      orders,
      createOrder,
      updateOrderStatus,
      getOrderById
    }}>
      {children}
    </OrderContext.Provider>
  );
};

export const useOrders = () => {
  const context = useContext(OrderContext);
  if (context === undefined) {
    throw new Error('useOrders must be used within an OrderProvider');
  }
  return context;
};