<template>
  <div class="min-h-screen bg-gray-100 py-6 flex justify-center">
    <div class="w-full max-w-7xl px-6 lg:px-8 grid grid-cols-12 gap-4">
      <!-- Sidebar Menu and Orders -->
      <div class="max-h-[695px] col-span-2 flex flex-col h-full relative">
        <!-- Menu and Orders Buttons -->
        <div class="flex-grow">
          <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-4 flex items-center">
            <div
              class="w-full text-left py-3 font-semibold text-lg text-brown-700 dark:text-white flex items-center">
              <i class="fas fa-mug-hot mr-2"></i> Menu
            </div>
            <!-- <img src="{{ asset('Photo/logoshop.png') }}" class="w-10 h-10 mr-2"> -->
          </div>
          <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mb-4 flex justify-between items-center">
            <span class="text-lg font-semibold text-brown-700 dark:text-white">Orders</span>
            <span id="order-count" class="bg-red-500 text-white rounded-full px-2 py-1 text-xs">0</span>
          </div>
          <div class="left-0 right-0">
            <div class="bg-white rounded-lg shadow text-center hover:bg-orange-300">
              <button onclick="showWishlistPopup()"
                  class="px-4 py-5 w-full font-semibold bg-brown-500 text-black">Open
                  Wishlist</button>
            </div>
          </div>
          <div class="left-0 right-0 mt-4">
            <div class="bg-white rounded-lg shadow text-center hover:bg-orange-300">
              <a href="{{ route('vue.page') }}"
                  class="block px-4 py-5 w-full font-semibold bg-brown-500 text-black">
                  Go to vue Page
              </a>
            </div>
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
      <div class="col-span-7 bg-white dark:bg-gray-800 rounded-lg shadow p-6 max-h-[690px]">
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
        <div v-for="(category, index) in categories" :key="index" class="gap-x-5 gap-y-5 grid grid-cols-4 menu-category" :class="category">
          <!-- Grid แถวละ 4 -->
          <button v-for="(item, i) in category.items" :key="i"
            @click="addToBag(item.name, item.image, item.price)"
            class="hover:border-gray-300 hover:shadow-lg bg-white rounded-lg shadow p-3 flex flex-col items-center">
            <!-- <img :src="../../../public/Photo/item.png" :alt="item.name" class="w-15 h-16 mb-2"> -->
            <span class="font-semibold text-gray-700">{{ item.name }}</span>
            <span class="font-semibold text-sm text-gray-500">{{ item.price }} ฿</span>
          </button>
        </div>
      </div>

      <!-- Order Summary -->
      <div
          class="max-h-[690px] col-span-3 flex flex-col justify-between bg-white dark:bg-gray-800 rounded-lg shadow p-6 overflow-hidden">
        <div class="flex-grow">
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-700 dark:text-white">Order No: #0000973</h3>
            <i class="fas fa-trash text-gray-400 cursor-pointer" @click="clearBag()"></i>
          </div>
          <p class="text-lg font-semibold text-gray-700 dark:text-white">Phone: 0987654321</p>
          <p class="text-lg font-semibold text-gray-700 dark:text-white">Name: {{ userName }}</p>

          <!-- Order Items Display -->
          <div id="order-items" class="mb-2" style="max-height: 360px; overflow-y: auto; overflow-x: hidden;">
            <div v-if="orderItems.length === 0" class="flex flex-col items-center justify-center h-full">
              <img src="../../../public/Photo/empty_bag.png" alt="Empty Bag" class="w-16 h-16 mb-4">
              <p class="font-semibold text-gray-500 dark:text-gray-300">Your Bag is Empty</p>
              <p class="text-gray-500 dark:text-gray-300">Looks like you haven't made your choice yet</p>
            </div>

            <div v-for="(order, index) in orderItems" :key="index" class="flex justify-between items-center p-2 border-b-2">
              <img :src="order.image" :alt="order.item" class="w-10 h-10 mr-2">
              <div class="flex flex-col">
                <span class="font-semibold">{{ order.item }}</span>
                <span class="font-semibold text-gray-700">{{ order.price * order.count }} ฿</span>
              </div>
              <span class="font-semibold">x{{ order.count }}</span>
              <button @click="removeItem(order.item)" class="text-white bg-red-500 hover:bg-red-600 font-semibold x-2 px-2 py-1 rounded">Remove</button>
            </div>
          </div>
        </div>

        <div class="bg-green-200 dark:bg-gray-800 rounded-lg shadow p-3 mb-1 flex items-center justify-between">
          <div class="font-semibold text-lg text-brown-700 dark:text-white">Total</div>
          <div class="font-semibold text-lg text-brown-700 dark:text-white">{{ totalPrice }} ฿</div>
        </div>

        <div class="mt-4 flex justify-between">
          <div class="bg-orange-200 rounded-lg shadow text-center hover:bg-orange-300 flex-1 mr-2">
            <button @click="placeOrder"
                class="mt-15 px-4 py-5 w-full font-semibold bg-brown-500 text-black block">Order</button>
          </div>
          <div class="bg-orange-200 rounded-lg shadow text-center hover:bg-orange-300 flex-1 ml-2">
            <button @click="addAllToWishlist"
                class="mt-15 px-4 py-5 w-full font-semibold bg-brown-500 text-black">Wishlist</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      categories: [
        { name: 'coffee', items: [ /* ข้อมูลของเมนูกาแฟ */ ] },
        { name: 'tea', items: [ /* ข้อมูลของเมนูชา */ ] },
        { name: 'juice', items: [ /* ข้อมูลของเมนูน้ำผลไม้ */ ] },
        { name: 'coffee_beans', items: [ /* ข้อมูลของเมล็ดกาแฟ */ ] }
      ],
      orderItems: [],
      totalPrice: 0,
      userName: 'User Name'
    };
  },
  methods: {
    showMenu(category) {
      this.categories.forEach(cat => {
        if (cat.name === category) {
          cat.isVisible = true;
        } else {
          cat.isVisible = false;
        }
      });
    },
    addToBag(item, image, price) {
      const existingItem = this.orderItems.find(order => order.item === item);
      if (existingItem) {
        existingItem.count += 1;
      } else {
        this.orderItems.push({ item, image, price, count: 1 });
      }
      this.updateTotalPrice();
    },
    removeItem(item) {
      const index = this.orderItems.findIndex(order => order.item === item);
      if (index !== -1) {
        this.orderItems.splice(index, 1);
        this.updateTotalPrice();
      }
    },
    clearBag() {
      this.orderItems = [];
      this.updateTotalPrice();
    },
    updateTotalPrice() {
      this.totalPrice = this.orderItems.reduce((total, order) => total + (order.price * order.count), 0);
    },
    placeOrder() {
      alert('Order placed');
    },
    addAllToWishlist() {
      alert('Added all to wishlist');
    }
  }
};
</script>

<style scoped>
.menu-category {
  display: none;
}

.menu-category.isVisible {
  display: grid;
}
</style>
