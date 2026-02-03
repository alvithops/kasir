// Sample Products Data
const products = [
    { id: 1, name: 'Burger Deluxe', price: 12.99, category: 'food', stock: 25, emoji: '🍔' },
    { id: 2, name: 'Pizza Margherita', price: 15.99, category: 'food', stock: 18, emoji: '🍕' },
    { id: 3, name: 'Sushi Roll', price: 18.99, category: 'food', stock: 12, emoji: '🍣' },
    { id: 4, name: 'Pasta Carbonara', price: 14.99, category: 'food', stock: 20, emoji: '🍝' },
    { id: 5, name: 'Fried Chicken', price: 11.99, category: 'food', stock: 30, emoji: '🍗' },
    { id: 6, name: 'Taco Supreme', price: 9.99, category: 'food', stock: 22, emoji: '🌮' },
    { id: 7, name: 'Coffee Latte', price: 4.99, category: 'drinks', stock: 50, emoji: '☕' },
    { id: 8, name: 'Orange Juice', price: 3.99, category: 'drinks', stock: 40, emoji: '🧃' },
    { id: 9, name: 'Smoothie Bowl', price: 7.99, category: 'drinks', stock: 15, emoji: '🥤' },
    { id: 10, name: 'Iced Tea', price: 2.99, category: 'drinks', stock: 60, emoji: '🍹' },
    { id: 11, name: 'Milkshake', price: 5.99, category: 'drinks', stock: 25, emoji: '🥛' },
    { id: 12, name: 'Potato Chips', price: 2.49, category: 'snacks', stock: 100, emoji: '🥔' },
    { id: 13, name: 'Chocolate Bar', price: 1.99, category: 'snacks', stock: 80, emoji: '🍫' },
    { id: 14, name: 'Cookies Pack', price: 3.49, category: 'snacks', stock: 45, emoji: '🍪' },
    { id: 15, name: 'Popcorn', price: 2.99, category: 'snacks', stock: 35, emoji: '🍿' },
    { id: 16, name: 'Ice Cream', price: 4.49, category: 'snacks', stock: 28, emoji: '🍦' }
];

// Cart State
let cart = [];
let selectedPaymentMethod = 'cash';

// Initialize App
document.addEventListener('DOMContentLoaded', () => {
    initializeApp();
});

function initializeApp() {
    updateDateTime();
    setInterval(updateDateTime, 1000);
    renderProducts(products);
    setupEventListeners();
    updateCart();
}

// Update Date and Time
function updateDateTime() {
    const now = new Date();
    const dateOptions = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
    const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit' };

    document.getElementById('currentDate').textContent = now.toLocaleDateString('en-US', dateOptions);
    document.getElementById('currentTime').textContent = now.toLocaleTimeString('en-US', timeOptions);
}

// Render Products
function renderProducts(productsToRender) {
    const productsGrid = document.getElementById('productsGrid');
    productsGrid.innerHTML = '';

    productsToRender.forEach(product => {
        const productCard = createProductCard(product);
        productsGrid.appendChild(productCard);
    });
}

function createProductCard(product) {
    const card = document.createElement('div');
    card.className = 'product-card';
    card.onclick = () => addToCart(product);

    card.innerHTML = `
        <div class="product-image">${product.emoji}</div>
        <div class="product-name">${product.name}</div>
        <div class="product-price">$${product.price.toFixed(2)}</div>
        <div class="product-stock">Stock: ${product.stock}</div>
    `;

    return card;
}

// Cart Functions
function addToCart(product) {
    const existingItem = cart.find(item => item.id === product.id);

    if (existingItem) {
        if (existingItem.quantity < product.stock) {
            existingItem.quantity++;
            showNotification('Item quantity updated', 'success');
        } else {
            showNotification('Not enough stock', 'warning');
            return;
        }
    } else {
        cart.push({
            ...product,
            quantity: 1
        });
        showNotification('Item added to cart', 'success');
    }

    updateCart();
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    updateCart();
    showNotification('Item removed from cart', 'info');
}

function updateQuantity(productId, change) {
    const item = cart.find(item => item.id === productId);
    if (!item) return;

    const newQuantity = item.quantity + change;

    if (newQuantity <= 0) {
        removeFromCart(productId);
        return;
    }

    const product = products.find(p => p.id === productId);
    if (newQuantity > product.stock) {
        showNotification('Not enough stock', 'warning');
        return;
    }

    item.quantity = newQuantity;
    updateCart();
}

function clearCart() {
    if (cart.length === 0) return;

    if (confirm('Are you sure you want to clear the cart?')) {
        cart = [];
        updateCart();
        showNotification('Cart cleared', 'info');
    }
}

