<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SearchDeveloperRequest;
use Illuminate\Contracts\View\View;

class DeveloperController extends Controller
{
    /**
     * Display the developer search panel if authorized.
     *
     * @param \App\Http\Requests\SearchDeveloperRequest $request
     * @return \Illuminate\Contracts\View\View
     */
    public function index(SearchDeveloperRequest $request): View
    {
        abort_unless(auth()->user()?->is_authorized, 403);

        return view('developers.index');
    }
}
