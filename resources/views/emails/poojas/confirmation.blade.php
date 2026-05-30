<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pooja Booking Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>Dear {{ $registration->participant_name }},</h2>
    <p>Thank you for registering for the <strong>{{ $registration->pooja->name }}</strong> at Anandas Goushala.</p>
    <p>We have successfully received your payment of <strong>₹{{ number_format($registration->amount) }}</strong>.</p>
    
    <h3>Registration Details:</h3>
    <ul>
        <li><strong>Pooja:</strong> {{ $registration->pooja->name }}</li>
        @if($registration->pooja_date)
            <li><strong>Preferred Date:</strong> {{ $registration->pooja_date->format('d M Y') }}</li>
        @endif
        @if($registration->gotra)
            <li><strong>Gotra:</strong> {{ $registration->gotra }}</li>
        @endif
        @if($registration->nakshatra)
            <li><strong>Nakshatra:</strong> {{ $registration->nakshatra }}</li>
        @endif
        @if($registration->rashi)
            <li><strong>Rashi:</strong> {{ $registration->rashi }}</li>
        @endif
        <li><strong>Status:</strong> Paid / Registered</li>
    </ul>

    <p>We will perform the sankalpam in your name on the scheduled date. If you have any questions, feel free to reply to this email or contact us.</p>
    <br>
    <p>With blessings,</p>
    <p><strong>Anandas Goushala Team</strong></p>
    <p><a href="{{ url('/') }}">{{ url('/') }}</a></p>
</body>
</html>
