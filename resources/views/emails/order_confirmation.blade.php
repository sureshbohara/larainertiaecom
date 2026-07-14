<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background-color: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        h3 { color: #301934; margin-top: 0; }
        .highlight { color: #F5B041; font-weight: bold; font-size: 1.1em; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background-color: #f9f9f9; width: 30%; font-weight: bold; color: #301934; }
        .items-table th { background-color: #301934; color: #fff; text-align: center; }
        .items-table td { text-align: center; }
        .items-table td:first-child { text-align: left; }
        .total-row td { font-weight: bold; font-size: 1.1em; color: #301934; }
        .footer { font-size: 12px; color: #777; margin-top: 30px; text-align: center; }
        .status-paid { color: #28a745; font-weight: bold; }
        .status-pending { color: #fd7e14; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        
  
        @if($isAdmin)
            <h3>New Order Received!</h3>
            <p>Hello Admin,</p>
            <p>A new order has been successfully placed on Caroline’s House of Fragrances. Here are the details:</p>
        @else
            <h3>Thank you for your order!</h3>
            <p>Hello {{ $order->shipping_name }},</p>
            <p>We have received your order and it is currently being processed. Here are your order details:</p>
        @endif

        <table>
            <tr>
                <th>Order Number</th>
                <td class="highlight">{{ $order->order_number }}</td>
            </tr>
            <tr>
                <th>Date</th>
                <td>{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y') }}</td>
            </tr>
            <tr>
                <th>Customer Email</th>
                <td>{{ $order->shipping_email }}</td>
            </tr>
            <tr>
                <th>Customer Phone</th>
                <td>{{ $order->shipping_phone }}</td>
            </tr>
            <tr>
                <th>Payment Method</th>
                <td>
                    {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }} 
                    @if($order->payment_status === 'paid')
                        <span class="status-paid">(Paid)</span>
                    @else
                        <span class="status-pending">({{ ucfirst($order->payment_status) }})</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Shipping Address</th>
                <td>{{ $order->shipping_address }}</td>
            </tr>
            @if($order->notes)
            <tr>
                <th>Order Notes</th>
                <td>{{ $order->notes }}</td>
            </tr>
            @endif
        </table>

        <h4 style="margin-top: 30px; color: #301934;">Order Items</h4>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderDetails as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->product_sku ?? 'N/A' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->price, 2) }}</td>
                    <td>${{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" style="text-align: right; font-weight: bold;">Subtotal:</td>
                    <td style="text-align: center;">${{ number_format($order->subtotal, 2) }}</td>
                </tr>
                @if($order->shipping_amount > 0)
                <tr>
                    <td colspan="4" style="text-align: right; font-weight: bold;">Shipping:</td>
                    <td style="text-align: center;">${{ number_format($order->shipping_amount, 2) }}</td>
                </tr>
                @endif
                @if($order->tax_amount > 0)
                <tr>
                    <td colspan="4" style="text-align: right; font-weight: bold;">Tax:</td>
                    <td style="text-align: center;">${{ number_format($order->tax_amount, 2) }}</td>
                </tr>
                @endif
                @if($order->discount_amount > 0)
                <tr>
                    <td colspan="4" style="text-align: right; font-weight: bold;">Discount:</td>
                    <td style="text-align: center;">-${{ number_format($order->discount_amount, 2) }}</td>
                </tr>
                @endif
                <tr class="total-row">
                    <td colspan="4" style="text-align: right;">Total:</td>
                    <td style="text-align: center;">${{ number_format($order->total, 2) }}</td>
                </tr>
            </tfoot>
        </table>

      
        @if($isAdmin)
            <p style="margin-top: 20px; font-weight: bold; color: #301934;">Please log in to the admin dashboard to process this order.</p>
        @else
            <p style="margin-top: 20px;">We will notify you once your order has been shipped. If you have any questions, please reply to this email.</p>
        @endif
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p class="footer">&copy; {{ date('Y') }} Caroline’s House of Fragrances. All rights reserved.</p>
    </div>
</body>
</html>