@php $t = 'contensio-real-estate::contensio-real-estate'; @endphp
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>{{ __($t . '.mail.subject', ['title' => $listing->title]) }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f5;font-family:Arial,sans-serif;color:#111827;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f4f4f5;">
<tr><td align="center" style="padding:24px 12px;">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:8px;overflow:hidden;">
<tr><td style="padding:32px;">
    <h1 style="margin:0 0 16px 0;color:#111827;font-size:22px;">{{ __($t . '.mail.subject', ['title' => $listing->title]) }}</h1>
    <p style="margin:0 0 16px 0;line-height:1.6;color:#374151;">{{ __($t . '.mail.intro') }}</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0;border:1px solid #e5e7eb;border-radius:6px;">
    <tr><td style="padding:16px;">
        <p style="margin:4px 0;color:#374151;"><strong>{{ __($t . '.mail.listing') }}:</strong> {{ $listing->title }}</p>
        <p style="margin:4px 0;color:#374151;"><strong>{{ __($t . '.mail.from_name') }}:</strong> {{ $name }}</p>
        <p style="margin:4px 0;color:#374151;"><strong>{{ __($t . '.mail.email') }}:</strong> {{ $email }}</p>
        @if($phone)
        <p style="margin:4px 0;color:#374151;"><strong>{{ __($t . '.mail.phone') }}:</strong> {{ $phone }}</p>
        @endif
        <p style="margin:12px 0 4px;color:#374151;"><strong>{{ __($t . '.mail.message') }}:</strong></p>
        <p style="margin:0;color:#374151;white-space:pre-wrap;">{{ $message }}</p>
    </td></tr>
    </table>

    <p style="margin:20px 0;">
        <a href="{{ $listingUrl }}" style="background:#f97316;color:#ffffff;padding:12px 20px;border-radius:6px;text-decoration:none;display:inline-block;font-weight:600;">
            {{ __($t . '.mail.view_btn') }}
        </a>
    </p>
</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
