<script setup lang="ts">
import { ref, onMounted, computed } from "vue";
import { useRoute } from "vue-router";
import { getProducts, type Product } from "../api";
import { ShoppingCartIcon, PlusIcon, MinusIcon, ArrowRightIcon, CheckCircleIcon } from "@heroicons/vue/24/outline";

interface CartItem extends Product {
  quantity: number;
}

const route = useRoute();
const products = ref<Product[]>([]);
const cart = ref<CartItem[]>(JSON.parse(localStorage.getItem("cart") || "[]"));
const isLoading = ref(true);
const showSuccessMessage = ref(route.query.order === "success");

onMounted(async () => {
  try {
    const res = await getProducts();
    products.value = res.data;
  } catch (error) {
    console.error("Failed to load products:", error);
  } finally {
    isLoading.value = false;
  }
  
  // Hide success message after 5 seconds
  if (showSuccessMessage.value) {
    setTimeout(() => {
      showSuccessMessage.value = false;
    }, 5000);
  }
});

const cartTotal = computed(() => {
  return cart.value.reduce((sum, item) => sum + item.price * item.quantity, 0);
});

const cartItemCount = computed(() => {
  return cart.value.reduce((sum, item) => sum + item.quantity, 0);
});

function addToCart(product: Product) {
  const existing = cart.value.find(p => p.id === product.id);

  if (existing) {
    existing.quantity++;
  } else {
    cart.value.push({ ...product, quantity: 1 });
  }

  localStorage.setItem("cart", JSON.stringify(cart.value));
}

function removeFromCart(productId: number) {
  const index = cart.value.findIndex(p => p.id === productId);
  const item = index > -1 ? cart.value[index] : undefined;
  if (item) {
    if (item.quantity > 1) {
      item.quantity--;
    } else {
      cart.value.splice(index, 1);
    }
    localStorage.setItem("cart", JSON.stringify(cart.value));
  }
}
</script>

