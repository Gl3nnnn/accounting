<?php

namespace App\Http\Controllers;

class FallbackController extends Controller
{
    public function __invoke()
    {
        return response()->view('errors.404', [], 404);
    }
}
