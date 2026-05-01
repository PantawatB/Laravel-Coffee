<!-- dashboard.blade.php -->
<x-app-layout>
    <div class="min-h-screen bg-gray-100 py-6 flex justify-center">
        <div class="w-full max-w-7xl px-6 lg:px-8 grid grid-cols-12 gap-4">

            <!-- Sidebar Menu and Orders -->
            <div class="max-h-[695px] col-span-2 flex flex-col h-full relative">
                <!-- Menu and Orders Buttons -->
                <div class="flex-grow">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-4 flex items-center">
                        <button
                            class="w-full text-left py-3 font-semibold text-lg text-brown-700 dark:text-white flex items-center">
                            <i class="fas fa-mug-hot mr-2"></i> Menu
                        </button>
                        <img src="{{ asset('Photo/logoshop.png') }}" class="w-10 h-10 mr-2">
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-4 flex justify-between items-center">
                        <span class="text-lg font-semibold text-brown-700 dark:text-white">Orders</span>
                        <span id="order-count" class="bg-red-500 text-white rounded-full px-2 py-1 text-xs">0</span>
                    </div>
                </div>

                <!-- Logout Button -->
                <div class="absolute bottom-4 left-0 right-0">
                    <div class="bg-orange-200 rounded-lg shadow text-center hover:bg-orange-300">
                        <button class="px-4 py-5 w-full font-semibold bg-brown-500 text-black">Logout</button>
                    </div>
                </div>
            </div>


            <!-- Menu Categories -->
            <div class="col-span-7 bg-white dark:bg-gray-800 rounded-lg shadow p-6 max-h-[680px]">
                <h2 class="text-xl font-bold text-gray-700 dark:text-white mb-6">Categories</h2>

                <!-- Categories Selection Bar -->
                <div class="flex space-x-4 overflow-x-auto pb-4 mb-6">
                    <button onclick="showMenu('coffee')"
                        class="font-bold px-4 py-2 bg-orange-200 text-gray-700 rounded-lg focus:outline-none hover:bg-orange-300">Coffee</button>
                    <button onclick="showMenu('tea')"
                        class="font-bold px-4 py-2 bg-orange-200 text-gray-700 rounded-lg focus:outline-none hover:bg-orange-300">Tea</button>
                    <button onclick="showMenu('juice')"
                        class="font-bold px-4 py-2 bg-orange-200 text-gray-700 rounded-lg focus:outline-none hover:bg-orange-300">Juice</button>
                    <button onclick="showMenu('coffee_beans')"
                        class="font-bold px-4 py-2 bg-orange-200 text-gray-700 rounded-lg focus:outline-none hover:bg-orange-300">Coffee
                        Beans</button>
                </div>

                <!-- Items List -->
                @php
                    $menus = [
                        'coffee' => [
                            'Espresso' => 'espresso.png',
                            'Americano' => 'americano.png',
                            'Cappuccino' => 'cappuccino.png',
                            'Latte' => 'latte.png',
                            'Mocha' => 'mocha.png',
                            'Macchiato' => 'macchiato.png',
                            'Dirty' => 'dirty.png',
                            'Vietnamese' => 'vietnamese.png',
                            'Egg Coffee' => 'egg.png',
                            'Flat White' => 'flat.png',
                            'Affogato' => 'affogato.png',
                            'Cafe au Lait' => 'au.png',
                        ],
                        'tea' => [
                            'Bubble Tea' => 'bubble_tea.png',
                            'Thai Tea' => 'thai_tea.png',
                            'Green Tea' => 'green_tea.png',
                            'Matcha' => 'matcha.png',
                            'Black Tea' => 'black_tea.png',
                            'Strawberry Tea' => 'straw.png',
                            'Lemonade Tea' => 'lemon.png',
                            'Lipton Tea' => 'lipton.png',
                            'Cherry Tea' => 'cherry.png',
                            'Mixed Berry Tea' => 'mix.png',
                            'Watermelon Tea' => 'water_melon.png',
                            'Rose Tea' => 'rose.png',
                        ],
                        'juice' => [
                            'Watermelon' => 'watermelon_juice.png',
                            'Orange' => 'orange.png',
                            'Carrot' => 'carrot.png',
                            'Coconut' => 'coconut.png',
                            'Guava' => 'guava.png',
                            'Kiwi' => 'kiwi.png',
                            'Lemon juice' => 'lemon_juice.png',
                            'Mango' => 'mango.png',
                            'Papaya' => 'papaya.png',
                            'Pineapple' => 'pineapple.png',
                            'Strawberry' => 'strawberry_juice.png',
                            'Passion fruit' => 'passion.png',
                        ],
                        'coffee_beans' => [
                            'Arabica' => 'coffeebag.png',
                            'Robusta' => 'coffeebag.png',
                            'Liberica' => 'coffeebag.png',
                            'Excelsa' => 'coffeebag.png',
                            'Sumatra Mandheling' => 'coffeebag.png',
                            'Colombian Supremo' => 'coffeebag.png',
                            'Ethiopian Yirgacheffe' => 'coffeebag.png',
                            'Guatemalan Antigua' => 'coffeebag.png',
                            'Brazilian Santos' => 'coffeebag.png',
                            'Costa Rican Tarrazú' => 'coffeebag.png',
                            'Panama Geisha' => 'coffeebag.png',
                            'Hawaiian Kona' => 'coffeebag.png',
                        ],
                    ];
                @endphp

                @foreach($menus as $category => $items)
                    <div class="gap-x-5 gap-y-8 grid grid-cols-4 gap-6 menu-category {{ $category }} hidden">
                        <!-- Grid แถวละ 4 -->
                        @foreach($items as $item => $image)
                            <button onclick="addToBag('{{ $item }}', '{{ asset('Photo/' . $image) }}')"
                                class="hover:border-gray-300 hover:shadow-lg bg-white rounded-lg shadow p-4 flex flex-col items-center">
                                <img src="{{ asset('Photo/' . $image) }}" alt="{{ $item }}" class="w-15 h-16 mb-2">
                                <span class="font-semibold text-gray-700">{{ $item }}</span>
                            </button>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <!-- Order Summary -->
            <div
                class="max-h-[680px] col-span-3 flex flex-col justify-between bg-white dark:bg-gray-800 rounded-lg shadow p-6 h-full">
                <!-- Order Details -->
                <div class="flex-grow">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-gray-700 dark:text-white">Order No: #0000973</h3>
                        <i class="fas fa-trash text-gray-400 cursor-pointer" onclick="clearBag()"></i>
                    </div>
                    <p class="text-lg font-semibold text-gray-700 dark:text-white">Phone: 0987654321</p>
                    <p class="text-lg font-semibold text-gray-700 dark:text-white">Name: xxxxxxxx</p>

                    <!-- Order Items Display -->
                    <div id="order-items" class="mb-4" style="max-height: 440px; overflow-y: auto;"></div>
                    <!-- /////////////////////////// -->

                    <!-- Adjusted spacing for Empty Bag section -->
                    <div id="empty-bag" class="flex flex-col items-center justify-center h-full"
                        style="display: flex; height: calc(100% - 100px);">
                        <img src="{{ asset('Photo/empty_bag.png') }}" alt="Empty Bag" class="w-16 h-16 mb-4">
                        <p class="font-semibold text-gray-500 dark:text-gray-300">Your Bag is Empty</p>
                        <p class="text-gray-500 dark:text-gray-300">Looks like you haven't made your choice yet</p>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="bg-orange-200 rounded-lg shadow text-center hover:bg-orange-300">
                        <a href="{{ route('payment') }}"
                            class="mt-15 px-4 py-5 w-full font-semibold bg-brown-500 text-black block">
                            Order
                        </a>
                    </div>
                </div>
            </div>

            <script>
                let orderItems = [];

                function showMenu(category) {
                    // Hide all categories first
                    document.querySelectorAll('.menu-category').forEach(el => el.classList.add('hidden'));

                    // Show the selected category
                    document.querySelectorAll(`.${category}`).forEach(el => el.classList.remove('hidden'));
                }

                // Function to add items to the bag
                function addToBag(item, image) {
                    const existingItem = orderItems.find(order => order.item === item);
                    if (existingItem) {
                        // If the item already exists, increment its count
                        existingItem.count += 1;
                    } else {
                        // Otherwise, add a new item with a count of 1
                        orderItems.push({ item, image, count: 1 });
                    }

                    // Update the order summary display
                    updateOrderSummary();
                }

                // Function to update order summary
                function updateOrderSummary() {
                    const orderItemsContainer = document.getElementById('order-items');
                    const emptyBag = document.getElementById('empty-bag');
                    const orderCount = document.getElementById('order-count');

                    // Clear previous order items
                    orderItemsContainer.innerHTML = '';

                    if (orderItems.length === 0) {
                        // Show empty bag message
                        emptyBag.style.display = 'flex';
                        orderCount.textContent = '0'; // Update order count to 0
                    } else {
                        // Hide empty bag message
                        emptyBag.style.display = 'none';

                        // Display the items in the order summary
                        orderItems.forEach(order => {
                            const itemDiv = document.createElement('div');
                            itemDiv.className = 'flex justify-between items-center p-2 border-b';
                            itemDiv.innerHTML = `
                                <img src="${order.image}" alt="${order.item}" class="w-10 h-10 mr-2">
                                <span>${order.item} x${order.count}</span>
                                <button onclick="removeItem('${order.item}')" class="text-red-500 hover:underline">Remove</button>
                            `;
                            orderItemsContainer.appendChild(itemDiv);
                        });
                        // Update order count to the number of items in the bag
                        orderCount.textContent = orderItems.reduce((total, order) => total + order.count, 0);
                    }
                }

                // Function to remove an item from the bag
                function removeItem(item) {
                    // Remove the item from the orderItems array
                    const existingItem = orderItems.find(order => order.item === item);
                    if (existingItem) {
                        if (existingItem.count > 1) {
                            // If count is more than 1, decrement it
                            existingItem.count -= 1;
                        } else {
                            // Otherwise, remove the item
                            orderItems = orderItems.filter(order => order.item !== item);
                        }
                    }
                    updateOrderSummary(); // Update the order summary after removing
                }

                // Function to clear the bag
                function clearBag() {
                    orderItems = [];
                    updateOrderSummary();
                }

                // Initially show the coffee category
                document.addEventListener("DOMContentLoaded", () => showMenu('coffee'));
            </script>

</x-app-layout>