<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Donation Receipt</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>Dear {{ $donation->donor_name }},</h2>
    <p>Thank you for your generous donation of <strong>₹{{ number_format($donation->amount) }}</strong> to Anandas Goushala.</p>
    <p>Your contribution directly supports our mission of Gau Seva and providing a safe sanctuary for cows.</p>
    <p>Please find attached your official 80G tax-exempt receipt (Receipt #: {{ $donation->receipt_number }}).</p>
    <br>
    <p>With gratitude,</p>
    <p><strong>Anandas Goushala Team</strong></p>
    <p><a href="{{ url('/') }}">{{ url('/') }}</a></p>
</body>
</html>
