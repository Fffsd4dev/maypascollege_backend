<!DOCTYPE html>
<html>
<head>
    <title>Payment Confirmation</title>
    <style>
        .container { max-width: 600px; margin: 0 auto; font-family: Arial, sans-serif; }
        .header { background-color: #f8f9fa; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .footer { background-color: #f8f9fa; padding: 10px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Payment Confirmation</h2>
        </div>
        
        <div class="content">
            <p>Dear {{ $payment['student_name'] }},</p>
            
            <p>We have successfully processed your payment for <strong>{{ $payment['course_name'] }}</strong>.</p>
            
            <div style="background: #f8f9fa; padding: 15px; margin: 20px 0; border-radius: 5px;">
                <p><strong>Transaction Details:</strong></p>
                <p>Amount: {{ $payment['amount'] }} {{ $payment['currency'] }}</p>
                <p>Date: {{ now()->format('F j, Y') }}</p>
                <p>Transaction ID: {{ $payment['transaction_id'] }}</p>
            </div>
            
            <p>Thank you for your payment!</p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>