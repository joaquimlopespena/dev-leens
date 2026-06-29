<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SearchDeveloperRequest;
use Illuminate\Contracts\View\View;

class DeveloperController extends Controller
{
    public function index(SearchDeveloperRequest $request): View
    {
        return view('developers.index');
    }
}
