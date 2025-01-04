<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\Controller;
use App\Services\User\UserService;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;

class AuthController extends Controller
{
    public function __construct(
        protected UserService $service
    ) {}

    public function signIn(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            /** @var User $user */
            $user = Auth::user();

            return $this->successResponse([
                'plain_text_token' => $user->createToken('auth')->plainTextToken,
                'user' => $user,
            ], Response::HTTP_CREATED);
        }

        return response()->json('Unauthorized', Response::HTTP_UNAUTHORIZED);
    }

    public function signUp(StoreUserRequest $request)
    {
        try {
            DB::beginTransaction();
            
            $user = $this->service->save($request->validated());

            $plainTextToken = $user->createToken('auth')->plainTextToken;

            DB::commit();

            return $this->successResponse([
                'plain_text_token' => $plainTextToken,
                'user' => $user,
            ], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            DB::rollBack();

            return $this->errorResponse($e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }

    public function signOut(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->noContentResponse();
    }

    public function me(Request $request)
    {
        return $this->successResponse($request->user());
    }

    public function updateProfile(UpdateUserRequest $request)
    {
        try {
            DB::beginTransaction();
            
            $user = $this->service->update(Auth::user()->id, $request->validated());

            DB::commit();

            return $this->successResponse($user);
        } catch (\Exception $e) {
            DB::rollBack();

            return $this->errorResponse($e->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
}
