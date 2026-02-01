@extends('layouts.app')

@section('page-title', 'Point of Sale')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 h-[calc(100vh-12rem)]">
        <!-- Products Section -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6 overflow-hidden flex flex-col">
            <div class="mb-4">
                <input type="text" id="searchProduct" placeholder="Search products by name, SKU, or barcode..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>

            <div class="flex-1 overflow-y-auto">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4" id="productGrid">
                    @foreach($products as $product)
                        <div class="product-card border border-gray-200 rounded-lg p-4 hover:shadow-lg transition cursor-pointer"
                            data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price }}"
                            data-stock="{{ $product->stock }}">
                            <div class="bg-gray-100 rounded-lg h-32 flex items-center justify-center mb-3">
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                                        class="h-full w-full object-cover rounded-lg">
                                @else
                                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                @endif
                            </div>
                            <h3 class="font-semibold text-gray-900 text-sm mb-1 truncate">{{ $product->name }}</h3>
                            <p class="text-xs text-gray-600 mb-2">{{ $product->category->name }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-indigo-600 font-bold">Rp
                                    {{ number_format($product->price, 0, ',', '.') }}</span>
                                <span class="text-xs text-gray-500">Stock: {{ $product->stock }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Cart Section -->
        <div class="bg-white rounded-lg shadow-md p-6 flex flex-col">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Shopping Cart</h2>

            <!-- Customer Selection -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Customer (Optional)</label>
                <select id="customerId"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    <option value="">Walk-in Customer</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Cart Items -->
            <div class="flex-1 overflow-y-auto mb-4 border-t border-b border-gray-200 py-4" id="cartItems">
                <p class="text-gray-500 text-center py-8 text-sm">Cart is empty</p>
            </div>

            <!-- Totals -->
            <div class="space-y-2 mb-4">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Subtotal:</span>
                    <span class="font-semibold" id="subtotal">Rp 0</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Tax (10%):</span>
                    <span class="font-semibold" id="tax">Rp 0</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Discount:</span>
                    <input type="number" id="discount" value="0" min="0"
                        class="w-24 px-2 py-1 border border-gray-300 rounded text-right">
                </div>
                <div class="flex justify-between text-lg font-bold border-t pt-2">
                    <span>Total:</span>
                    <span class="text-indigo-600" id="total">Rp 0</span>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                <select id="paymentMethod"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    <option value="cash">Cash</option>
                    <option value="card">Card</option>
                    <option value="transfer">Transfer</option>
                    <option value="e-wallet">E-Wallet</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="space-y-2">
                <button id="checkoutBtn"
                    class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 px-4 rounded-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition shadow-lg disabled:opacity-50 disabled:cursor-not-allowed"
                    disabled>
                    Checkout
                </button>
                <button id="clearCartBtn"
                    class="w-full bg-gray-200 text-gray-700 py-2 px-4 rounded-lg font-semibold hover:bg-gray-300 transition">
                    Clear Cart
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let cart = [];

            // Add product to cart
            document.querySelectorAll('.product-card').forEach(card => {
                card.addEventListener('click', function () {
                    const productId = this.dataset.id;
                    const productName = this.dataset.name;
                    const productPrice = parseFloat(this.dataset.price);
                    const productStock = parseInt(this.dataset.stock);

                    const existingItem = cart.find(item => item.id === productId);

                    if (existingItem) {
                        if (existingItem.quantity < productStock) {
                            existingItem.quantity++;
                        } else {
                            alert('Insufficient stock!');
                            return;
                        }
                    } else {
                        if (productStock > 0) {
                            cart.push({
                                id: productId,
                                name: productName,
                                price: productPrice,
                                quantity: 1,
                                stock: productStock
                            });
                        } else {
                            alert('Product out of stock!');
                            return;
                        }
                    }

                    updateCart();
                });
            });

            // Update cart display
            function updateCart() {
                const cartItemsDiv = document.getElementById('cartItems');

                if (cart.length === 0) {
                    cartItemsDiv.innerHTML = '<p class="text-gray-500 text-center py-8 text-sm">Cart is empty</p>';
                    document.getElementById('checkoutBtn').disabled = true;
                } else {
                    let html = '<div class="space-y-2">';
                    cart.forEach((item, index) => {
                        html += `
                        <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                            <div class="flex-1">
                                <p class="font-medium text-sm">${item.name}</p>
                                <p class="text-xs text-gray-600">Rp ${item.price.toLocaleString('id-ID')}</p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <button onclick="decreaseQuantity(${index})" class="w-6 h-6 bg-gray-200 rounded hover:bg-gray-300">-</button>
                                <span class="w-8 text-center">${item.quantity}</span>
                                <button onclick="increaseQuantity(${index})" class="w-6 h-6 bg-gray-200 rounded hover:bg-gray-300">+</button>
                                <button onclick="removeItem(${index})" class="ml-2 text-red-600 hover:text-red-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    `;
                    });
                    html += '</div>';
                    cartItemsDiv.innerHTML = html;
                    document.getElementById('checkoutBtn').disabled = false;
                }

                updateTotals();
            }

            // Update totals
            function updateTotals() {
                const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                const tax = subtotal * 0.1;
                const discount = parseFloat(document.getElementById('discount').value) || 0;
                const total = subtotal + tax - discount;

                document.getElementById('subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
                document.getElementById('tax').textContent = 'Rp ' + tax.toLocaleString('id-ID');
                document.getElementById('total').textContent = 'Rp ' + total.toLocaleString('id-ID');
            }

            function increaseQuantity(index) {
                if (cart[index].quantity < cart[index].stock) {
                    cart[index].quantity++;
                    updateCart();
                } else {
                    alert('Insufficient stock!');
                }
            }

            function decreaseQuantity(index) {
                if (cart[index].quantity > 1) {
                    cart[index].quantity--;
                    updateCart();
                }
            }

            function removeItem(index) {
                cart.splice(index, 1);
                updateCart();
            }

            // Clear cart
            document.getElementById('clearCartBtn').addEventListener('click', function () {
                if (confirm('Are you sure you want to clear the cart?')) {
                    cart = [];
                    updateCart();
                }
            });

            // Discount input change
            document.getElementById('discount').addEventListener('input', updateTotals);

            // Checkout
            document.getElementById('checkoutBtn').addEventListener('click', async function () {
                if (cart.length === 0) return;

                const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                const tax = subtotal * 0.1;
                const discount = parseFloat(document.getElementById('discount').value) || 0;
                const total = subtotal + tax - discount;

                const data = {
                    customer_id: document.getElementById('customerId').value || null,
                    items: cart.map(item => ({
                        product_id: item.id,
                        quantity: item.quantity,
                        price: item.price
                    })),
                    subtotal: subtotal,
                    tax: tax,
                    discount: discount,
                    total: total,
                    payment_method: document.getElementById('paymentMethod').value,
                    payment_amount: total
                };

                try {
                    const response = await fetch('{{ route("pos.checkout") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify(data)
                    });

                    const result = await response.json();

                    if (result.success) {
                        alert('Transaction completed successfully!\nTransaction Number: ' + result.transaction_number);
                        cart = [];
                        updateCart();
                        document.getElementById('customerId').value = '';
                        document.getElementById('discount').value = 0;

                        // Open receipt in new window
                        window.open('/transactions/' + result.transaction_id + '/receipt', '_blank');
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    alert('An error occurred. Please try again.');
                    console.error(error);
                }
            });

            // Search products
            document.getElementById('searchProduct').addEventListener('input', function (e) {
                const search = e.target.value.toLowerCase();
                document.querySelectorAll('.product-card').forEach(card => {
                    const name = card.dataset.name.toLowerCase();
                    if (name.includes(search)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        </script>
    @endpush
@endsection