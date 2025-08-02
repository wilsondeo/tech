import React, { useState } from 'react';
import { AuthProvider } from './context/AuthContext';
import { CartProvider } from './context/CartContext';
import { OrderProvider } from './context/OrderContext';
import Header from './components/Header';
import HeroSection from './components/HeroSection';
import ProductList from './components/ProductList';
import Cart from './components/Cart';
import Checkout from './components/Checkout';
import AdminPanel from './components/AdminPanel';
import LoginModal from './components/LoginModal';
import Footer from './components/Footer';

function App() {
  const [isCartOpen, setIsCartOpen] = useState(false);
  const [isCheckoutOpen, setIsCheckoutOpen] = useState(false);
  const [isAdminOpen, setIsAdminOpen] = useState(false);
  const [isLoginOpen, setIsLoginOpen] = useState(false);

  const handleCartClick = () => {
    setIsCartOpen(true);
  };

  const handleCheckoutClick = () => {
    setIsCartOpen(false);
    setIsCheckoutOpen(true);
  };

  const handleBackToCart = () => {
    setIsCheckoutOpen(false);
    setIsCartOpen(true);
  };

  const handleCloseAll = () => {
    setIsCartOpen(false);
    setIsCheckoutOpen(false);
    setIsAdminOpen(false);
    setIsLoginOpen(false);
  };

  const handleAdminClick = () => {
    setIsAdminOpen(true);
  };

  const handleLoginClick = () => {
    setIsLoginOpen(true);
  };

  return (
    <AuthProvider>
      <CartProvider>
        <OrderProvider>
          <div className="min-h-screen bg-white">
            <Header 
              onCartClick={handleCartClick} 
              onAdminClick={handleAdminClick}
              onLoginClick={handleLoginClick}
            />
            <HeroSection />
            <ProductList />
            <Footer />
            
            <Cart
              isOpen={isCartOpen}
              onClose={() => setIsCartOpen(false)}
              onCheckout={handleCheckoutClick}
            />
            
            <Checkout
              isOpen={isCheckoutOpen}
              onClose={handleCloseAll}
              onBack={handleBackToCart}
            />
            
            <AdminPanel
              isOpen={isAdminOpen}
              onClose={() => setIsAdminOpen(false)}
            />
            
            <LoginModal
              isOpen={isLoginOpen}
              onClose={() => setIsLoginOpen(false)}
            />
          </div>
        </OrderProvider>
      </CartProvider>
    </AuthProvider>
  );
}

export default App;