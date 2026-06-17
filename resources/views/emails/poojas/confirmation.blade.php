<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pooja Booking Confirmation — Anandas Goushala</title>
</head>
<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f7f6f2; margin: 0; padding: 20px; -webkit-font-smoothing: antialiased;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-top: none;">
        <!-- Header -->
        <tr>
            <td style="padding: 30px 40px; text-align: center; background-color: #ffffff;">
                <img src="{{ $message->embed(public_path('assets/images/logo.png')) }}" alt="Ananda’s Seva Sadana Trust Goushala" style="max-height: 80px; width: auto; display: block; margin: 0 auto;">
            </td>
        </tr>

        <!-- Main Body -->
        <tr>
            <td style="padding: 0 40px 30px 40px;">
                <p style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0 0 20px 0;">Dear <strong>{{ $registration->participant_name }}</strong>,</p>
                <p style="font-size: 15px; color: #4b5563; line-height: 1.6; margin: 0 0 24px 0;">Pranam. We are pleased to confirm that your registration for <strong>{{ $registration->pooja->name }}</strong> has been verified successfully. We have received your seva offering of <strong>₹{{ number_format($registration->amount) }}</strong>.</p>
                
                <!-- Registration Info Card -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #fffbeb; border: 1px solid #fef3c7; border-radius: 12px; margin-bottom: 24px;">
                    <tr>
                        <td style="padding: 20px;">
                            <h3 style="margin: 0 0 12px 0; font-size: 14px; color: #d97706; text-transform: uppercase; letter-spacing: 0.5px;">Seva Details</h3>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 14px; color: #4b5563;">
                                <tr>
                                    <td style="padding: 6px 0; font-weight: 500;">Pooja/Seva Name:</td>
                                    <td style="padding: 6px 0; text-align: right; font-weight: 700; color: #1f2937;">{{ $registration->pooja->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; font-weight: 500;">Devotee Name:</td>
                                    <td style="padding: 6px 0; text-align: right; font-weight: 600; color: #1f2937;">{{ $registration->participant_name }}</td>
                                </tr>
                                @if($registration->pooja_date)
                                <tr>
                                    <td style="padding: 6px 0; font-weight: 500;">Preferred Date:</td>
                                    <td style="padding: 6px 0; text-align: right; font-weight: 600; color: #1f2937;">{{ $registration->pooja_date->format('d M Y') }}</td>
                                </tr>
                                @endif
                                @if($registration->gotra)
                                <tr>
                                    <td style="padding: 6px 0; font-weight: 500;">Gotra:</td>
                                    <td style="padding: 6px 0; text-align: right;">{{ $registration->gotra }}</td>
                                </tr>
                                @endif
                                @if($registration->nakshatra)
                                <tr>
                                    <td style="padding: 6px 0; font-weight: 500;">Star (Nakshatra):</td>
                                    <td style="padding: 6px 0; text-align: right;">{{ $registration->nakshatra }}</td>
                                </tr>
                                @endif
                                @if($registration->rashi)
                                <tr>
                                    <td style="padding: 6px 0; font-weight: 500;">Rashi (Moon Sign):</td>
                                    <td style="padding: 6px 0; text-align: right;">{{ $registration->rashi }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="padding: 6px 0; font-weight: 500;">Seva Amount:</td>
                                    <td style="padding: 6px 0; text-align: right; font-weight: 700; color: #d97706; font-size: 16px;">₹{{ number_format($registration->amount) }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <p style="font-size: 14px; color: #4b5563; line-height: 1.6; margin: 0 0 24px 0;">The sankalpam for this pooja will be performed in your name on the scheduled date as selected. We pray to Gomatha for the health, prosperity, and spiritual well-being of your family.</p>
                
                <hr style="border: 0; border-top: 1px solid #f3f4f6; margin: 30px 0;">

                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td style="font-size: 14px; color: #4b5563; line-height: 1.6;">
                            With blessings and gratitude,<br>
                            <strong>Ananda’s Seva Sadana Trust Goushala</strong><br>
                            <span style="font-size: 12px; color: #9ca3af;">Nanjapura Post - Halagur, Gram Panchayat - Byadarahalli, Malavalli Taluk, Mandya Dist - 571421</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="padding: 20px 40px; background-color: #f9fafb; text-align: center; border-bottom-left-radius: 16px; border-bottom-right-radius: 16px; border-top: 1px solid #f3f4f6;">
                <p style="margin: 0; font-size: 12px; color: #9ca3af;">This is an automated booking confirmation from Ananda’s Seva Sadana Trust Goushala.</p>
                <p style="margin: 4px 0 0 0; font-size: 12px; color: #9ca3af;">For support, please reply to this email or visit <a href="{{ url('/') }}" style="color: #d97706; text-decoration: none; font-weight: 600;">anandasgoushala.org</a></p>
            </td>
        </tr>
    </table>
</body>
</html>
