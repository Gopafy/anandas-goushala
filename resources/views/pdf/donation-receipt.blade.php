<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donation Receipt — {{ $donation->receipt_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; color: #2d2d2d; font-size: 12px; line-height: 1.5; }
        .container { max-width: 700px; margin: 0 auto; padding: 40px; }

        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #FF8F00; }
        .org-name { font-size: 22px; font-weight: bold; color: #1a1a1a; }
        .org-sub { font-size: 11px; color: #777; margin-top: 3px; }
        .badge { background: #FF8F00; color: white; padding: 6px 16px; border-radius: 20px; font-weight: bold; font-size: 13px; text-align: center; }
        .badge-sub { font-size: 10px; color: #fff9; display: block; margin-top: 2px; }

        .receipt-meta { display: flex; justify-content: space-between; margin-bottom: 28px; }
        .meta-item label { font-size: 10px; color: #888; text-transform: uppercase; letter-spacing: 1px; display: block; }
        .meta-item span { font-size: 13px; font-weight: 600; color: #1a1a1a; }

        .section-title { font-size: 11px; font-weight: bold; color: #FF8F00; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 10px; }
        .info-box { background: #fafafa; border: 1px solid #eee; border-radius: 8px; padding: 16px; margin-bottom: 20px; }
        .info-row { display: flex; margin-bottom: 8px; }
        .info-label { width: 140px; color: #777; font-size: 11px; }
        .info-value { flex: 1; font-weight: 500; color: #1a1a1a; }

        .amount-box { background: #FF8F00; color: white; border-radius: 10px; padding: 20px 24px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; }
        .amount-label { font-size: 12px; opacity: 0.85; }
        .amount-value { font-size: 28px; font-weight: bold; }

        .note { background: #fff8ee; border-left: 3px solid #FF8F00; padding: 12px 16px; border-radius: 0 6px 6px 0; font-size: 11px; color: #555; margin-bottom: 20px; }
        .footer { text-align: center; padding-top: 20px; border-top: 1px solid #eee; font-size: 10px; color: #aaa; }
        .thank-you { text-align: center; font-size: 18px; font-weight: bold; color: #FF8F00; margin-bottom: 4px; }
        .sloka { text-align: center; font-size: 10px; color: #888; font-style: italic; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="header">
        <div>
            <div class="org-name">🐄 Anandas Goushala</div>
            <div class="org-sub">Sacred Sanctuary for Gau Seva<br>123 Gau Seva Marg, Bangalore 560001<br>info@anandasgoushala.org</div>
        </div>
        <div>
            <div class="badge">
                DONATION RECEIPT
                <span class="badge-sub">80G Tax Exempt</span>
            </div>
        </div>
    </div>

    <!-- Receipt Meta -->
    <div class="receipt-meta">
        <div class="meta-item">
            <label>Receipt No.</label>
            <span>{{ $donation->receipt_number }}</span>
        </div>
        <div class="meta-item">
            <label>Date Issued</label>
            <span>{{ $donation->approved_at?->format('d F Y') ?? now()->format('d F Y') }}</span>
        </div>
        <div class="meta-item">
            <label>Financial Year</label>
            <span>{{ now()->month >= 4 ? now()->year : now()->year - 1 }}-{{ now()->month >= 4 ? now()->year + 1 : now()->year }}</span>
        </div>
    </div>

    <!-- Amount -->
    <div class="amount-box">
        <div>
            <div class="amount-label">Donation Amount Received</div>
        </div>
        <div class="amount-value">₹{{ number_format($donation->amount, 2) }}</div>
    </div>

    <!-- Donor Info -->
    <div class="section-title">Donor Details</div>
    <div class="info-box">
        <div class="info-row"><span class="info-label">Full Name</span><span class="info-value">{{ $donation->donor_name }}</span></div>
        <div class="info-row"><span class="info-label">Email Address</span><span class="info-value">{{ $donation->donor_email }}</span></div>
        <div class="info-row"><span class="info-label">Phone</span><span class="info-value">{{ $donation->donor_phone }}</span></div>
        @if($donation->donor_pan)
        <div class="info-row"><span class="info-label">PAN Number</span><span class="info-value">{{ $donation->donor_pan }}</span></div>
        @endif
    </div>

    <!-- Payment Info -->
    <div class="section-title">Payment Details</div>
    <div class="info-box">
        <div class="info-row"><span class="info-label">Payment Mode</span><span class="info-value">{{ ucfirst($donation->gateway ?? 'Online') }}</span></div>
        @if($donation->gateway_payment_id)
        <div class="info-row"><span class="info-label">Transaction ID</span><span class="info-value">{{ $donation->gateway_payment_id }}</span></div>
        @endif
        <div class="info-row"><span class="info-label">Payment Status</span><span class="info-value" style="color:#16a34a;font-weight:bold;">✓ Paid</span></div>
    </div>

    <!-- Tax Note -->
    <div class="note">
        <strong>80G Exemption:</strong> This donation qualifies for deduction under Section 80G of the Income Tax Act, 1961. Please retain this receipt for your tax filings. Reg. No: AG/80G/2024-25.
    </div>

    <!-- Thank You -->
    <div class="thank-you">🙏 Thank You for Your Generous Seva</div>
    <div class="sloka">"Gaunam mata sarva bhutanam" — The cow is the mother of all beings.<br>Your contribution helps us serve and protect Gau Mata.</div>

    <!-- Footer -->
    <div class="footer">
        Anandas Goushala Trust | GSTIN: XX-XXXXXXXXXXXX | PAN: XXXXXXXX<br>
        This is a computer-generated receipt and is valid without signature.<br>
        For queries: info@anandasgoushala.org | +91 98765 43210
    </div>
</div>
</body>
</html>
