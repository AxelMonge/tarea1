<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublisherController extends Controller
{
    private $publishers = [
        1 =>[
            'id' => 1,
            'publisher' => 'John Wiley & Sons',
            'country' => 'United States',
            'founded' => 1807,
            'genere' => 'Academic',
            'books' =>[
                1 => 'Operating System Concepts',
                2 => 'Database System Concepts',
            ]
        ],
        2 =>[
            'id' => 2,
            'publisher' => 'Pearson Education',
            'country' => 'United Kingdom',
            'founded' => 1844,
            'genere' => 'Education',
            'books' =>[
                3 => 'Computer Networks',
                4 => 'Modern Operating Systems',
            ]
        ]
    ];

    public function index()
    {
        return view('publishers.index',['publishers' => $this->publishers]);
    }

    public function show($id)
    {
        $publisher = $this->publishers[$id] ?? null;

        if (!$publisher) {
            abort(404);
        }

        return view('publishers.show', ['publisher' => $publisher]);
    }
}
