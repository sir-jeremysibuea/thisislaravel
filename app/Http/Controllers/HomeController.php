<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCharacters = [
            [
                'id' => 10,
                'name' => 'Toji Fushiguro',
                'image' => 'char10.jpg',
                'grade' => "God's Touch",
                'badge_class' => 'badge-special',
                'description' => "A hired assassin from the 'outcast' of a famous Clan who became a Ghost for all magicians.",
                'energy' => 0,
                'technique' => 'Super Human'
            ],
            [
                'id' => 11,
                'name' => 'Ryomen Sukuna',
                'image' => 'char11.jpg', 
                'grade' => 'Curses',
                'badge_class' => 'badge-curse',
                'description' => 'The King of Curses, a legendary and immensely powerful cursed spirit.',
                'energy' => 100,
                'technique' => 'Malevolent Shrine'
            ],
            [
                'id' => 13,
                'name' => 'Gojo Satoru',
                'image' => 'char13.jpg',
                'grade' => 'Special Grade',
                'badge_class' => 'badge-special',
                'description' => 'The Honoured One, the One whose chosen between Heaven and Earth.',
                'energy' => 100,
                'technique' => 'Unlimited Void'
            ]
        ];

        return view('pages.home', compact('featuredCharacters'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}