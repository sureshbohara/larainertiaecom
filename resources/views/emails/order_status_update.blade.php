<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Status Update</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background-color: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        h3 { color: #301934; margin-top: 0; }
        .status-badge { display: inline-block; padding: 5px 10px; border-radius: 4px; color: #fff; font-weight: bold; text-transform: uppercase; font-size: 12px; }
        .status-delivered { background-color: #28a745; }
        .status-shipped { background-color: #007bff; }
        .status-processing { background-color: #17a2b8; }
        .status-pending { background-color: #ffc107; color: #333; }
        .status-cancelled { background-color: #dc3545; }
        .footer { font-size: 12px; color: #777; margin-top: 30px; text-align: center; }
        .alert { padding: 15px; border-radius: 4px; margin: 20px 0; border-left: 4px solid; }
        .alert-success { background-color: #e9f7ef; border-color: #28a745; color: #155724; }
        .alert-info { background-color: #e7f3ff; border-color: #007bff; color: #004085; }
        .alert-warning { background-color: #fff3cd; border-color: #ffc107; color: #856404; }
        .alert-danger { background-color: #f8d7da; border-color: #dc3545; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <h3>Order Status Update</h3>
        <p>Hello {{ $order->shipping_name }},</p>
        <p>We are writing to inform you that the status of your order <strong>#{{ $order->order_number }}</strong> has been updated.</p>
        
        <p>
            Previous Status: <span class="status-badge status-{{ $oldStatus }}">{{ ucfirst($oldStatus) }}</span><br>
            <strong>New Status:</strong> <span class="status-badge status-{{ $newStatus }}">{{ ucfirst($newStatus) }}</span>
        </p>

      
        @if($newStatus === 'delivered')
            <div class="alert alert-success">
                <strong>Great news!</strong> Your order has been successfully delivered. We hope you enjoy your purchase from Caroline’s House of Fragrances!
            </div>
        @elseif($newStatus === 'shipped')
            <div class="alert alert-info">
                <strong>On the way!</strong> Your order has been shipped and should reach you very soon.
            </div>
        @elseif($newStatus === 'cancelled')
            <div class="alert alert-danger">
                <strong>Order Cancelled.</strong> We regret to inform you that your order has been cancelled. If you have any questions, please contact our support team.
            </div>
        @else
            <div class="alert alert-warning">
                <strong>Processing.</strong> Your order is currently being prepared. We will notify you once it ships.
            </div>
        @endif

        <p>If you have any questions, please reply to this email.</p>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p class="footer">&copy; {{ date('Y') }} Caroline’s House of Fragrances. All rights reserved.</p>
    </div>
</body>
</html>