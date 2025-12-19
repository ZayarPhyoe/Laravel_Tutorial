<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // $data1 = [
        //     'key1' => 'value1',
        //     'key2' => 'value2',
        //     'key3' => 'value3',
        // ];

        // return view('home', ['data' => $data]);
        // return view('home', compact('data1'));

        $data = User::all();
        return view('home', compact('data'));
    }

    public function about()
    {
        $data = [
            'about_key' => 'about_value',
        ];

        return view('about', compact('data'));
    }

    public function contact()
    {
        $data = [
            'contact_key' => 'contact_value'
        ];

        return view('contact', compact('data'));
    }

    public function menu()
    {
        $data = [
            'Strew' => '15000',
            'Fried Chicken' => '10000',
            'Noddle Soup' => '5000',
            'Orange Juice' => '4500',
            'Watermelon Juice' => '4500',
            'Yogurt' => '4000',
        ];

        return view('menu', compact('data'));
    }

    // public function index()
    // {
    //     $data = User::all();
    //     // dd($data);
    //     return view('home', compact('data'));
    // }
}
