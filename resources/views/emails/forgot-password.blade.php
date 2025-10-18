<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Password Reset Request</title>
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
            background-color: #cc5121;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }
        .button {
            display: inline-block;
            background-color: #cc5121;
            color: white !important;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-size: 16px;
        }
        .button:hover {
            background-color: #b3471a;
            color: white !important;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>FurEver Care</h1>
        <p>Password Reset Request</p>
    </div>
    
    <div class="content">
        <h2>Hello!</h2>
        
        <p>You are receiving this email because we received a password reset request for your account.</p>
        
        <p>Please click the button below to reset your password:</p>
        
        <a href="{{ $resetLink }}" class="button">Reset Password</a>
        
        <p>This password reset link will expire in 60 minutes.</p>
        
        <p>If you did not request a password reset, no further action is required.</p>
        
        <p>If you're having trouble clicking the "Reset Password" button, copy and paste the URL below into your web browser:</p>
        
        <p style="word-break: break-all; color: #666;">{{ $resetLink }}</p>
    </div>
    
    <div class="footer">
        <p>This is an automated message from FurEver Care Animal Management System.</p>
        <p>If you have any questions, please contact your system administrator.</p>
    </div>
</body>
</html> 