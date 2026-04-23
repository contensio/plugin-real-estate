<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $pageTitle ?? __('contensio-real-estate::contensio-real-estate.plugin_name') }}</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@stack('head')
<style>
    * { box-sizing: border-box; }
    body { margin:0;font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background:#f9fafb; color:#111827; }
    .re-wrap { max-width: 1200px; margin: 0 auto; padding: 32px 16px; }
    .re-title { font-size: 28px; font-weight: 700; margin: 0 0 8px 0; color: #111827; }
    .re-intro { color:#6b7280; margin: 0 0 24px 0; }
    .re-card { background:#ffffff; border:1px solid #e5e7eb; border-radius:12px; }
    .re-grid { display:grid;grid-template-columns: 1fr; gap:16px; }
    @media(min-width:640px) { .re-grid { grid-template-columns: repeat(2, 1fr); } }
    @media(min-width:1024px) { .re-grid { grid-template-columns: repeat(3, 1fr); } }
    .re-listing { background:#ffffff; border:1px solid #e5e7eb; border-radius:12px; overflow:hidden; text-decoration:none; color:inherit; transition: border-color .15s, transform .15s; display:block; }
    .re-listing:hover { border-color:#f97316; transform: translateY(-2px); }
    .re-photo { aspect-ratio: 4 / 3; background:#f3f4f6; background-size:cover;background-position:center; position:relative; }
    .re-badge { position:absolute; top:10px; left:10px; background:#f97316;color:#ffffff;font-size:12px;font-weight:600;padding:4px 10px;border-radius:4px; }
    .re-body { padding:16px; }
    .re-price { font-size:20px;font-weight:700;color:#111827;margin:0 0 4px 0; }
    .re-headline { margin:0 0 6px 0;font-size:16px;color:#111827; }
    .re-meta { display:flex;flex-wrap:wrap;gap:10px;color:#6b7280;font-size:13px;margin-top:8px; }
    .re-loc { color:#6b7280;font-size:13px;margin:0; }
    .re-filters { background:#ffffff;border:1px solid #e5e7eb;border-radius:12px;padding:16px;margin-bottom:24px; }
    .re-filters-row { display:grid;grid-template-columns:repeat(auto-fit, minmax(140px, 1fr));gap:10px;align-items:end; }
    .re-filters label { display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:4px; }
    .re-filters input, .re-filters select { width:100%;padding:8px 10px;border:1px solid #d1d5db;border-radius:6px;font-size:14px; }
    .re-btn { background:#f97316;color:#ffffff;border:none;padding:9px 16px;border-radius:6px;font-size:14px;font-weight:600;cursor:pointer;text-decoration:none;display:inline-block; }
    .re-btn:hover { background:#ea580c; }
    .re-btn-secondary { background:#ffffff;color:#374151;border:1px solid #d1d5db; }
    .re-alert { padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:14px; }
    .re-alert-success { background:#f0fdf4;border:1px solid #bbf7d0;color:#166534; }
    .re-alert-error { background:#fef2f2;border:1px solid #fecaca;color:#991b1b; }
</style>
</head>
<body>
<div class="re-wrap">
    {!! $slot !!}
</div>
</body>
</html>
