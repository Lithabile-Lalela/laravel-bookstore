<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Books – PageTurner</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #8fada4; font-family: 'Segoe UI', sans-serif; min-height: 100vh; padding: 24px; }
        nav { display: flex; justify-content: space-between; margin-bottom: 30px; }
        nav a { color: rgba(255,255,255,0.7); text-decoration: none; font-size: 12px; letter-spacing: 0.1em; }
        nav a:hover { color: #fff; }
        h1 { color: #fff; font-size: 36px; font-weight: 900; margin-bottom: 24px; }
        .book-card { background: rgba(255,255,255,0.2); border-radius: 12px; padding: 16px 20px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; }
        .book-title { color: #fff; font-size: 16px; font-weight: 700; }
        .book-meta { color: rgba(255,255,255,0.7); font-size: 13px; margin-top: 4px; }
        .view-btn { background: #e8e04a; color: #222; border: none; border-radius: 20px; padding: 8px 18px; font-size: 12px; font-weight: 700; text-decoration: none; white-space: nowrap; }
        .view-btn:hover { background: #d4cc30; }
    </style>
</head>
<body>
    <nav>
        <a href="/">← Home</a>
        <a href="{{ route('contact') }}">Contact</a>
    </nav>
    <h1>All Books</h1>
    @foreach($books as $book)
    <div class="book-card">
        <div>
            <div class="book-title">{{ $book['title'] }}</div>
            <div class="book-meta">{{ $book['author'] }}</div>
            <div class="book-meta">Price: {{ $book['price'] }}</div>
        </div>
        <a href="/books/{{ $book['id'] }}" class="view-btn">View</a>
    </div>
    @endforeach
</body>
</html>