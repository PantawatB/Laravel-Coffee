<x-app-layout>
    @php
        $menus = [
            'coffee' => [
                ['name' => 'Espresso', 'image' => 'espresso.png', 'price' => 60],
                ['name' => 'Americano', 'image' => 'americano.png', 'price' => 50],
                ['name' => 'Cappuccino', 'image' => 'cappuccino.png', 'price' => 80],
                ['name' => 'Latte', 'image' => 'latte.png', 'price' => 80],
                ['name' => 'Mocha', 'image' => 'mocha.png', 'price' => 80],
                ['name' => 'Macchiato', 'image' => 'macchiato.png', 'price' => 50],
                ['name' => 'Dirty', 'image' => 'dirty.png', 'price' => 80],
                ['name' => 'Vietnamese', 'image' => 'vietnamese.png', 'price' => 75],
                ['name' => 'Egg Coffee', 'image' => 'egg.png', 'price' => 65],
                ['name' => 'Flat White', 'image' => 'flat.png', 'price' => 65],
                ['name' => 'Affogato', 'image' => 'affogato.png', 'price' => 65],
                ['name' => 'Cafe au Lait', 'image' => 'au.png', 'price' => 65],
            ],
            'tea' => [
                ['name' => 'Bubble Tea', 'image' => 'bubble_tea.png', 'price' => 45],
                ['name' => 'Thai Tea', 'image' => 'thai_tea.png', 'price' => 45],
                ['name' => 'Green Tea', 'image' => 'green_tea.png', 'price' => 45],
                ['name' => 'Matcha', 'image' => 'matcha.png', 'price' => 45],
                ['name' => 'Black Tea', 'image' => 'black_tea.png', 'price' => 25],
                ['name' => 'Strawberry Tea', 'image' => 'straw.png', 'price' => 35],
                ['name' => 'Lemonade Tea', 'image' => 'lemon.png', 'price' => 20],
                ['name' => 'Lipton Tea', 'image' => 'lipton.png', 'price' => 35],
                ['name' => 'Cherry Tea', 'image' => 'cherry.png', 'price' => 50],
                ['name' => 'Mixed Berry Tea', 'image' => 'mix.png', 'price' => 40],
                ['name' => 'Watermelon Tea', 'image' => 'water_melon.png', 'price' => 40],
                ['name' => 'Rose Tea', 'image' => 'rose.png', 'price' => 50],
            ],
            'juice' => [
                ['name' => 'Watermelon', 'image' => 'watermelon_juice.png', 'price' => 30],
                ['name' => 'Orange', 'image' => 'orange.png', 'price' => 30],
                ['name' => 'Carrot', 'image' => 'carrot.png', 'price' => 30],
                ['name' => 'Coconut', 'image' => 'coconut.png', 'price' => 30],
                ['name' => 'Guava', 'image' => 'guava.png', 'price' => 30],
                ['name' => 'Kiwi', 'image' => 'kiwi.png', 'price' => 35],
                ['name' => 'Lemon juice', 'image' => 'lemon_juice.png', 'price' => 25],
                ['name' => 'Mango', 'image' => 'mango.png', 'price' => 30],
                ['name' => 'Papaya', 'image' => 'papaya.png', 'price' => 30],
                ['name' => 'Pineapple', 'image' => 'pineapple.png', 'price' => 30],
                ['name' => 'Strawberry', 'image' => 'strawberry_juice.png', 'price' => 30],
                ['name' => 'Passion fruit', 'image' => 'passion.png', 'price' => 30],
            ],
            'coffee_beans' => [
                ['name' => 'Arabica', 'image' => 'coffeebag.png', 'price' => 199],
                ['name' => 'Robusta', 'image' => 'coffeebag.png', 'price' => 199],
                ['name' => 'Liberica', 'image' => 'coffeebag.png', 'price' => 250],
                ['name' => 'Excelsa', 'image' => 'coffeebag.png', 'price' => 250],
                ['name' => 'Sumatra Mandheling', 'image' => 'coffeebag.png', 'price' => 299],
                ['name' => 'Colombian Supremo', 'image' => 'coffeebag.png', 'price' => 350],
                ['name' => 'Ethiopian Yirgacheffe', 'image' => 'coffeebag.png', 'price' => 350],
                ['name' => 'Guatemalan Antigua', 'image' => 'coffeebag.png', 'price' => 350],
                ['name' => 'Brazilian Santos', 'image' => 'coffeebag.png', 'price' => 400],
                ['name' => 'Costa Rican Tarrazú', 'image' => 'coffeebag.png', 'price' => 400],
                ['name' => 'Panama Geisha', 'image' => 'coffeebag.png', 'price' => 400],
                ['name' => 'Hawaiian Kona', 'image' => 'coffeebag.png', 'price' => 400],
            ],
        ];
    @endphp

    <div class="min-h-[calc(100vh-5rem)] bg-gray-100 px-4 py-7 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-7xl gap-5 lg:grid-cols-[13rem_minmax(0,1fr)_20rem]">
            <aside class="flex min-h-[32rem] flex-col gap-4 lg:min-h-[calc(100vh-9rem)]">
                <div class="flex h-24 items-center justify-between rounded-lg bg-white px-6 shadow">
                    <span class="text-xl font-bold text-gray-900">Menu</span>
                    <img src="{{ asset('Photo/logoshop.png') }}" alt="Shop logo" class="h-14 w-14 object-contain">
                </div>

                <div class="flex h-16 items-center justify-between rounded-lg bg-white px-5 shadow">
                    <span class="text-xl font-bold text-gray-900">Orders</span>
                    <span id="order-count" class="flex h-8 min-w-8 items-center justify-center rounded-full bg-red-500 px-2 text-sm font-bold text-white">0</span>
                </div>

                <button onclick="showWishlistPopup()"
                    class="h-16 rounded-lg bg-white px-5 text-center text-lg font-bold text-gray-900 shadow transition hover:bg-orange-200">
                    Open Wishlist
                </button>

                <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                    @csrf
                    <button type="submit"
                        class="h-20 w-full rounded-lg bg-orange-200 px-5 text-lg font-bold text-black shadow transition hover:bg-orange-300">
                        Logout
                    </button>
                </form>
            </aside>

            <section class="rounded-lg bg-white p-6 shadow lg:min-h-[calc(100vh-9rem)]">
                <h2 class="mb-7 text-2xl font-bold text-gray-800">Categories</h2>

                <div class="mb-10 flex flex-wrap gap-4">
                    <button onclick="showMenu('coffee')" class="category-tab rounded-lg bg-orange-200 px-5 py-3 text-lg font-bold text-gray-800 transition hover:bg-orange-300">Coffee</button>
                    <button onclick="showMenu('tea')" class="category-tab rounded-lg bg-orange-200 px-5 py-3 text-lg font-bold text-gray-800 transition hover:bg-orange-300">Tea</button>
                    <button onclick="showMenu('juice')" class="category-tab rounded-lg bg-orange-200 px-5 py-3 text-lg font-bold text-gray-800 transition hover:bg-orange-300">Juice</button>
                    <button onclick="showMenu('coffee_beans')" class="category-tab rounded-lg bg-orange-200 px-5 py-3 text-lg font-bold text-gray-800 transition hover:bg-orange-300">Coffee Beans</button>
                </div>

                @foreach ($menus as $category => $items)
                    <div class="menu-category {{ $category }} hidden grid-cols-2 gap-5 sm:grid-cols-3 xl:grid-cols-4">
                        @foreach ($items as $item)
                            <button
                                onclick="addToBag('{{ $item['name'] }}', '{{ asset('Photo/' . $item['image']) }}', {{ $item['price'] }})"
                                class="flex h-36 flex-col items-center justify-center rounded-lg border border-gray-100 bg-white p-4 text-center shadow transition hover:border-orange-200 hover:shadow-lg">
                                <img src="{{ asset('Photo/' . $item['image']) }}" alt="{{ $item['name'] }}" class="mb-3 h-16 w-20 object-contain">
                                <span class="text-lg font-bold leading-tight text-gray-800">{{ $item['name'] }}</span>
                                <span class="text-base font-semibold text-gray-500">{{ $item['price'] }} ฿</span>
                            </button>
                        @endforeach
                    </div>
                @endforeach
            </section>

            <aside class="flex rounded-lg bg-white p-6 shadow lg:min-h-[calc(100vh-9rem)]">
                <div class="flex w-full flex-col">
                    <div class="mb-10">
                        <div class="mb-6 flex items-start justify-between gap-3">
                            <h3 class="text-2xl font-bold text-gray-800">Order No: #0000973</h3>
                            <button onclick="clearBag()" class="text-sm font-bold text-gray-400 transition hover:text-red-500" aria-label="Clear order">Clear</button>
                        </div>
                        <p class="text-xl font-semibold text-gray-800">Phone: 0987654321</p>
                        <p class="text-xl font-semibold text-gray-800">Name: {{ Auth::user()->name }}</p>
                    </div>

                    <div id="order-items" class="max-h-72 space-y-3 overflow-y-auto pr-1"></div>

                    <div id="empty-bag" class="flex flex-1 flex-col items-center justify-center text-center">
                        <img src="{{ asset('Photo/empty_bag.png') }}" alt="Empty bag" class="mb-5 h-20 w-20 object-contain">
                        <p class="text-lg font-bold text-gray-600">Your Bag is Empty</p>
                        <p class="max-w-56 text-lg leading-snug text-gray-500">Looks like you haven't made your choice yet</p>
                    </div>

                    <div class="mt-auto">
                        <div class="mb-5 flex h-16 items-center justify-between rounded-lg bg-green-200 px-4 shadow">
                            <span class="text-lg font-bold text-gray-900">Total</span>
                            <span class="total-price text-lg font-bold text-gray-900">0 ฿</span>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <button onclick="printconsole()"
                                class="h-20 rounded-lg bg-orange-200 px-4 text-lg font-bold text-black shadow transition hover:bg-orange-300">
                                Order
                            </button>
                            <button onclick="addAllToWishlist()"
                                class="h-20 rounded-lg bg-orange-200 px-4 text-lg font-bold text-black shadow transition hover:bg-orange-300">
                                Wishlist
                            </button>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <div id="wishlist-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50 px-4">
        <div class="relative max-h-[80vh] w-full max-w-md rounded-lg bg-white p-6 shadow-lg">
            <h3 class="mb-4 text-lg font-bold">Your Wishlist (<span id="wishlist-count">0</span>)</h3>
            <div id="wishlist-items" class="mb-16 max-h-[60vh] space-y-2 overflow-y-auto"></div>
            <button onclick="closeWishlistPopup()" class="absolute bottom-4 right-4 rounded bg-red-500 px-4 py-2 font-bold text-white hover:bg-red-600">
                Close
            </button>
        </div>
    </div>

    <script>
        let orderItems = [];
        let wishlistItems = [];
        let totalPrice = 0;

        function showMenu(category) {
            document.querySelectorAll('.menu-category').forEach(el => {
                el.classList.add('hidden');
                el.classList.remove('grid');
            });

            document.querySelectorAll(`.${category}`).forEach(el => {
                el.classList.remove('hidden');
                el.classList.add('grid');
            });
        }

        function addToBag(item, image, price) {
            const existingItem = orderItems.find(order => order.item === item);

            if (existingItem) {
                existingItem.count += 1;
            } else {
                orderItems.push({ item, image, price, count: 1 });
            }

            updateOrderSummary();
        }

        function updateOrderSummary() {
            const orderItemsContainer = document.getElementById('order-items');
            const emptyBag = document.getElementById('empty-bag');
            const orderCount = document.getElementById('order-count');
            const totalContainer = document.querySelector('.total-price');

            orderItemsContainer.innerHTML = '';
            totalPrice = 0;

            if (orderItems.length === 0) {
                emptyBag.style.display = 'flex';
                orderCount.textContent = '0';
                totalContainer.textContent = '0 ฿';
                return;
            }

            emptyBag.style.display = 'none';

            orderItems.forEach(order => {
                totalPrice += order.price * order.count;

                const itemDiv = document.createElement('div');
                itemDiv.className = 'grid grid-cols-[3rem_1fr_auto] items-center gap-3 rounded-lg border border-gray-100 bg-white p-2 shadow-sm';
                itemDiv.innerHTML = `
                    <img src="${order.image}" alt="${order.item}" class="h-12 w-12 object-contain">
                    <div class="min-w-0">
                        <p class="truncate font-bold text-gray-800">${order.item}</p>
                        <p class="font-semibold text-gray-500">${order.price * order.count} ฿</p>
                    </div>
                    <div class="flex flex-col items-end gap-1">
                        <span class="font-bold text-gray-800">x${order.count}</span>
                        <button onclick="removeItem('${order.item}')" class="rounded bg-red-500 px-2 py-1 text-xs font-bold text-white hover:bg-red-600">Remove</button>
                    </div>
                `;
                orderItemsContainer.appendChild(itemDiv);
            });

            orderCount.textContent = orderItems.reduce((total, order) => total + order.count, 0);
            totalContainer.textContent = totalPrice + ' ฿';
        }

        function removeItem(item) {
            const existingItem = orderItems.find(order => order.item === item);

            if (!existingItem) {
                return;
            }

            existingItem.count -= 1;

            if (existingItem.count <= 0) {
                orderItems = orderItems.filter(order => order.item !== item);
            }

            updateOrderSummary();
        }

        function printconsole() {
            console.log('Order items:', orderItems);
            orderItems = [];
            updateOrderSummary();
        }

        function clearBag() {
            orderItems = [];
            updateOrderSummary();
        }

        function showWishlistPopup() {
            const wishlistModal = document.getElementById('wishlist-modal');
            const wishlistItemsContainer = document.getElementById('wishlist-items');
            const wishlistCount = document.getElementById('wishlist-count');

            wishlistItemsContainer.innerHTML = '';

            if (wishlistItems.length === 0) {
                wishlistItemsContainer.innerHTML = '<p class="text-gray-500">Your wishlist is empty.</p>';
                wishlistCount.textContent = '0';
            } else {
                wishlistCount.textContent = wishlistItems.reduce((total, item) => total + item.count, 0);

                wishlistItems.forEach((wishlist, index) => {
                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'flex items-center justify-between gap-3 border-b p-2';
                    itemDiv.innerHTML = `
                        <img src="${wishlist.image}" alt="${wishlist.item}" class="h-10 w-10 object-contain">
                        <span class="flex-1 font-bold">${wishlist.item} x${wishlist.count}</span>
                        <button onclick="deleteFromWishlist(${index})" class="rounded bg-red-500 px-2 py-1 text-sm font-bold text-white hover:bg-red-600">Delete</button>
                    `;
                    wishlistItemsContainer.appendChild(itemDiv);
                });
            }

            wishlistModal.classList.remove('hidden');
            wishlistModal.classList.add('flex');
        }

        function closeWishlistPopup() {
            const wishlistModal = document.getElementById('wishlist-modal');
            wishlistModal.classList.add('hidden');
            wishlistModal.classList.remove('flex');
        }

        function addToWishlist(item, image) {
            const existingItem = wishlistItems.find(wishlist => wishlist.item === item);

            if (existingItem) {
                existingItem.count += 1;
            } else {
                wishlistItems.push({ item, image, count: 1 });
            }
        }

        function addAllToWishlist() {
            orderItems.forEach(order => addToWishlist(order.item, order.image));
            clearBag();
            showWishlistPopup();
        }

        function deleteFromWishlist(index) {
            const existingItem = wishlistItems[index];

            if (!existingItem) {
                return;
            }

            if (existingItem.count > 1) {
                existingItem.count -= 1;
            } else {
                wishlistItems.splice(index, 1);
            }

            showWishlistPopup();
        }

        document.addEventListener('DOMContentLoaded', () => showMenu('coffee'));
    </script>
</x-app-layout>
