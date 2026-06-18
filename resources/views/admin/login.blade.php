<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - White Swindler</title>
    <style>
        body{font-family:ui-sans-serif,system-ui,Arial; background:#f9fafb; padding:40px;}
        .wrap{max-width:420px; margin:0 auto; background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:24px;}
        .title{font-size:22px; font-weight:700; margin-bottom:16px; text-align:center;}
        label{display:block; font-size:14px; margin-top:12px; margin-bottom:6px; color:#374151;}
        input{width:100%; padding:10px 12px; border-radius:10px; border:1px solid #d1d5db;}
        button{margin-top:16px; width:100%; padding:12px; background:#7f1d1d; color:#fff; border:none; border-radius:10px; font-weight:700; cursor:pointer;}
        .err{color:#b91c1c; font-size:13px; margin-top:8px;}
        .ok{color:#047857; font-size:13px; margin-bottom:10px; text-align:center;}
        .row{margin-top:10px;}
    </style>
</head>
<body>
<div class="wrap">
    <div class="title">Login Admin</div>

    @if(session('success'))
        <div class="ok">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="err">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <div class="row" style="margin-top:18px; font-size:12px; color:#6b7280; text-align:center;">
        (Demo) admin: <b>admin@whiteswindler.test</b>
    </div>
</div>
</body>
</html>

