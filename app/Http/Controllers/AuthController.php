<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Department;
use App\Services\JwtService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * User Login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Invalid email or password'], 401);
        }

        $token = JwtService::generateToken($user);

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'department_id' => $user->department_id,
                'api_code' => $user->api_code
            ]
        ]);
    }

    /**
     * User Registration with Smart Invite Code Routing.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'invite_code' => 'required|string',
        ]);

        $role = 'employee';
        $departmentId = null;

        $inviteCode = trim($request->invite_code);

        if ($inviteCode === 'BOSS-GLOBAL-000') {
            $role = 'boss';
        } else {
            // Find department by invite codes
            $dept = Department::where('manager_invite_code', $inviteCode)->first();
            if ($dept) {
                $role = 'manager';
                $departmentId = $dept->id;
            } else {
                $dept = Department::where('employee_invite_code', $inviteCode)->first();
                if ($dept) {
                    $role = 'employee';
                    $departmentId = $dept->id;
                } else {
                    return response()->json([
                        'errors' => [
                            'invite_code' => ['The provided API / invite code is invalid. Please contact the administrator.']
                        ]
                    ], 422);
                }
            }
        }

        // Auto-generate a personal API Key for AI Agent usage
        $apiCode = 'penta_' . Str::random(30);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Password băm bảo mật
            'role' => $role,
            'department_id' => $departmentId,
            'api_code' => $apiCode,
        ]);

        $token = JwtService::generateToken($user);

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'department_id' => $user->department_id,
                'api_code' => $user->api_code
            ]
        ], 210); // Custom success code or 201
    }

    /**
     * Get authenticated user profile.
     */
    public function me()
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'department_id' => $user->department_id,
            'api_code' => $user->api_code,
            'department' => $user->department
        ]);
    }
}
