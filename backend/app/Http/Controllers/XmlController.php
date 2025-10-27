<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Notifications\WelcomeMessage;
use Str;

class XmlController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        // FIXME: Remove the following line
        User::where('email', '=', $request->validated()['email'])->delete();
        $user = User::create([
            ...$request->validated(),
            'password' => Str::password(),
        ]);

        $user->notify(new WelcomeMessage());
        return ["data" => $user];
    }
}
