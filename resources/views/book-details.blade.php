<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $book['title'] }} – PageTurner</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #8fada4; font-family: 'Segoe UI', sans-serif; min-height: 100vh; padding: 24px; }
        .back-link { color: rgba(255,255,255,0.7); text-decoration: none; font-size: 13px; }
        .back-link:hover { color: #fff; }
        .card { background: rgba(255,255,255,0.2); border-radius: 16px; padding: 28px; margin-top: 20px; max-width: 400px; }
        h1 { color: #fff; font-size: 32px; font-weight: 900; margin-bottom: 20px; }
        .detail { margin-top: 14px; }
        .label { color: rgba(255,255,255,0.5); font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 3px; }
        .value { color: #fff; font-size: 15px; }
        .price-tag { display: inline-block; background: #e8e04a; color: #222; font-weight: 700; font-size: 18px; padding: 6px 16px; border-radius: 20px; margin-top: 20px; }
        .back-btn { display: inline-block; margin-top: 24px; background: rgba(255,255,255,0.2); color: #fff; text-decoration: none; padding: 9px 20px; border-radius: 20px; font-size: 13px; }
        .back-btn:hover { background: rgba(255,255,255,0.3); }
    </style>
</head>
<body>
    <a href="/books" class="back-link">← Back to all books</a>
    <div class="card">
        <h1>{{ $book['title'] }}</h1>
        <div class="detail"><div class="label">Author</div><div class="value">{{ $book['author'] }}</div></div>
        <div class="detail"><div class="label">Category</div><div class="value">{{ $book['category'] }}</div></div>
        <div class="detail"><div class="label">Book ID</div><div class="value">{{ $book['id'] }}</div></div>
        <div class="price-tag">{{ $book['price'] }}</div>
        <br>
        <a href="/books" class="back-btn">← Back to Books</a>
    </div>
</body>
</html>