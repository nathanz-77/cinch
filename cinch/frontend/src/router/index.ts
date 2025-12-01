import { createRouter, createWebHistory, type RouteRecordRaw } from "vue-router";
import HomeView from "../views/HomeView.vue";
import CheckoutView from "../views/CheckoutView.vue";

const routes: RouteRecordRaw[] = [
  { path: "/", component: HomeView },
  { path: "/checkout", component: CheckoutView }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

export default router;
