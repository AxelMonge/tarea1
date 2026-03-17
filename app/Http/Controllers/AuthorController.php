<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthorController extends Controller
{
    private $authors = [
        1 =>[
            'id' => 1,
            'author' => 'Abraham Silberschatz',
            'nationality' => 'Israelis / American',
            'birth_year' => 1952,
            'fields' => 'Database Systems, Operating Systems',
            'books' => [
                1 => 'Operating System Concepts',
                2 => 'Database System Concepts',
            ]
        ],
        2 =>[
            'id' => 2,
            'author' => 'Andrew S. Tanenbaum',
            'nationality' => 'Dutch / American',
            'birth_year' => 1944,
            'fields' => 'Distributed computing, Operating Systems',
            'books' => [
                3 => 'Computer Networks',
                4 => 'Modern Operating Systems',
            ]
        ]
    ];

    public function index()
    {
        return view('authors.index', ['authors' => $this->authors]);
    }

    public function show($id)
    {
        $author = $this->authors[$id] ?? null;

        if (!$author) {
            abort(404);
        }

        return view('authors.show',['author' => $author]);
    }
}
