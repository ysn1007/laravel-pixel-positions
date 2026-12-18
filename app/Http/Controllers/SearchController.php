<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MOdels\Job;

class SearchController extends Controller
{
    public function __invoke()
    {
        $jobs = JOB::where('title', 'Like', '%'.request('q').'%')->get();

        return view('results', ['jobs' => $jobs]);
    }
}
