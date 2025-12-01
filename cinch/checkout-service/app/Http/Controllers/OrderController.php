<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    //
    public function store(Request $request)
{
    $data = $request->validate([
        'user_name' => 'required|string',
        'user_email' => 'required|email',
        'items' => 'required|array',
        'items.*.product_id' => 'required|integer',
        'items.*.quantity' => 'required|integer|min:1',
    ]);

    DB::beginTransaction();

    try {
        $total = 0;
        $orderItems = [];

        foreach ($data['items'] as $item) {

            $response = Http::get(
                env('CATALOG_SERVICE_URL') . '/api/products/' . $item['product_id']
            );

            if ($response->failed()) {
                throw new \Exception("Product not found.");
            }

            $product = $response->json();

            $total += $product['price'] * $item['quantity'];

            $orderItems[] = [
                'product_id' => $product['id'],
                'quantity'   => $item['quantity'],
                'unit_price'=> $product['price'],
            ];
        }

        $order = Order::create([
            'user_name'   => $data['user_name'],
            'user_email'  => $data['user_email'],
            'total_amount'=> $total,
        ]);

        foreach ($orderItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'unit_price'=> $item['unit_price'],
            ]);
        }

        DB::commit();

        // Send email confirmation
        try {
            // Reload order with items relationship to ensure fresh data
            $order->refresh();
            $orderWithItems = $order->load('items');
            
            // Convert the model to array to match the exact structure returned to the client
            $orderData = $orderWithItems->toArray();
            
            // Fetch product details for each item to include in the email
            $itemsWithProductDetails = [];
            if (isset($orderData['items']) && is_array($orderData['items'])) {
                foreach ($orderData['items'] as $item) {
                    $productResponse = Http::get(
                        env('CATALOG_SERVICE_URL') . '/api/products/' . $item['product_id']
                    );
                    
                    $itemData = $item; // Copy the item data
                    
                    if ($productResponse->successful()) {
                        $product = $productResponse->json();
                        $itemData['product_name'] = $product['name'] ?? 'Unknown Product';
                        $itemData['product_description'] = $product['description'] ?? null;
                    } else {
                        $itemData['product_name'] = 'Unknown Product';
                        $itemData['product_description'] = null;
                        Log::warning('Failed to fetch product details for email', [
                            'product_id' => $item['product_id'],
                            'status' => $productResponse->status(),
                        ]);
                    }
                    
                    $itemsWithProductDetails[] = $itemData;
                }
            }
            
            // Replace items with enriched data
            $orderData['items'] = $itemsWithProductDetails;
            
            // Log the data being sent for debugging
            Log::info('Sending order confirmation email with product details', [
                'order_id' => $order->id,
                'items_count' => count($orderData['items']),
                'first_item' => $orderData['items'][0] ?? null,
            ]);
            
            $response = Http::timeout(10)
                ->acceptJson()
                ->asJson()
                ->post(
                    env('EMAIL_SERVICE_URL', 'http://localhost:8003') . '/api/email/order-confirmation',
                    [
                        'user_email' => $order->user_email,
                        'user_name'  => $order->user_name,
                        'order'      => $orderData,
                    ]
                );
            
            if ($response->failed()) {
                Log::warning('Email service returned error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            } else {
                Log::info('Order confirmation email sent successfully', [
                    'order_id' => $order->id,
                    'email' => $order->user_email,
                ]);
            }
        } catch (\Exception $e) {
            // Log error but don't fail the order creation
            Log::error('Failed to send order confirmation email', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }

        return response()->json($order->load('items'), 201);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'error' => 'Could not create order',
            'message' => $e->getMessage()
        ], 500);
    }
}

    

    public function show($id)
    {
        $order = Order::findOrFail($id);
        return response()->json($order);
    }
}
