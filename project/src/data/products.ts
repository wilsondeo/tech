import { Product } from '../types';

export const products: Product[] = [
  {
    id: '1',
    name: 'Wireless Bluetooth Headphones',
    price: 2999,
    originalPrice: 4999,
    image: 'https://images.pexels.com/photos/3394650/pexels-photo-3394650.jpeg?auto=compress&cs=tinysrgb&w=500',
    category: 'Electronics',
    description: 'Premium quality wireless headphones with noise cancellation and 20-hour battery life.',
    stock: 50,
    featured: true
  },
  {
    id: '2',
    name: 'Smart Fitness Watch',
    price: 8999,
    originalPrice: 12999,
    image: 'https://images.pexels.com/photos/393047/pexels-photo-393047.jpeg?auto=compress&cs=tinysrgb&w=500',
    category: 'Electronics',
    description: 'Advanced fitness tracking with heart rate monitor, GPS, and waterproof design.',
    stock: 30,
    featured: true
  },
  {
    id: '3',
    name: 'Premium Coffee Beans',
    price: 599,
    originalPrice: 799,
    image: 'https://images.pexels.com/photos/894695/pexels-photo-894695.jpeg?auto=compress&cs=tinysrgb&w=500',
    category: 'Food',
    description: 'Freshly roasted premium arabica coffee beans from the best plantations.',
    stock: 100,
    featured: false
  },
  {
    id: '4',
    name: 'Organic Cotton T-Shirt',
    price: 899,
    originalPrice: 1299,
    image: 'https://images.pexels.com/photos/1040945/pexels-photo-1040945.jpeg?auto=compress&cs=tinysrgb&w=500',
    category: 'Clothing',
    description: '100% organic cotton t-shirt with comfortable fit and eco-friendly materials.',
    stock: 75,
    featured: false
  },
  {
    id: '5',
    name: 'Leather Laptop Bag',
    price: 3499,
    originalPrice: 4999,
    image: 'https://images.pexels.com/photos/2905238/pexels-photo-2905238.jpeg?auto=compress&cs=tinysrgb&w=500',
    category: 'Accessories',
    description: 'Genuine leather laptop bag with multiple compartments and professional design.',
    stock: 25,
    featured: true
  },
  {
    id: '6',
    name: 'Wireless Mouse',
    price: 1299,
    originalPrice: 1799,
    image: 'https://images.pexels.com/photos/2115256/pexels-photo-2115256.jpeg?auto=compress&cs=tinysrgb&w=500',
    category: 'Electronics',
    description: 'Ergonomic wireless mouse with precision tracking and long battery life.',
    stock: 60,
    featured: false
  }
];