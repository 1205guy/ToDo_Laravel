<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator =
        Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => 'バリデーション エラー',
                'data' => $validator->error()->all(),
            ]);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $responce = [];
        $responce['token'] = $user->createToken('auth_token')->plainTextToken;
        $responce['name'] = $user->name;
        $responce['email'] = $user->email;

        return response()->json([
            'status' => Response::HTTP_OK,
            'message' => '登録完了',
            'data' => $responce,
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => Response::HTTP_UNAUTHORIZED,
                'message' => 'ログイン失敗',
            ]);
        }

        $token = $user->createToken('atuh_token')->plainTextToken;

        $data = [];
        $data['token'] = $token;
        $data['name'] = $user->name;
        $data['email'] = $user->email;

        return response()->json([
            'status' => Response::HTTP_OK,
            'message' => 'ログイン完了',
            'data' => $data,
        ]);

    }
}
