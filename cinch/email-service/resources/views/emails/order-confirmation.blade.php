<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #e0e0e0;
        }
        .order-details {
            margin: 20px 0;
        }
        .order-item {
            padding: 10px;
            border-bottom: 1px solid #e0e0e0;
        }
        .order-item:last-child {
            border-bottom: none;
        }
        .total {
            font-size: 18px;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #333;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-radius: 0 0 5px 5px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Order Confirmation</h1>
    </div>
    
    <div class="content">
        <p>Dear {{ $userName }},</p>
        
        <p>Thank you for your order! We've received your order and it's being processed.</p>
        
        <div class="order-details">
            <h2>Order Details</h2>
            <p><strong>Order ID:</strong> #{{ $order['id'] ?? 'N/A' }}</p>
            @if(isset($order['status']))
                <p><strong>Status:</strong> <span style="text-transform: capitalize;">{{ $order['status'] }}</span></p>
            @endif
            <p><strong>Order Date:</strong> {{ isset($order['created_at']) ? date('F j, Y, g:i a', strtotime($order['created_at'])) : 'N/A' }}</p>
            
            <h3>Items:</h3>
            @if(isset($order['items']) && is_array($order['items']))
                @foreach($order['items'] as $item)
                    <div class="order-item">
                        <p><strong>Product:</strong> {{ $item['product_name'] ?? 'Product #' . $item['product_id'] }}</p>
                        @if(isset($item['product_description']) && $item['product_description'])
                            <p style="color: #666; font-size: 14px; margin-top: 5px;">{{ $item['product_description'] }}</p>
                        @endif
                        <p><strong>Quantity:</strong> {{ $item['quantity'] }}</p>
                        <p><strong>Unit Price:</strong> ${{ number_format($item['unit_price'], 2) }}</p>
                        <p><strong>Subtotal:</strong> ${{ number_format($item['quantity'] * $item['unit_price'], 2) }}</p>
                    </div>
                @endforeach
            @endif
            
            <div class="total">
                <p>Total Amount: ${{ number_format($order['total_amount'] ?? 0, 2) }}</p>
            </div>
        </div>
        
        <p>We'll send you another email once your order has been shipped.</p>
        
        <p>If you have any questions, please don't hesitate to contact us.</p>
        
        <p>Best regards,<br>The Team</p>
    </div>
    
    <div class="footer">
        <p>This is an automated email. Please do not reply to this message.</p>
    </div>
</body>
</html>

