<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Contact Message</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background-color: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        h3 { color: #333; margin-top: 0; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f9f9f9; width: 30%; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h3>New Contact Form Submission</h3>
        <p>Hello Caroline’s House of Fragrances Team,</p>
        <p>You have received a new message from your website contact form:</p>

        <table>
            <tr>
                <th>Name</th>
                <td>{{ $contactData['name'] }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $contactData['email'] }}</td>
            </tr>
            <tr>
                <th>Phone</th>
                <td>{{ $contactData['phone'] }}</td>
            </tr>
            <tr>
                <th>Message</th>
                <td>{{ $contactData['message'] }}</td>
            </tr>
        </table>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="font-size: 12px; color: #777;">&copy; {{ date('Y') }} Caroline’s House of Fragrances. All rights reserved.</p>
    </div>
</body>
</html>