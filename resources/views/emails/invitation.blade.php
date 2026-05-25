<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="font-family: figtree, -apple-system, sans-serif; background: #f9fafb; margin: 0; padding: 24px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 480px; margin: 0 auto;">
        <tr>
            <td style="background: #fff; border-radius: 16px; padding: 32px; text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <h1 style="font-size: 20px; font-weight: 700; color: #111827; margin: 0 0 4px;">
                    {{ $invitation->groom_name }} & {{ $invitation->bride_name }}
                </h1>
                <p style="font-size: 14px; color: #6b7280; margin: 0 0 8px;">Wedding Invitation</p>

                @if($invitation->wedding_date)
                    <p style="font-size: 13px; color: #9ca3af; margin: 0 0 24px;">
                        {{ $invitation->wedding_date->format('l, d F Y') }}
                    </p>
                @endif

                <p style="font-size: 14px; color: #374151; margin: 0 0 24px; line-height: 1.6;">
                    Hai <strong>{{ $guest->name }}</strong>, kamu diundang ke acara pernikahan kami.
                </p>

                <a href="{{ $url }}" style="display: inline-block; padding: 12px 28px; background: #e11d48; color: #fff; font-size: 14px; font-weight: 600; text-decoration: none; border-radius: 12px;">
                    Buka Undangan
                </a>

                <p style="font-size: 12px; color: #9ca3af; margin-top: 24px;">
                    Jika tombol tidak berfungsi, salin link ini:<br>
                    <span style="color: #6b7280;">{{ $url }}</span>
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
