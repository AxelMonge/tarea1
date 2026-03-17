<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    private $books =[
        1 =>[
            'id' => 1,
            'title' => 'Operating System Concepts',
            'edition' => '9th',
            'copyright' => 2012,
            'language' => 'ENGLISH',
            'pages' => 976,
            'author_id' => 1,
            'publisher_id' => 1
        ],
        2 =>[
            'id' => 2,
            'title' => 'Database System Concepts',
            'edition' => '6th',
            'copyright' => 2010,
            'language' => 'ENGLISH',
            'pages' => 1376,
            'author_id' => 1,
            'publisher_id' => 1
        ],
        3 =>[
            'id' => 3,
            'title' => 'Computer Networks',
            'edition' => '5th',
            'copyright' => 2010,
            'language' => 'ENGLISH',
            'pages' => 960,
            'author_id' => 2,
            'publisher_id' => 2
        ],
        4 =>[
            'id' => 4,
            'title' => 'Modern Operating Systems',
            'edition' => '4th',
            'copyright' => 2014,
            'language' => 'ENGLISH',
            'pages' => 1136,
            'author_id' => 2,
            'publisher_id' => 2
        ],
    ];

    public function index()
    {
        return view('books.index', ['books' => $this->books]);
    }

    public function show($id)
    {
        $book = $this->books[$id] ?? null;
        
        if (!$book) {
            abort(404);
        }

        return view('books.show', ['book' => $book]);
    }
}
