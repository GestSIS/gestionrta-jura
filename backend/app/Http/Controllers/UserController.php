<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Mail\UserCreatedInvitation;
use App\Models\User;
use Mail;
use Str;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ["data" => User::orderBy('name')->get()];
    }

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
        // TODO: Generate reset password token
        Mail::to($user)->send(new UserCreatedInvitation($user));
        return ["data" => $user];
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return ["data" => $user];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->validated());
        return ["data" => $user];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return ["data" => true];
    }
}
