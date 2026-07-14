<!DOCTYPE html>
<html>
<head>
    <title>{{ $subjectText }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
</head>
<body style="margin:0; padding:0; font-family:'Helvetica Neue','Arial',sans-serif; background:#f4f4f4; line-height:1.6; color:#333;">
    <table align="center" cellpadding="0" cellspacing="0" width="100%" style="padding:20px 0;">
        <tr>
            <td align="center">
                <table cellpadding="0" cellspacing="0" width="600" style="max-width:600px; background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                    
        
                    <tr>
                        <td style="padding:20px; text-align:center; background:#ffffff;">
                            <a href="https://your-ngrok-url.ngrok.io" style="text-decoration:none;">
                                <img src="https://ezonlinestorenepal.com/storage/images/1736526004_newlogo12-removebg-preview.png" alt="EZ Online Pvt" width="160" style="display:block; margin:0 auto; border:0;">
                            </a>
                        </td>
                    </tr>
                    
                
                    <tr>
                        <td style="padding:30px 20px; text-align:center; background:#77ac1a; color:#ffffff;">
                            <h1 style="margin:0; font-size:26px; font-weight:700;">Exclusive Flash Sale 🚀</h1>
                            <p style="margin:8px 0 0; font-size:15px;">Grab your favorites before the deal ends!</p>
                        </td>
                    </tr>
                    
              
                    <tr>
                        <td style="padding:25px 20px; color:#333333; font-size:15px;">
                            <p style="margin:0 0 15px;">Hello <strong>{{ $customerName }}</strong>,</p>
                            <p style="margin:0 0 15px;">{!! $bodyText !!}</p>
                            <p style="margin:20px 0; font-size:16px; font-weight:bold; color:#e74c3c;">
                                ⏰ Hurry! Offer ends on <span style="text-decoration:underline;">{{ \Carbon\Carbon::parse($flashSaleEndDate)->format('d M Y') }}</span>
                            </p>
                            
                
                            @foreach($productList as $product)
                            <table cellpadding="0" cellspacing="0" width="100%" style="border:1px solid #eeeeee; margin-bottom:15px; border-radius:8px;">
                                <tr>
                                    <td width="120" style="padding:10px;">
                                        <img src="{{ url('storage/images/' . $product['image']) }}" alt="{{ $product['name'] }}" width="100" style="border-radius:6px; display:block; max-width:100px;">
                                    </td>
                                    <td style="padding:10px; vertical-align:top;">
                                        <div style="font-size:16px; font-weight:600; margin-bottom:5px;">{{ $product['name'] }}</div>
                                        <div style="color:#e74c3c; font-weight:bold; font-size:15px; margin-bottom:10px;">{{ $product['price'] }} Rs.</div>
                                        <a href="{{ $product['url'] ?? '#' }}" style="background:#e74c3c; color:#ffffff; padding:10px 18px; text-decoration:none; border-radius:5px; font-size:14px; display:inline-block; font-weight:500;">View Product →</a>
                                    </td>
                                </tr>
                            </table>
                            @endforeach
                            
                            <p style="margin-top:25px; font-size:14px; color:#555;">⚡ Limited stock available — don’t miss out!</p>
                        </td>
                    </tr>
                    
        
                    <tr>
                        <td style="text-align:center; padding:25px; background:#fafafa;">
                            <a href="https://your-ngrok-url.ngrok.io/flash-sale" style="background:#27ae60; color:#ffffff; padding:12px 28px; border-radius:6px; font-size:16px; font-weight:600; text-decoration:none; display:inline-block; box-shadow:0 2px 6px rgba(0,0,0,0.1);">Shop All Deals</a>
                        </td>
                    </tr>
                    
        
                    <tr>
                        <td style="padding:20px; text-align:center; background:#f9f9f9; font-size:12px; color:#777;">
                            <p style="margin:0 0 12px;">Stay connected with us:</p>
                            <a href="https://facebook.com/company" style="margin:0 6px;">
                                <img src="https://your-ngrok-url.ngrok.io/images/facebook.png" alt="Facebook" width="24" style="display:inline-block; border:0;">
                            </a>
                            <a href="https://youtube.com/company" style="margin:0 6px;">
                                <img src="https://your-ngrok-url.ngrok.io/images/youtube.png" alt="YouTube" width="24" style="display:inline-block; border:0;">
                            </a>
                            <a href="https://tiktok.com/@company" style="margin:0 6px;">
                                <img src="https://your-ngrok-url.ngrok.io/images/tiktok.png" alt="TikTok" width="24" style="display:inline-block; border:0;">
                            </a>
                            <p style="margin-top:15px; color:#999;">&copy; {{ date('Y') }} Carolines House of Fragrances. All rights reserved.</p>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
