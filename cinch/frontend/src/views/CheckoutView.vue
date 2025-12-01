<script setup lang="ts">
import { ref, computed, onMounted } from "vue";
import { useRouter } from "vue-router";
import { placeOrder } from "../api";
import { ArrowLeftIcon, LockClosedIcon, CheckCircleIcon } from "@heroicons/vue/24/outline";

interface CartItem {
  id: number;
  name: string;
  price: number;
  quantity: number;
}

const router = useRouter();
const user_name = ref<string>("");
const user_email = ref<string>("");
const cart = ref<CartItem[]>(JSON.parse(localStorage.getItem("cart") || "[]"));
const isSubmitting = ref(false);
const errorMessage = ref<string>("");

onMounted(() => {
  if (cart.value.length === 0) {
    router.push("/");
  }
});

const cartTotal = computed(() => {
  return cart.value.reduce((sum, item) => sum + item.price * item.quantity, 0);
});

const cartItemCount = computed(() => {
  return cart.value.reduce((sum, item) => sum + item.quantity, 0);
});

async function submitOrder() {
  errorMessage.value = "";

  if (!user_name.value.trim()) {
    errorMessage.value = "Please enter your name.";
    return;
  }

  if (!user_email.value.trim()) {
    errorMessage.value = "Please enter your email address.";
    return;
  }

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(user_email.value)) {
    errorMessage.value = "Please enter a valid email address.";
    return;
  }

  isSubmitting.value = true;

  try {
    const payload = {
      user_name: user_name.value.trim(),
      user_email: user_email.value.trim(),
      items: cart.value.map(i => ({
        product_id: i.id,
        quantity: i.quantity
      }))
    };

    await placeOrder(payload);

    localStorage.removeItem("cart");
    router.push("/?order=success");
  } catch (error: any) {
    errorMessage.value = error.response?.data?.message || "Failed to place order. Please try again.";
  } finally {
    isSubmitting.value = false;
  }
}
</script>

<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
    <!-- Header -->
    <header class="bg-white/90 backdrop-blur-sm shadow-md border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex items-center justify-between">
          <h1 class="text-2xl font-bold text-gray-900">
            Checkout
          </h1>
          <RouterLink
            to="/"
            class="flex items-center gap-1.5 text-blue-600 hover:text-blue-700 font-medium text-sm transition-colors"
          >
            <ArrowLeftIcon class="w-4 h-4" />
            <span>Back to Products</span>
          </RouterLink>
        </div>
      </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Summary -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-xl shadow-lg p-5 sticky top-20 border border-gray-200">
            <h2 class="text-xl font-bold text-gray-900 mb-5 flex items-center gap-2">
              <CheckCircleIcon class="w-5 h-5 text-blue-600" />
              <span>Order Summary</span>
            </h2>
            
            <div class="space-y-3 mb-6 max-h-96 overflow-y-auto pr-2">
              <div
                v-for="item in cart"
                :key="item.id"
                class="flex items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-blue-50/30 rounded-xl border border-gray-100"
              >
                <div class="flex-1">
                  <p class="font-bold text-gray-900">{{ item.name }}</p>
                  <p class="text-sm text-gray-600 mt-1">Qty: {{ item.quantity }} × ₱{{ item.price.toLocaleString() }}</p>
                </div>
                <span class="text-lg font-extrabold text-gray-900 ml-4">
                  ₱{{ (item.price * item.quantity).toLocaleString() }}
                </span>
              </div>
            </div>

            <div class="border-t border-gray-200 pt-4 space-y-3 bg-gray-50 rounded-lg p-4 mt-4">
              <div class="flex items-center justify-between text-gray-700 font-semibold">
                <span>Items ({{ cartItemCount }})</span>
                <span>₱{{ cartTotal.toLocaleString() }}</span>
              </div>
              <div class="flex items-center justify-between text-xl font-bold text-gray-900 pt-2 border-t border-gray-200">
                <span>Total</span>
                <span class="text-blue-600">
                  ₱{{ cartTotal.toLocaleString() }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Checkout Form -->
        <div class="lg:col-span-2">
          <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
            <div class="flex items-center gap-2.5 mb-6">
              <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-lg flex items-center justify-center shadow-md">
                <CheckCircleIcon class="w-4 h-4 text-white" />
              </div>
              <h2 class="text-xl font-bold text-gray-900">Shipping Information</h2>
            </div>

            <!-- Error Message -->
            <div
              v-if="errorMessage"
              class="mb-6 p-4 bg-red-50 border-2 border-red-200 rounded-xl shadow-sm"
            >
              <p class="text-red-800 font-medium">{{ errorMessage }}</p>
            </div>

            <form @submit.prevent="submitOrder" class="space-y-6">
              <div>
                <label
                  for="name"
                  class="block text-sm font-bold text-gray-700 mb-2"
                >
                  Full Name <span class="text-red-500">*</span>
                </label>
                <input
                  id="name"
                  v-model="user_name"
                  type="text"
                  required
                  placeholder="Enter your full name"
                  class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all duration-200 bg-white hover:border-gray-300 shadow-sm"
                />
              </div>

              <div>
                <label
                  for="email"
                  class="block text-sm font-bold text-gray-700 mb-2"
                >
                  Email Address <span class="text-red-500">*</span>
                </label>
                <input
                  id="email"
                  v-model="user_email"
                  type="email"
                  required
                  placeholder="Enter your email address"
                  class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all duration-200 bg-white hover:border-gray-300 shadow-sm"
                />
                <p class="mt-2 text-xs text-gray-500 flex items-center gap-1.5">
                  <CheckCircleIcon class="w-3.5 h-3.5 text-blue-500" />
                  We'll send your order confirmation to this email
                </p>
              </div>

              <div class="pt-6">
                <button
                  type="submit"
                  :disabled="isSubmitting"
                  class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 disabled:from-blue-400 disabled:to-indigo-400 disabled:cursor-not-allowed text-white py-3 rounded-lg font-semibold transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-[1.01] disabled:transform-none active:scale-100"
                >
                  <span v-if="!isSubmitting" class="flex items-center justify-center gap-2">
                    <CheckCircleIcon class="w-4 h-4" />
                    <span>Place Order</span>
                  </span>
                  <span v-else class="flex items-center justify-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Processing Order...
                  </span>
                </button>
              </div>
            </form>

            <div class="mt-6 pt-5 border-t border-gray-200">
              <div class="flex items-center justify-center gap-1.5 text-xs text-gray-600">
                <LockClosedIcon class="w-4 h-4 text-green-600" />
                <span class="font-medium">Your payment information is secure and encrypted</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>
