<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New Portfolio Inquiry</title>
</head>
<body style="margin:0; padding:24px; background-color:#FAF7F2; color:#221F1D; font-family: Arial, Helvetica, sans-serif; line-height:1.6;">
    <div style="max-width:640px; margin:0 auto; background-color:#FFFFFF; border:1px solid #E2D4C0; border-radius:12px; overflow:hidden;">
        <div style="background-color:#5C4033; color:#FFFFFF; padding:20px 28px;">
            <p style="margin:0; font-size:12px; letter-spacing:2px; text-transform:uppercase; color:#E2D4C0;">
                Salem Khmis · International Pottery Portfolio
            </p>
            <h1 style="margin:6px 0 0; font-size:22px; font-weight:600;">
                New Contact Inquiry
            </h1>
        </div>

        <div style="padding:28px;">
            <table style="width:100%; border-collapse:collapse; margin-bottom:20px; font-size:14px;">
                <tr>
                    <td style="padding:8px 0; font-weight:bold; width:140px; color:#5C4033;">Name:</td>
                    <td style="padding:8px 0;">{{ $inquiry['name'] }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0; font-weight:bold; color:#5C4033;">Email:</td>
                    <td style="padding:8px 0;">{{ $inquiry['email'] }}</td>
                </tr>
                @if (!empty($inquiry['company']))
                <tr>
                    <td style="padding:8px 0; font-weight:bold; color:#5C4033;">Organization:</td>
                    <td style="padding:8px 0;">{{ $inquiry['company'] }}</td>
                </tr>
                @endif
                <tr>
                    <td style="padding:8px 0; font-weight:bold; color:#5C4033;">Country:</td>
                    <td style="padding:8px 0;">{{ $inquiry['country'] }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0; font-weight:bold; color:#5C4033;">Subject:</td>
                    <td style="padding:8px 0;">{{ $inquiry['subject'] }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0; font-weight:bold; color:#5C4033;">Site Language:</td>
                    <td style="padding:8px 0; text-transform:uppercase;">{{ $localeCode }}</td>
                </tr>
            </table>

            <div style="background-color:#FAF7F2; border:1px solid #E2D4C0; border-radius:8px; padding:16px;">
                <p style="margin:0 0 8px; font-size:12px; font-weight:bold; text-transform:uppercase; color:#B35434;">
                    Message
                </p>
                <p style="margin:0; white-space:pre-line; font-size:14px;">{{ $inquiry['message'] }}</p>
            </div>
        </div>
    </div>
</body>
</html>
