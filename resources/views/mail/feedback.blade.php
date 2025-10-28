<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Received</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }

        .email-container {
            max-width: 600px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #007bff;
            color: #fff;
            padding: 15px;
            border-radius: 8px 8px 0 0;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 1.5rem;
        }

        .content {
            padding: 20px;
            color: #333;
        }

        .footer {
            text-align: center;
            padding: 10px;
            font-size: 0.9rem;
            color: #666;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }

        .button:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="header">
            <h1>Thank You For Your Feedback!</h1>
        </div>
        <div class="content">
            <p>Dear <strong>{{ $name }}</strong>,</p>
            <p>We appreciate you taking the time to share your thoughts.</p>
            <p>Your feedback is invaluable to us as we strive to improve and deliver the best experience possible.</p>
            <p>If you have additional comments or suggestions, please don't hesitate to reach out.</p>
            <a href="mailto:{{ getConfig('email') }}" class="button">Contact Us</a>
        </div>
        <div class="footer">
            <p>Thank you once again for helping us grow!</p>
            <p>Warm regards,</p>
            <p><strong>The Feedback Team</strong></p>
        </div>
    </div>
</body>

</html>
