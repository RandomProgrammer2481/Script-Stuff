<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordResetLinkRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\Note;
use App\Models\Reaction;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    
    function index() {
        $users = User::query()
            ->orderByDesc('created_at')
            ->orderBy('first_name')
            ->get();

        return UserResource::collection($users);
    }

    function store(StoreUserRequest $request) {
        $arguments = array_merge($request->validated(), [
            'is_admin' => false,
        ]);

        $user = User::create($arguments);

        event(new Registered($user));

        Auth::login($user);
        return new UserResource($user);
    }

    function update(UpdateUserRequest $request, User $user) {
        $user->update($request->validated());

        return new UserResource($user);
    }

    function destroy(User $user) {
        $user->delete();
    
        return response()->noContent();
    }

    function getAdmins() {
        $users = User::query()
            ->where('is_admin', true)
            ->orderByDesc('created_at')
            ->orderBy('first_name')
            ->get();

        return UserResource::collection($users);
    }

    function requestPasswordResetLink(PasswordResetLinkRequest $request)
    {
        $status = Password::sendResetLink($request->validated());

        if ($status !== Password::ResetLinkSent) {
            throw ValidationException::withMessages(['email' => [__($status)]]);
        }

        return response()->json(['message' => __($status)]);
    }

    function resetPassword(ResetPasswordRequest $request)
    {
        $status = Password::reset(
            $request->validated(),
            function (User $user, string $password) {
                $user->forceFill(['password' => Hash::make($password)])->save();
                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PasswordReset) {
            throw ValidationException::withMessages(['email' => [__($status)]]);
        }

        return response()->json(['message' => __($status)]);
    }
}
