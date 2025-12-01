<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmationMail;

class EmailController extends Controller
{
    //
    public function sendOrderConfirmation(Request $request)
    {
        try {
            $data = $request->validate([
                'user_email' => 'required|email',
                'user_name'  => 'required|string',
                'order'      => 'required|array',
                'order.id'   => 'required|integer',
                'order.items' => 'required|array',
                'order.total_amount' => 'required',
            ]);
            Mail::to($data['user_email'])
                ->send(new OrderConfirmationMail($data['order'], $data['user_name']));
        
            return response()->json([
                'message' => 'Order confirmation email sent successfully',
                'order_id' => $data['order']['id']
            ], 200);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Failed to send order confirmation email', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'message' => 'Error sending email',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
