<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Safelane - Dashboard</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #141E2A; color: #F1F0EA; max-width: 640px; margin: 3rem auto; }
        h1 { color: #34C89A; }
        li { margin: .6rem 0; }
        .bad { color: #ffb86b; }
        button { background: #34C89A; border: 0; border-radius: 6px; padding: .5rem 1rem; font-weight: 700; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <h3>Your recent logins</h3>
    <ul>
        @foreach($logins as $login)
            <li>
                {{ $login->created_at->diffForHumans() }} from {{ $login->ip_address }}
                @if($login->isSuspicious())
                    <strong class="bad">Suspicious: {{ collect($login->reasons)->pluck('reason')->implode(', ') }}</strong>
                @endif
            </li>
        @endforeach
    </ul>
    <form method="POST" action="/logout">@csrf<button>Log out</button></form>
</body>
</html>
