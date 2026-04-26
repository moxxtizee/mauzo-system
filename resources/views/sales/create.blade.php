@extends('layouts.app')

@section('content')
<div x-data="posSystem()" class="flex flex-col lg:flex-row gap-6 h-[calc(100vh-8rem)]">
    
    <!-- Products Grid (Left Side) -->
    <div class="flex-1 flex flex-col bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="font-bold text-gray-800">Bidhaa (Products)</h3>
            <div class="relative w-64">
                <input type="text" x-model="searchQuery" placeholder="Tafuta bidhaa..." 
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
        
        <div class="flex-1 p-4 overflow-y-auto">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                <template x-for="product in filteredProducts" :key="product.id">
                    <div @click="addToCart(product)" 
                        class="bg-white border border-gray-200 rounded-lg p-4 cursor-pointer hover:border-blue-500 hover:shadow-md transition flex flex-col justify-between h-32">
                        <div>
                            <h4 class="font-medium text-gray-800 text-sm line-clamp-2" x-text="product.name"></h4>
                            <p class="text-xs text-gray-500 mt-1">Stock: <span x-text="product.stock" :class="product.stock < 5 ? 'text-red-500 font-bold' : ''"></span></p>
                        </div>
                        <div class="text-blue-600 font-bold text-sm">
                            Tsh <span x-text="formatMoney(product.selling_price)"></span>
                        </div>
                    </div>
                </template>
                <div x-show="filteredProducts.length === 0" class="col-span-full py-8 text-center text-gray-500">
                    Hakuna bidhaa iliyopatikana.
                </div>
            </div>
        </div>
    </div>

    <!-- Cart (Right Side) -->
    <div class="w-full lg:w-96 bg-white rounded-xl shadow-sm border border-gray-100 flex flex-col h-full">
        <div class="p-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h3 class="font-bold text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Kikapu (Cart)
            </h3>
            <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded-full" x-text="cart.length"></span>
        </div>

        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto p-4 space-y-3">
            <template x-for="(item, index) in cart" :key="index">
                <div class="flex justify-between items-center border-b border-gray-50 pb-3">
                    <div class="flex-1 pr-2">
                        <h4 class="text-sm font-medium text-gray-800 line-clamp-1" x-text="item.product.name"></h4>
                        <div class="text-xs text-gray-500 mt-1">
                            Tsh <span x-text="formatMoney(item.product.selling_price)"></span> x <span x-text="item.quantity"></span>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <!-- Quantity Controls -->
                        <div class="flex items-center border border-gray-200 rounded-md">
                            <button @click="decreaseQuantity(index)" class="px-2 py-1 text-gray-500 hover:bg-gray-100 rounded-l-md">-</button>
                            <span class="px-2 py-1 text-sm font-medium w-8 text-center" x-text="item.quantity"></span>
                            <button @click="increaseQuantity(index)" class="px-2 py-1 text-gray-500 hover:bg-gray-100 rounded-r-md">+</button>
                        </div>
                        <!-- Remove -->
                        <button @click="removeFromCart(index)" class="text-red-500 hover:text-red-700 p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </div>
            </template>
            
            <div x-show="cart.length === 0" class="h-full flex flex-col items-center justify-center text-gray-400">
                <svg class="w-16 h-16 mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <p class="text-sm">Kikapu kipo wazi</p>
            </div>
        </div>

        <!-- Checkout Section -->
        <div class="p-4 border-t border-gray-100 bg-gray-50">
            <div class="flex justify-between items-center mb-4">
                <span class="text-gray-600 font-medium">Jumla Kuu:</span>
                <span class="text-2xl font-bold text-gray-800">Tsh <span x-text="formatMoney(cartTotal)"></span></span>
            </div>
            
            <form action="{{ route('sales.store') }}" method="POST" id="checkout-form">
                @csrf
                <!-- Using a hidden input array trick since Laravel accepts arrays. But to keep it simple with existing controller that takes single item, we will submit the first item for now, OR we need to update SaleController to accept arrays. Wait, SaleController currently only accepts single product! We need to adjust either the controller or submit one by one. To keep it simple, we will loop and submit via JS or just submit the first item if cart has 1 item. Actually, let's update SaleController to handle arrays, but the prompt says 'keep system simple'. We can just submit the form with arrays and update the controller slightly. Wait! Let's look at the existing SaleController. It expects product_id and quantity. We can just serialize the cart and send it to a slightly modified store method. -->
                <input type="hidden" name="cart_data" x-bind:value="JSON.stringify(cart)">
                
                <button type="button" @click="submitSale()" :disabled="cart.length === 0" 
                    class="w-full bg-green-600 hover:bg-green-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-bold py-3 px-4 rounded-lg transition duration-300 flex justify-center items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Kamilisha Mauzo
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function posSystem() {
        return {
            products: @json(array_values($products)),
            searchQuery: '',
            cart: [],
            
            get filteredProducts() {
                if (this.searchQuery === '') {
                    return this.products;
                }
                return this.products.filter(p => p.name.toLowerCase().includes(this.searchQuery.toLowerCase()));
            },
            
            get cartTotal() {
                return this.cart.reduce((total, item) => total + (item.product.selling_price * item.quantity), 0);
            },
            
            addToCart(product) {
                if (product.stock <= 0) {
                    alert('Bidhaa hii imeisha stoo!');
                    return;
                }
                
                const existingIndex = this.cart.findIndex(item => item.product.id === product.id);
                if (existingIndex > -1) {
                    if (this.cart[existingIndex].quantity < product.stock) {
                        this.cart[existingIndex].quantity++;
                    } else {
                        alert('Huwezi kuuza zaidi ya idadi iliyopo stoo!');
                    }
                } else {
                    this.cart.push({
                        product: product,
                        quantity: 1
                    });
                }
            },
            
            increaseQuantity(index) {
                const item = this.cart[index];
                if (item.quantity < item.product.stock) {
                    item.quantity++;
                } else {
                    alert('Huwezi kuuza zaidi ya idadi iliyopo stoo!');
                }
            },
            
            decreaseQuantity(index) {
                if (this.cart[index].quantity > 1) {
                    this.cart[index].quantity--;
                } else {
                    this.removeFromCart(index);
                }
            },
            
            removeFromCart(index) {
                this.cart.splice(index, 1);
            },
            
            formatMoney(amount) {
                return amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            },

            submitSale() {
                if (this.cart.length === 0) return;
                // Because we are submitting multiple items to a simple backend, we'll format the hidden input and submit the form.
                document.getElementById('checkout-form').submit();
            }
        }
    }
</script>
@endpush
@endsection
