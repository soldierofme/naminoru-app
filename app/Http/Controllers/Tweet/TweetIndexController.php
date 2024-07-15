<?php

namespace App\Http\Controllers\Tweet;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tweet\TweetCreateRequest;
use App\Models\Tweet;
use Illuminate\Http\Request;

class TweetIndexController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $tweets = Tweet::orderBy('created_at', 'DESC')->get();
        return view('tweet.index')
      ->with('tweets', $tweets);
    }
}