<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
    <!-- Header -->
    <header class="bg-white/90 backdrop-blur-sm shadow-md sticky top-0 z-50 border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-lg flex items-center justify-center shadow-md">
              <ShoppingCartIcon class="w-4 h-4 text-white" />
            </div>
            <h1 class="text-2xl font-bold text-gray-900">
              Product Catalog
            </h1>
          </div>
          <div class="flex items-center gap-4">
            <RouterLink
              to="/checkout"
              class="relative flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-5 py-2.5 rounded-lg font-medium text-sm transition-all duration-200 shadow-md hover:shadow-lg hover:scale-105"
            >
              <ShoppingCartIcon class="w-4 h-4" />
              <span>Checkout</span>
              <span
                v-if="cartItemCount > 0"
                class="absolute -top-1.5 -right-1.5 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-md"
              >
                {{ cartItemCount }}
              </span>
            </RouterLink>
          </div>
        </div>
      </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Success Message -->
      <div
        v-if="showSuccessMessage"
        class="mb-6 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 rounded-xl shadow-lg flex items-center gap-3 animate-slide-down"
      >
        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
          <CheckCircleIcon class="w-5 h-5 text-white" />
        </div>
        <div class="flex-1">
          <p class="font-bold text-green-900">Order Placed Successfully!</p>
          <p class="text-sm text-green-700">You will receive a confirmation email shortly.</p>
        </div>
      </div>

      <!-- Loading State -->
      <div
        v-if="isLoading"
        class="flex flex-col items-center justify-center py-32"
      >
        <div class="relative">
          <div class="animate-spin rounded-full h-12 w-12 border-[3px] border-blue-200 border-t-blue-600"></div>
          <div class="absolute inset-0 flex items-center justify-center">
            <ShoppingCartIcon class="w-5 h-5 text-blue-600" />
          </div>
        </div>
        <p class="mt-4 text-gray-600 font-medium">Loading products...</p>
      </div>

      <!-- Products Grid -->
      <div v-else-if="products.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
        <div
          v-for="product in products"
          :key="product.id"
          class="group bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 overflow-hidden border border-gray-200 hover:border-blue-300 transform hover:-translate-y-0.5"
        >
          <!-- Product Image Placeholder -->
          <div class="h-24 bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 flex items-center justify-center relative overflow-hidden border-b border-gray-100">
            <ShoppingCartIcon class="w-8 h-8 text-blue-400/60" />
          </div>
          
          <div class="p-5">
            <div class="flex items-start justify-between mb-3">
            <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition-colors flex-1">
              {{ product.name }}
            </h3>
              <span v-if="product.stock > 0" class="ml-2 px-2.5 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                In Stock
              </span>
            </div>
            <p class="text-gray-600 mb-5 line-clamp-2 text-sm leading-relaxed">{{ product.description }}</p>
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
              <div>
                <span class="text-2xl font-bold text-blue-600">
                  ₱{{ product.price.toLocaleString() }}
                </span>
              </div>
              <button
                @click="addToCart(product)"
                class="flex items-center gap-1.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-4 py-2 rounded-lg font-medium text-sm transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105 active:scale-95"
              >
                <PlusIcon class="w-4 h-4" />
                <span>Add</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-32">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <ShoppingCartIcon class="w-8 h-8 text-gray-400" />
        </div>
        <p class="text-gray-500 text-base font-medium">No products available at the moment.</p>
      </div>

      <!-- Cart Section -->
      <div
        v-if="cart.length > 0"
        class="bg-white rounded-xl shadow-lg p-6 mt-10 border border-gray-200"
      >
        <div class="flex items-center gap-2.5 mb-6">
          <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg flex items-center justify-center shadow-md">
            <ShoppingCartIcon class="w-4 h-4 text-white" />
          </div>
          <h2 class="text-2xl font-bold text-gray-900">Shopping Cart</h2>
          <span class="ml-auto px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">
            {{ cartItemCount }} {{ cartItemCount === 1 ? 'item' : 'items' }}
          </span>
        </div>
        
        <div class="space-y-3 mb-8">
          <div
            v-for="item in cart"
            :key="item.id"
            class="flex items-center justify-between p-5 bg-gradient-to-r from-gray-50 to-blue-50/30 rounded-xl hover:from-blue-50 hover:to-indigo-50/30 transition-all duration-200 border border-gray-100 hover:border-blue-200 hover:shadow-md"
          >
            <div class="flex-1">
              <h4 class="font-semibold text-gray-900 mb-1">{{ item.name }}</h4>
              <p class="text-sm text-gray-600">₱{{ item.price.toLocaleString() }} each</p>
            </div>
            <div class="flex items-center gap-6">
              <div class="flex items-center gap-3 bg-white rounded-xl p-1 shadow-inner border border-gray-200">
                <button
                  @click="removeFromCart(item.id)"
                  class="w-9 h-9 flex items-center justify-center bg-gray-100 hover:bg-red-100 hover:text-red-600 rounded-lg transition-all duration-200 active:scale-95"
                >
                  <MinusIcon class="w-4 h-4" />
                </button>
                <span class="w-12 text-center font-bold text-gray-900 text-lg">{{ item.quantity }}</span>
                <button
                  @click="addToCart(item)"
                  class="w-9 h-9 flex items-center justify-center bg-gray-100 hover:bg-green-100 hover:text-green-600 rounded-lg transition-all duration-200 active:scale-95"
                >
                  <PlusIcon class="w-4 h-4" />
                </button>
              </div>
              <span class="text-xl font-extrabold text-gray-900 w-32 text-right">
                ₱{{ (item.price * item.quantity).toLocaleString() }}
              </span>
            </div>
          </div>
        </div>
        
        <div class="border-t border-gray-200 pt-5 bg-gray-50 rounded-lg p-4 mt-4">
          <div class="flex items-center justify-between mb-5">
            <span class="text-lg font-semibold text-gray-700">Total Amount:</span>
            <span class="text-2xl font-bold text-blue-600">
              ₱{{ cartTotal.toLocaleString() }}
            </span>
          </div>
          <RouterLink
            to="/checkout"
            class="flex items-center justify-center gap-2 w-full bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white py-3 rounded-lg font-semibold transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-[1.01] active:scale-100"
          >
            <span>Proceed to Checkout</span>
            <ArrowRightIcon class="w-4 h-4" />
          </RouterLink>
        </div>
      </div>
    </main>
  </div>
</template>
