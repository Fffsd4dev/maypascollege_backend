<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PasswordResetToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function generateResetToken(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors(),
            ], 422);
        }

        $token = PasswordResetToken::generateForUser($request->user_id);

        // Optionally send OTP via email
        $user = User::find($request->user_id);
        if ($user && $user->email) {
            Mail::raw("Your OTP is: {$token->otp}", function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Password Reset OTP');
            });
        }

        return response()->json([
            'status' => 'success',
            'message' => 'OTP generated successfully',
            'data' => [
                'otp' => $token->otp,
                'user_id' => $token->user_id,
                'created_at' => $token->created_at,
            ]
        ]);
    }

public function createUser(Request $request)
{
    DB::beginTransaction();

    try {
        $validator = Validator::make($request->all(), [
            'fName' => 'required|string|max:100',
            'lName' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
           
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors(),
            ], 422);
        }

        $user = User::create([
            'fName' => $request->fName,
            'lName' => $request->lName,
            'email' => $request->email,
            'email_verified_at' => now(),
            $password = User::generatePassword(),
            'password' => Hash::make($password),
        ]);

        $token = PasswordResetToken::generateForUser($user->id);

        // Send OTP via email
        Mail::raw("Welcome! Your password is: {$password} Kindly change your password on login.", function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('Welcome.');
        });

        DB::commit(); // Commit only if everything succeeded

        return response()->json([
            'status' => 'success',
            'message' => 'User created and OTP sent to email',
            'data' => [
                'user_id' => $user->id,
            ]
        ]);
    } catch (\Throwable $e) {
        DB::rollBack(); // Rollback if any exception occurs

        return response()->json([
            'status' => 'error',
            'message' => 'An error occurred while creating the user.',
            'error' => $e->getMessage()
        ], 500);
    }
}


    public function confirmOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors(),
            ], 422);
        }

        $user = User::where('email', $request->email)->first();
        $token = PasswordResetToken::where('user_id', $user->id)
            ->where('otp', $request->otp)
            ->latest()
            ->first();

        if (!$token || $token->isExpired()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid or expired OTP',
            ], 400);
        }

        $user->email_verified_at = now();
        $user->save();

        $token->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Email verified successfully',
        ]);
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|integer',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors(),
            ], 422);
        }

        $user = User::where('email', $request->email)->first();
        $token = PasswordResetToken::where('user_id', $user->id)
            ->where('otp', $request->otp)
            ->latest()
            ->first();

        if (!$token || $token->isExpired()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid or expired OTP',
            ], 400);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        $token->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Password changed successfully',
        ]);
    }
    public function deleteUser(Request $request){
        //delete user
        $user = User::where('email', $request->email)->exists();
        if(!$user){
            return response()->json(['status'=>'failed',
            'message'=>'Invalid user'

            ], 422);
          

        }
            $user->delete();  
        
        
        return response()->json([
            'status' => 'success',
            'message' => 'Password changed successfully',
        ]);


    }
     public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        

        $user = User::where('email', $request->email)->first();


        // Optional: Check if user is admin
        if (!$user ) {
            return response()->json([
                'message' => 'Unauthorized access',
            ], 403);
        }

        // Check password
        if (!Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Revoke existing tokens (optional for one-login-at-a-time)
        $user->tokens()->delete();

        $token = $user->createToken('user-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful.',
            'token' => $token,
            'user' => $user,
        ]);
    }

     public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout successful.',
        ]);
    }
   public function GetUser()
{
    return response()->json(
        User::where('is_admin', '!=', 1)->paginate(15)
    );
}



public function updateUser(Request $request)
{
    $request->validate([
        'id' => 'required|exists:users,id',
    ]);
    

    // Filter out only the allowed fields (avoid mass assignment)
    $data = $request->only(['fName', 'lName', 'email']); // add fields you allow

    // Update user
    User::where('id', $request->id)->update($data);

    return response()->json(['message' => 'User updated successfully'], 200);
}


}
