<?php

namespace Modules\Expenses\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Expenses\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        return view('Expenses::index',[
                ]);
    }
}
