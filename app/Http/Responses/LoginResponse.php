<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): Response
    {
        $user = $request->user();

        if ($user && $user->isCodlAdmin()) {
            return redirect()->intended(route('admin.reviews.index'));
        }

        return redirect()->intended(route('developer.applications.index'));
    }
}