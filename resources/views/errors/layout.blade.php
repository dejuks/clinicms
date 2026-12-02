<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') - Niyana Medium Clinic</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: "Segoe UI", Roboto, Arial, sans-serif; background: #f4f6f9; color: #333; }
        .bar { background: #009efb; color: #fff; padding: 12px 24px; display: flex; align-items: center; gap: 10px; font-size: 20px; font-weight: 600; }
        .bar img { width: 34px; height: 34px; border-radius: 4px; background: #fff; }
        .wrap { max-width: 640px; margin: 60px auto; padding: 0 16px; }
        .card { background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.06); padding: 36px 32px; text-align: center; }
        .code { font-size: 64px; font-weight: 800; color: @yield('color', '#009efb'); line-height: 1; }
        h1 { font-size: 22px; margin: 14px 0 6px; }
        .om { color: #555; margin: 0 0 4px; font-size: 16px; }
        .en { color: #777; margin: 0 0 22px; font-size: 14px; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-size: 15px; margin: 4px; border: 1px solid #009efb; }
        .btn-primary { background: #009efb; color: #fff; }
        .btn-light { background: #fff; color: #009efb; }
        .ref { margin-top: 22px; font-size: 12px; color: #999; }
    </style>
</head>
<body>
    <div class="bar">
        <img src="{{ asset('logo.jpg') }}" alt="">
        <span>Niyana</span>
    </div>

    <div class="wrap">
        <div class="card">
            <div class="code">@yield('code')</div>
            <h1>@yield('title')</h1>
            <p class="om">@yield('message_om')</p>
            <p class="en">@yield('message_en')</p>

            <a href="javascript:history.back()" class="btn btn-light">&larr; Duubatti deebi'i / Go back</a>
            <a href="{{ url('/dashboard') }}" class="btn btn-primary">Fuula jalqabaa / Home</a>

            @hasSection('extra')
                <div style="margin-top: 16px;">@yield('extra')</div>
            @endif

            <div class="ref">
                {{ now()->timezone('Africa/Addis_Ababa')->format('d M Y H:i') }}
                &middot; {{ request()->path() === '/' ? '/' : '/' . request()->path() }}
            </div>
        </div>
    </div>
</body>
</html>
