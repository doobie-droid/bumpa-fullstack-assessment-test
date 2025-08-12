<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new user and return API token.
     *
     * This endpoint allows a new user to register by providing name, email, and password.
     * It returns an access token to authenticate further requests.
     *
     * @group Authentication
     * @unauthenticated
     *
     * @bodyParam name string required The user's full name. Example: John Doe
     * @bodyParam email string required A unique email address. Example: john@example.com
     * @bodyParam password string required Password with minimum 8 characters. Example: secret123
     *
     * @response 201 {
     *   "token": "plain-text-api-token-string"
     * }
     *
     * @response 422 {
     *   "message": "The given data was invalid.",
     *   "errors": {
     *     "email": [
     *       "The email has already been taken."
     *     ]
     *   }
     * }
     */
    public function register(RegisterUserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json(['token' => $token], Response::HTTP_CREATED);
    }
    /**
     * Login a user and return an API token.
     *
     * This endpoint authenticates a user using email and password.
     * On success, it returns a token to authenticate further requests.
     *
     * @group Authentication
     * @unauthenticated
     *
     * @bodyParam email string required The user's registered email. Example: john@example.com
     * @bodyParam password string required The user's password. Example: secret123
     *
     * @response 200 {
     *   "token": "plain-text-api-token-string"
     * }
     *
     * @response 401 {
     *   "message": "The provided credentials are incorrect."
     * }
     *
     * @response 422 {
     *   "message": "The given data was invalid.",
     *   "errors": {
     *     "email": ["The email field is required."],
     *     "password": ["The password field is required."]
     *   }
     * }
     */
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'The provided credentials are incorrect.'], Response::HTTP_UNAUTHORIZED);
        }

        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json(['token' => $token], Response::HTTP_OK);
    }
    /**
     * Logout the authenticated user by deleting
     *
     * This endpoint requires authentication and revokes the token used for the request.
     *
     * @group Authentication
     *
     * @response 204 {}
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out'], Response::HTTP_NO_CONTENT);
    }
}
