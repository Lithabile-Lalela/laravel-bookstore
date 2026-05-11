<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact – PageTurner</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #8fada4; font-family: 'Segoe UI', sans-serif; min-height: 100vh; padding: 24px; }
        nav a { color: rgba(255,255,255,0.7); text-decoration: none; font-size: 13px; }
        nav a:hover { color: #fff; }
        h1 { color: #fff; font-size: 36px; font-weight: 900; margin: 20px 0 8px; }
        p { color: rgba(255,255,255,0.8); font-size: 14px; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; color: rgba(255,255,255,0.7); font-size: 12px; letter-spacing: 0.08em; margin-bottom: 6px; }
        input, textarea { width: 100%; max-width: 400px; padding: 10px 14px; border: none; border-radius: 10px; background: rgba(255,255,255,0.25); color: #fff; font-size: 14px; font-family: 'Segoe UI', sans-serif; }
        input::placeholder, textarea::placeholder { color: rgba(255,255,255,0.5); }
        textarea { height: 100px; resize: none; }
        .send-btn { background: #e8e04a; color: #222; border: none; border-radius: 25px; padding: 10px 24px; font-size: 13px; font-weight: 700; cursor: pointer; margin-top: 8px; }
        .send-btn:hover { background: #d4cc30; }
    </style>
</head>
<body>
    <nav><a href="/">← Home</a></nav>
    <h1>Contact Us</h1>
    <p>Get in touch with the PageTurner team.</p>
    <div class="form-group"><label>Your Name</label><input type="text" placeholder="Jane Smith" /></div>
    <div class="form-group"><label>Email</label><input type="email" placeholder="jane@example.com" /></div>
    <div class="form-group"><label>Message</label><textarea placeholder="Your message..."></textarea></div>
    <button class="send-btn">Send Message</button>
</body>
</html>