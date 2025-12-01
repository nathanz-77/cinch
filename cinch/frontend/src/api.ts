import axios from "axios";

// Use environment variables with localhost defaults for local development
const CATALOG_API = import.meta.env.VITE_CATALOG_API || "http://localhost:8001/api";
const CHECKOUT_API = import.meta.env.VITE_CHECKOUT_API || "http://localhost:8002/api";
const EMAIL_API = import.meta.env.VITE_EMAIL_API || "http://localhost:8003/api";

export interface Product {
  id: number;
  name: string;
  description: string;
  price: number;
  stock: number;
}

export interface OrderItemPayload {
  product_id: number;
  quantity: number;
}

export interface OrderPayload {
  user_name: string;
  user_email: string;
  items: OrderItemPayload[];
}

export function getProducts() {
  return axios.get<Product[]>(`${CATALOG_API}/products`);
}

export function placeOrder(order: OrderPayload) {
  return axios.post(`${CHECKOUT_API}/orders`, order);
}