function updateCart() {
    const cartItemsContainer = document.getElementById('cartItems');

    if (cart.length === 0) {
        cartItemsContainer.innerHTML = `
            <div class="empty-cart">
                <svg width="64" height="64" viewBox="0 0 64 64" fill="none">
                    <circle cx="32" cy="32" r="32" fill="#f3f4f6" opacity="0.1"/>
                    <path d="M24 28h16M24 36h12" stroke="#9ca3af" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <p>No items in cart</p>
            </div>
        `;
    } else {
        cartItemsContainer.innerHTML = cart.map(item => `
            <div class="cart-item">
                <div class="cart-item-info">
                    <div class="cart-item-name">${item.name}</div>
                    <div class="cart-item-price">$${item.price.toFixed(2)} each</div>
                </div>
                <div class="cart-item-controls">
                    <div class="quantity-controls">
                        <button class="qty-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                        <span class="quantity">${item.quantity}</span>
                        <button class="qty-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                    </div>
                    <button class="remove-btn" onclick="removeFromCart(${item.id})">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M15 5L5 15M5 5l10 10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        `).join('');
    }

    updateSummary();
}

function updateSummary() {
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const tax = subtotal * 0.1;
    const total = subtotal + tax;

    document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
    document.getElementById('tax').textContent = `$${tax.toFixed(2)}`;
    document.getElementById('total').textContent = `$${total.toFixed(2)}`;

    const checkoutBtn = document.getElementById('checkoutBtn');
    checkoutBtn.disabled = cart.length === 0;
}

// Search Functionality
function setupEventListeners() {
    const searchInput = document.getElementById('searchProduct');
    searchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase();
        const filtered = products.filter(product =>
            product.name.toLowerCase().includes(searchTerm)
        );
        renderProducts(filtered);
    });

    // Category Tabs
    const categoryTabs = document.querySelectorAll('.category-tab');
    categoryTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            categoryTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            const category = tab.dataset.category;
            const filtered = category === 'all'
                ? products
                : products.filter(p => p.category === category);
            renderProducts(filtered);
        });
    });

    // Clear Cart Button
    document.getElementById('clearCartBtn').addEventListener('click', clearCart);

    // Payment Method Buttons
    const paymentBtns = document.querySelectorAll('.payment-btn');
    paymentBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            paymentBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            selectedPaymentMethod = btn.dataset.method;
        });
    });

    // Checkout Button
    document.getElementById('checkoutBtn').addEventListener('click', openPaymentModal);

    // Modal Close
    document.getElementById('closeModal').addEventListener('click', closePaymentModal);

    // Cash Input
    const cashInput = document.getElementById('cashReceived');
    cashInput.addEventListener('input', calculateChange);

    // Confirm Payment
    document.getElementById('confirmPaymentBtn').addEventListener('click', processPayment);

    // New Transaction
    document.getElementById('newTransactionBtn').addEventListener('click', newTransaction);

    // Close modal on outside click
    document.getElementById('paymentModal').addEventListener('click', (e) => {
        if (e.target.id === 'paymentModal') {
            closePaymentModal();
        }
    });

    document.getElementById('successModal').addEventListener('click', (e) => {
        if (e.target.id === 'successModal') {
            newTransaction();
        }
    });
}

// Payment Modal Functions
function openPaymentModal() {
    if (cart.length === 0) return;

    const total = calculateTotal();
    document.getElementById('modalTotal').textContent = `$${total.toFixed(2)}`;
    document.getElementById('selectedMethod').textContent = capitalizeFirst(selectedPaymentMethod);

    const cashSection = document.getElementById('cashInputSection');
    cashSection.style.display = selectedPaymentMethod === 'cash' ? 'block' : 'none';

    document.getElementById('cashReceived').value = '';
    document.getElementById('changeAmount').textContent = '$0.00';

    document.getElementById('paymentModal').classList.add('active');
}

function closePaymentModal() {
    document.getElementById('paymentModal').classList.remove('active');
}

function calculateTotal() {
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    return subtotal * 1.1; // Including 10% tax
}

function calculateChange() {
    const total = calculateTotal();
    const cashReceived = parseFloat(document.getElementById('cashReceived').value) || 0;
    const change = cashReceived - total;

    document.getElementById('changeAmount').textContent = `$${Math.max(0, change).toFixed(2)}`;

    const confirmBtn = document.getElementById('confirmPaymentBtn');
    confirmBtn.disabled = selectedPaymentMethod === 'cash' && cashReceived < total;
}

function processPayment() {
    if (selectedPaymentMethod === 'cash') {
        const total = calculateTotal();
        const cashReceived = parseFloat(document.getElementById('cashReceived').value) || 0;

        if (cashReceived < total) {
            showNotification('Insufficient cash received', 'error');
            return;
        }
    }

    // Simulate payment processing
    closePaymentModal();

    setTimeout(() => {
        document.getElementById('successModal').classList.add('active');
        playSuccessAnimation();
    }, 300);
}

function newTransaction() {
    document.getElementById('successModal').classList.remove('active');
    cart = [];
    updateCart();

    // Reset payment method to cash
    const paymentBtns = document.querySelectorAll('.payment-btn');
    paymentBtns.forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.method === 'cash') {
            btn.classList.add('active');
        }
    });
    selectedPaymentMethod = 'cash';
}

// Notification System
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : type === 'warning' ? '#f59e0b' : '#3b82f6'};
        color: white;
        border-radius: 0.75rem;
        font-weight: 600;
        z-index: 2000;
        animation: slideInRight 0.3s ease;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 2000);
}

// Helper Functions
function capitalizeFirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function playSuccessAnimation() {
    // Add confetti or celebration animation here if desired
    console.log('Payment successful!');
}

// Add CSS animations for notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
