<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Bb;

class HomeController extends Controller
{
//    private const BB_VALIDATOR = [
//        'title' => 'required|max:50',
//        'content' => 'required',
//        'prise' => 'required|numeric'
//    ];
    private const VALIDATOR = [
        'title' => 'required|max:50',
        'content' => 'required',
        'prise' => 'required:numeric'
    ];

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home',
            ['bbs' => Auth::user()->bbs()->latest()->get()]);
    }

    public function create()
    {
        return view('bb-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(self::VALIDATOR);
        Auth::user()->bbs()->create(['title' => $validated['title'],
            'content' => $validated['content'],
            'prise' => $validated['prise']]);
        return redirect()->route('home');
    }


}


