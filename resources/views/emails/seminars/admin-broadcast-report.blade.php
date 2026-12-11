<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Meeting Link Broadcast Report</title>
</head>
<body style="margin: 0; padding: 24px 12px; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 620px; margin: 0 auto; background-color: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; overflow: hidden;">
        <tr>
            <td style="background: linear-gradient(135deg, #00245A 0%, #0085FF 100%); padding: 24px 28px; color: #ffffff;">
                <div style="display: inline-block; background-color: #FFCD00; color: #00245A; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 9999px; margin-bottom: 10px;">
                    Admin Dispatch Report
                </div>
                <h1 style="margin: 0; font-size: 20px; font-weight: 900; color: #ffffff;">
                    Live Meeting Link Broadcast Complete
                </h1>
                <p style="margin: 6px 0 0; font-size: 13px; color: #dbeafe;">
                    {{ $targetTitle }}
                </p>
            </td>
        </tr>

        <tr>
            <td style="padding: 24px 28px;">
                {{-- Delivery Summary Cards --}}
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 20px; border-collapse: separate; border-spacing: 8px 0;">
                    <tr>
                        <td style="background-color: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 10px; padding: 14px; text-align: center; width: 33%;">
                            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #047857;">Sent Successfully</div>
                            <div style="font-size: 26px; font-weight: 900; color: #065f46; margin-top: 4px;">{{ $sentCount }}</div>
                        </td>
                        <td style="background-color: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 14px; text-align: center; width: 33%;">
                            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #b91c1c;">Failed</div>
                            <div style="font-size: 26px; font-weight: 900; color: #991b1b; margin-top: 4px;">{{ $failedCount }}</div>
                        </td>
                        <td style="background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 14px; text-align: center; width: 33%;">
                            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #1d4ed8;">Total Targeted</div>
                            <div style="font-size: 26px; font-weight: 900; color: #1e3a8a; margin-top: 4px;">{{ $totalTargeted }}</div>
                        </td>
                    </tr>
                </table>

                {{-- Broadcast Coordinates --}}
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="width: 100%; font-size: 13px; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; margin-bottom: 20px;">
                    <tr>
                        <td colspan="2" style="background-color: #00245A; color: #ffffff; padding: 10px 14px; font-weight: 800; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                            Broadcast Details Sent to Members
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 14px; color: #64748b; font-weight: 600; width: 36%; border-bottom: 1px solid #f1f5f9;">Dispatched At:</td>
                        <td style="padding: 10px 14px; color: #0f172a; font-weight: 700; border-bottom: 1px solid #f1f5f9;">{{ $sentAt }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 14px; color: #64748b; font-weight: 600; border-bottom: 1px solid #f1f5f9;">Session Time:</td>
                        <td style="padding: 10px 14px; color: #0f172a; font-weight: 700; border-bottom: 1px solid #f1f5f9;">{{ $sessionTime }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 14px; color: #64748b; font-weight: 600; border-bottom: 1px solid #f1f5f9;">Meeting Link:</td>
                        <td style="padding: 10px 14px; word-break: break-all; border-bottom: 1px solid #f1f5f9;">
                            <a href="{{ $meetingLink }}" style="color: #0085FF; font-weight: 700; text-decoration: none;">{{ $meetingLink }}</a>
                        </td>
                    </tr>
                    @if(!empty($meetingId))
                        <tr>
                            <td style="padding: 10px 14px; color: #64748b; font-weight: 600; border-bottom: 1px solid #f1f5f9;">Meeting ID:</td>
                            <td style="padding: 10px 14px; color: #00245A; font-family: monospace; font-weight: 800; border-bottom: 1px solid #f1f5f9;">{{ $meetingId }}</td>
                        </tr>
                    @endif
                    @if(!empty($meetingPasscode))
                        <tr>
                            <td style="padding: 10px 14px; color: #64748b; font-weight: 600; border-bottom: 1px solid #f1f5f9;">Passcode:</td>
                            <td style="padding: 10px 14px; color: #00245A; font-family: monospace; font-weight: 800; border-bottom: 1px solid #f1f5f9;">{{ $meetingPasscode }}</td>
                        </tr>
                    @endif
                    @if(!empty($customNote))
                        <tr>
                            <td style="padding: 10px 14px; color: #64748b; font-weight: 600;">Custom Note:</td>
                            <td style="padding: 10px 14px; color: #334155;">{{ $customNote }}</td>
                        </tr>
                    @endif
                </table>

                @if(!empty($failedEmails))
                    <div style="background-color: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 14px; margin-bottom: 18px;">
                        <div style="font-size: 12px; font-weight: 800; color: #991b1b; margin-bottom: 6px;">Failed Recipient Emails:</div>
                        <ul style="margin: 0; padding-left: 18px; font-size: 12px; color: #7f1d1d;">
                            @foreach($failedEmails as $fail)
                                <li>{{ $fail }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <p style="margin: 0; font-size: 12px; color: #64748b; line-height: 1.5;">
                    You can update or resend these meeting details anytime from the <a href="{{ url('/admin') }}" style="color: #0085FF; font-weight: 700; text-decoration: none;">Admin Dashboard</a>.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
