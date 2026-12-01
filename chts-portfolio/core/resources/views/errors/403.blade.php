<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@lang('Access Denied')</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f5f7fb;
            --card: #ffffff;
            --text: #42526e;
            --muted: #7a869a;
            --accent: #696cff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: radial-gradient(circle at top, #ffffff 0%, var(--bg) 70%);
            font-family: "Public Sans", Arial, sans-serif;
            color: var(--text);
        }

        .card {
            width: min(92vw, 560px);
            background: var(--card);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(67, 89, 113, 0.12);
            text-align: center;
        }

        .code {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background: rgba(105, 108, 255, 0.12);
            color: var(--accent);
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 18px;
        }

        h1 {
            margin: 0 0 12px;
            font-size: 2rem;
        }

        p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .ip {
            margin-top: 18px;
            padding: 12px 14px;
            border-radius: 12px;
            background: #f4f5ff;
            color: var(--accent);
            font-weight: 600;
            word-break: break-word;
        }

        a {
            display: inline-block;
            margin-top: 24px;
            padding: 12px 18px;
            border-radius: 12px;
            background: var(--accent);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="code">403</div>
        <h1>@lang('Access denied')</h1>
        <p>@lang('This IP address has been blocked from accessing this site. If you believe this is a mistake, contact the administrator.')</p>
        <div class="ip">{{ getRealIP() }}</div>
        <a href="{{ url('/') }}">@lang('Go to homepage')</a>
    </div>
</body>
</html>
