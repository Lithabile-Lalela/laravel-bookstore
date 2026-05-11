<?php
namespace App\Http\Controllers;

class BookController extends Controller {

    public function index() {
        $books = [
            ['id' => 1, 'title' => 'It Ends With Us',          'author' => 'Colleen Hoover', 'category' => 'Romance',   'price' => 'R300'],
            ['id' => 2, 'title' => 'Becoming',                  'author' => 'Michelle Obama', 'category' => 'Biography', 'price' => 'R450'],
            ['id' => 3, 'title' => 'Finding Me',                'author' => 'Viola Davis',    'category' => 'Memoir',    'price' => 'R380'],
            ['id' => 4, 'title' => 'The Viscount Who Loves Me', 'author' => 'Julia Quinn',    'category' => 'Romance',   'price' => 'R290'],
        ];
        return view('books', ['books' => $books]);
    }

    public function show($id, $category = 'General') {
        $books = [
            1 => ['id' => 1, 'title' => 'It Ends With Us',          'author' => 'Colleen Hoover', 'category' => 'Romance',   'price' => 'R300'],
            2 => ['id' => 2, 'title' => 'Becoming',                  'author' => 'Michelle Obama', 'category' => 'Biography', 'price' => 'R450'],
            3 => ['id' => 3, 'title' => 'Finding Me',                'author' => 'Viola Davis',    'category' => 'Memoir',    'price' => 'R380'],
            4 => ['id' => 4, 'title' => 'The Viscount Who Loves Me', 'author' => 'Julia Quinn',    'category' => 'Romance',   'price' => 'R290'],
        ];
        $book = $books[$id] ?? ['id' => $id, 'title' => 'Unknown', 'author' => 'Unknown', 'category' => $category, 'price' => 'N/A'];
        return view('book-details', ['book' => $book]);
    }
}