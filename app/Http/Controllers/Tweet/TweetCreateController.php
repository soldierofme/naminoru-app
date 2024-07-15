<?php

namespace App\Http\Controllers\Tweet;

use App\Models\Tweet;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tweet\TweetCreateRequest;
use Illuminate\Http\Request;

class TweetCreateController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(TweetCreateRequest $request)
    {
        $tweet = new Tweet;
        $tweet->content = $request->tweet();
        $tweet->save();
        return redirect()->route('tweet.index');
    }
}
