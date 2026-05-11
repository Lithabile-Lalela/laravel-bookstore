<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PageTurner Bookstore</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #8fada4; font-family: 'Segoe UI', sans-serif; min-height: 100vh; display: flex; justify-content: center; }
        .page { width: 100%; max-width: 480px; min-height: 100vh; display: flex; flex-direction: column; padding: 24px; }
        .error-msg { background: #f0aaaa; color: #7a2020; padding: 10px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        nav { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; }
        .site-name { color: rgba(255,255,255,0.8); font-size: 14px; letter-spacing: 0.1em; }
        .nav-links { display: flex; flex-direction: column; align-items: flex-end; gap: 6px; }
        .nav-links a { color: rgba(255,255,255,0.7); text-decoration: none; font-size: 11px; letter-spacing: 0.15em; font-weight: 600; }
        .nav-links a:hover, .nav-links a.active { color: #e8e04a; }
        .hero { flex: 1; padding-top: 10px; }
        .quote-mark { font-size: 70px; color: #fff; line-height: 0.8; font-family: Georgia, serif; }
        h1 { font-size: 58px; font-weight: 900; color: #fff; line-height: 1; margin-top: -8px; }
        .subtitle { color: rgba(255,255,255,0.85); font-size: 14px; line-height: 1.6; margin-top: 16px; max-width: 280px; }
        .author { color: rgba(255,255,255,0.6); font-size: 12px; margin-top: 8px; font-style: italic; }
        .books-section { position: relative; margin-top: 30px; height: 200px; }
        .blob { position: absolute; bottom: -20px; right: -20px; width: 200px; height: 200px; background: #a8c5bb; border-radius: 50% 50% 0 0; }
        .book-stack { position: absolute; bottom: 0; left: 0; display: flex; flex-direction: column-reverse; gap: 3px; }
        .book { height: 24px; border-radius: 4px 2px 2px 4px; display: flex; }
        .book-spine { width: 14px; border-radius: 4px 0 0 4px; }
        .book-body { flex: 1; }
        .bottom-bar { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.2); }
        .browse-btn { background: #e8e04a; color: #222; border: none; border-radius: 25px; padding: 10px 22px; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; }
        .browse-btn:hover { background: #d4cc30; }
        .contact-link { color: rgba(255,255,255,0.6); font-size: 12px; text-decoration: none; }
        .contact-link:hover { color: #fff; }
    </style>
</head>
<body>
<div class="page">
   @if(session('error'))
    <div style="
        background: #e05555;
        color: #fff;
        padding: 14px 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 20px;
        text-align: center;
    ">
        {{ session('error') }}
    </div>
@endif
    <nav>
        <span class="site-name">PageTurner</span>
        <div class="nav-links">
            <a href="/" class="active">HOME</a>
            <a href="/books">BOOKS</a>
            <a href="{{ route('contact') }}">CONTACT</a>
        </div>
    </nav>
    <div class="hero">
        <div class="quote-mark">"</div>
        <h1>How<br>Possible</h1>
        <p class="subtitle">How can you get extraordinary things, while your habits haven't changed yet.</p>
        
    </div>
    <div class="books-section">
        <div class="blob"></div>
        <div class="book-stack">
            <div class="book" style="width:280px"><div class="book-spine" style="background:#7b9be8"></div><div class="book-body" style="background:#a8bff0"></div></div>
            <div class="book" style="width:260px"><div class="book-spine" style="background:#d98ecf"></div><div class="book-body" style="background:#e8b8e2"></div></div>
            <div class="book" style="width:270px"><div class="book-spine" style="background:#e88a8a"></div><div class="book-body" style="background:#f0aaaa"></div></div>
            <div class="book" style="width:265px"><div class="book-spine" style="background:#9b7bc8"></div><div class="book-body" style="background:#c4a8e8"></div></div>
            <div class="book" style="width:255px"><div class="book-spine" style="background:#e8b85a"></div><div class="book-body" style="background:#f0cc88"></div></div>
            <div class="book" style="width:275px"><div class="book-spine" style="background:#7bc8b4"></div><div class="book-body" style="background:#a8e0d0"></div></div>
            <div class="book" style="width:258px"><div class="book-spine" style="background:#e8a87a"></div><div class="book-body" style="background:#f0c4a0"></div></div>
        </div>
    </div>
    <div class="bottom-bar">
        <a href="{{ route('contact') }}" class="contact-link">Get in touch</a>
        <a href="/books" class="browse-btn">Browse Books</a>
    </div>
</div>
</body>
</html>