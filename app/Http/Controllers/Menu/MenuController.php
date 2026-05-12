<?php

namespace App\Http\Controllers\Menu;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $foods = Food::query()->orderBy('name')->get();

        return view('menu.index', compact('foods'));
    }

    public function show(Food $food): View
    {
        return view('foods.show', compact('food'));
    }
}
