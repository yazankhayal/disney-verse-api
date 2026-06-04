<?php
namespace App\Http\Controllers\Api;

use App\DTOs\AuthLoginDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function login(LoginRequest $request)
    {
        $dto = new AuthLoginDTO(
            $request->email,
            $request->password
        );

        return response()->json(
            $this->authService->login($dto)
        );
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $status = $this->authService->forgotPassword(
            $request->email
        );

        return response()->json([
            'message' => $status
        ]);
    }
}
