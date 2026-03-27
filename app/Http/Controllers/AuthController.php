<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\RefreshToken;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Pest\Support\Str;

use function Symfony\Component\Clock\now;

class AuthController extends Controller
{

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->only("email", "password");
        

        if(!$token = Auth::guard('api')->attempt($credentials))
        {
            return response()->json(["message" => "Unauthorized"], 401);
        }

        $refreshToken = $this->createRefreshToken(auth("api")->user());

        return response()->json([
            'access_token' => $token,
            "token_type" => "bearer",
            "token_refresh" => $refreshToken,
        ], 200);
    }

    public function me()
    {
        return response()->json(auth("api")->user());
    }

    public function refresh(Request $request): JsonResponse
    {
        $request->validate([
            "token_refresh" => "required"
        ]);
        
        $storeToken = RefreshToken::where("token", $request->token_refresh)->first();

        if(!$storeToken || $storeToken->isExpired())
        {
            return response()->json(["message" => "Refresh Token is invalid"], 401);
        }

        $storeToken->delete();

        $newAccessToken = auth("api")->login($storeToken->user);
        $newRefreshToken = $this->createRefreshToken($storeToken->user);

        return response()->json([
            'access_token' => $newAccessToken,
            'token_refresh' => $newRefreshToken
        ]);
    }

    public function logout(): JsonResponse
    {
        $userId = auth("api")->id();

        auth("api")->logout();
        
        // eliminar refresh tokens del usuario
        RefreshToken::where('user_id', $userId)->delete();

        return response()->json(['message' => 'Logout exitoso'], 200);
    }

    /**
     * @property string $token
    */ 

    private function createRefreshToken($user): string
    {
        $refreshToken = RefreshToken::create([
            'user_id' => $user->id,
            'token' => Str::random(60),
            'expires_in' => Carbon::now()->addDays(7)
        ]);

        return $refreshToken->token;
    }
}
