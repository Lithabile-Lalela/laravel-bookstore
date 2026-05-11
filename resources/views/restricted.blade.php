<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Restricted – PageTurner</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #8fada4; font-family: 'Segoe UI', sans-serif; min-height: 100vh; padding: 24px; }
        nav a { color: rgba(255,255,255,0.7); text-decoration: none; font-size: 13px; }
        nav a:hover { color: #fff; }
        .box { background: rgba(255,255,255,0.2); border-radius: 16px; padding: 32px; margin-top: 24px; max-width: 420px; }
        h1 { color: #fff; font-size: 26px; font-weight: 900; margin-bottom: 8px; }
        p { color: rgba(255,255,255,0.8); font-size: 14px; line-height: 1.6; margin-bottom: 20px; }
        .form-row { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
        label { color: rgba(255,255,255,0.7); font-size: 13px; white-space: nowrap; }
        input[type=number] {
            padding: 9px 14px; border: none; border-radius: 10px;
            background: rgba(255,255,255,0.25); color: #fff;
            font-size: 14px; width: 90px; text-align: center;
        }
        input[type=number]::placeholder { color: rgba(255,255,255,0.5); }
        .enter-btn {
            background: #e8e04a; color: #222; border: none;
            border-radius: 20px; padding: 9px 22px;
            font-size: 13px; font-weight: 700; cursor: pointer;
        }
        .enter-btn:hover { background: #d4cc30; }
        .hint { font-size: 12px; color: rgba(255,255,255,0.5); margin-top: 4px; }
        .success-box {
            background: rgba(100,200,150,0.25); border-radius: 12px;
            padding: 20px; margin-top: 16px;
            border: 1px solid rgba(100,200,150,0.4);
        }
        .success-box h2 { color: #fff; font-size: 18px; margin-bottom: 8px; }
        .success-box p { color: #c8f0d8; margin: 0; font-size: 14px; }
    </style>
</head>
<body>
    <nav><a href="/">← Home</a></nav>

    <div class="box">
        <h1> Age Restricted Page</h1>
        <p>This page is protected by <strong>CheckAgeMiddleware</strong>. Enter your age — under 18 gets blocked, 18 and over gets access.</p>

        @if(!request()->has('granted'))
        <form method="GET" action="/restricted/enter">
            <div class="form-row">
                <label>Your age:</label>
                <input type="number" name="age" placeholder="e.g. 16" min="1" max="99" required />
                <button type="submit" class="enter-btn">Enter</button>
            </div>
        </form>
        <p class="hint">Try 15 to get blocked. Try 20 to get in.</p>
        @endif

        @if(request()->has('granted'))
        <div class="success-box">
            <h2>Access Granted</h2>
            <p>You passed the age check! The middleware allowed you through because you are 18 or older.</p>
        </div>
        @endif
    </div>

</body>
</html>