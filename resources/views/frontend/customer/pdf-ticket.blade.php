<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ziyara Ticket #{{ $booking->id }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; margin: 0; padding: 20px; }
        .ticket-wrapper { border: 2px dashed #0f172a; border-radius: 10px; padding: 30px; }
        .header { background-color: #0f172a; color: #fff; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .header h1 { margin: 0; font-size: 24px; letter-spacing: 2px; color: #ffc107; }
        .status { background-color: #198754; color: white; padding: 5px 15px; border-radius: 20px; font-weight: bold; font-size: 14px; }
        
        .content { margin-top: 30px; }
        .content table { width: 100%; border-collapse: collapse; }
        .content th { text-align: left; padding: 10px; color: #64748b; font-size: 14px; border-bottom: 1px solid #e2e8f0; }
        .content td { padding: 10px; font-weight: bold; font-size: 16px; border-bottom: 1px solid #e2e8f0; }
        
        .notes-box { background-color: #f8fafc; padding: 15px; margin-top: 20px; border-left: 4px solid #ffc107; }
        
        .footer { text-align: center; margin-top: 40px; color: #94a3b8; font-size: 12px; border-top: 1px solid #e2e8f0; padding-top: 20px; }
    </style>
</head>
<body>

    <div class="ticket-wrapper">
        <div class="header">
            <h1>ZIYARA E-TICKET</h1>
            <p style="margin: 5px 0 0 0;">Official Booking Confirmation</p>
        </div>

        <div class="content">
            <div style="text-align: right; margin-bottom: 20px;">
                <span class="status">✔ CONFIRMED</span>
            </div>

            <table>
                <tr>
                    <th>Booking ID</th>
                    <td>#{{ $booking->id }}</td>
                    <th>Date</th>
                    <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M, Y') }}</td>
                </tr>
                <tr>
                    <th>Guests</th>
                    <td>{{ $booking->guests_count }} Travelers</td>
                    <th>Payment</th>
                    <td style="color: #198754;">Paid via Stripe</td>
                </tr>
            </table>

            <div class="notes-box">
                <strong style="color: #0f172a; display: block; margin-bottom: 5px;">Trip Details:</strong>
                <p style="margin: 0; font-size: 14px; line-height: 1.5; font-weight: normal;">
                    {{ trim($tripTitle) }}
                </p>
            </div>
        </div>

        <div class="footer">
            <p>Thank you for traveling with Ziyara. Please present this E-Ticket to your guide upon arrival in Egypt.</p>
            <p><strong>Support:</strong> hello@ziyara.eg | <strong>Phone:</strong> +20 100 000 0000</p>
        </div>
    </div>

</body>
</html>