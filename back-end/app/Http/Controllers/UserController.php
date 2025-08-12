<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Get the authenticated user's profile.
     *
     * Returns the currently authenticated user's details.
     *
     * @group User
     *
     * @response 200 {
     *   "id": "uuid",
     *   "name": "John Doe",
     *   "email": "john@example.com",
     *   "email_verified_at": "2024-01-01T12:00:00.000000Z",
     * }
     *
     * @response 401 {
     *   "message": "Unauthenticated."
     * }
     */
    public function showProfile(Request $request): User
    {
        return $request->user();
    }
}
