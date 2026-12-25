<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CandidateLoginUser;
use App\Models\Candidate;
use App\Models\CandidateReferral;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\ForgotPasswordOtpMail;
class CandidateAuthController extends Controller
{
    // Register API
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|unique:candidate_login_users,email',
            'mobile' => 'required|numeric|digits:10|unique:candidate_login_users,mobile',
            'password' => 'required|string|min:8',
            'referral_code' => 'nullable|string',
        ]);
        $candidateTable = new Candidate();
        $candidateTable->name = $validated['name'];
        $candidateTable->email = $validated['email'];
        $candidateTable->mobile = $validated['mobile'];
        $candidateTable->save();

        $slug = Str::slug($validated['name']);
        $count = CandidateLoginUser::where('slug', 'like', $slug . '%')->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        // Process referral code
        $referredById = null;
        $referrer = null;
        if ($request->filled('referral_code')) {
            $referrer = CandidateLoginUser::where('referral_code', $request->referral_code)->first();
            if ($referrer) {
                $referredById = $referrer->id;
            }
        }

        // Generate their own referral code
        $ownReferralCode = 'WF' . strtoupper(Str::random(6)) . $candidateTable->id;

        $candidate = CandidateLoginUser::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'mobile' => $validated['mobile'],
            'candidate_id' => $candidateTable->id,
            'slug' => $slug,
            'password' => Hash::make($validated['password']),
            'referral_code' => $ownReferralCode,
            'referred_by_id' => $referredById,
        ]);

        // Record the referral registration event
        if ($referrer) {
            CandidateReferral::create([
                'referrer_id' => $referrer->id,
                'referred_candidate_id' => $candidate->id,
                'referral_code' => $request->referral_code,
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
                'status' => 'registered',
            ]);
        }

        $token = $candidate->createToken('candidate_api_token')->plainTextToken;
        return response()->json([
            'status' => true,
            'message' => 'Candidate registered successfully',
            'data' => [
                'candidate' => $candidate,
                'token' => $token,
            ],
        ], 201);
    }

    // Login API.
    public function login(Request $request)
    {
        $validated = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginType = filter_var($validated['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
        $candidate = CandidateLoginUser::where($loginType, $validated['login'])->first();

        if (!$candidate || !Hash::check($validated['password'], $candidate->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid ' . $loginType . ' or password',
            ], 401);
            // return ValidationException::withMessages([
            //     'login' => ['Invalid ' . $loginType . ' or password'],
            // ]);
        }

        // Lazy generate referral code if missing
        if (empty($candidate->referral_code)) {
            $candidate->referral_code = 'WF' . strtoupper(Str::random(6)) . $candidate->candidate_id;
            $candidate->save();
        }

        $token = $candidate->createToken('candidate_api_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'data' => [
                'candidate' => $candidate,
                'token' => $token,
            ],
        ]);
    }

    public function loginWithOtp(Request $request)
    {
        try {
            $user = CandidateLoginUser::where('mobile', $request->mobile)->first();
            if (isset($user)) {
                $otp = rand(100000, 999999);
                $user->mobile_verified_otp = $otp;
                $user->save();
                $contacts = $user->mobile;
                $from = 'HSQAUR';
                $sms_text = urlencode('Your one time password for Astro Buddy login is ' . $otp . '. Kindly enter to verify. Team HSQUARE
                ');
                $template_id = "1707171983122031110";
                $response = sendOtp($template_id, $contacts, $from, $sms_text);
                $message = 'Your one time password for Astro Buddy login is ';
                $token = $user->createToken('candidate_api_token')->plainTextToken;
                
                return response()->json(['message' => 'success',  'token' => $token, 'user' => $user,], 200);
            } else {
                return response()->json(['message' => 'User not found'], 200);
            }
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 401);
        }
    }

    // Logout API
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully',
        ]);
    }
    public function checkEmailExist(Request $request)
    {
        $email = $request->input('email');
        $exists = Candidate::where('email', $email)->exists();
      
        return response()->json([
            'status' => true,
            'email_exists' => $exists,
        ]);
    }

    public function appPasswordReset(Request $request)
    {
        try {
            $request->validate([
                "old_password" => 'required',
                "new_password" => 'required|min:6',
                // "candidate_id" => 'required|exists:candidate_login_users,id',
            ]);
            $candidateUser = CandidateLoginUser::where('candidate_id', $request->candidate_id)->first();
            if (!$candidateUser || !Hash::check($request->old_password, $candidateUser->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Old password is incorrect',
                ], 400);
            }
            $candidateUser->password = Hash::make($request->new_password);
            $candidateUser->save();
            return response()->json([
                'status' => true,
                'message' => 'Password updated successfully',
            ], 200);
        } catch (\Throwable $e) {
          return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function appProfileImageSave(Request $request)
    {
        try {
            $request->validate([
                "candidate_id" => 'required|exists:candidate_login_users,candidate_id',
                "profile_image" => 'required|image|mimes:jpeg,png,jpg',
            ]);
            $candidateUser = CandidateLoginUser::where('candidate_id', $request->candidate_id)->first();
            if ($request->hasFile('profile_image')) {
                $image = $request->file('profile_image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('candidate_profiles'), $imageName);
                $candidateUser->profile_image = 'candidate_profiles/' . $imageName;
                $candidateUser->save();
                return response()->json([
                    'status' => true,
                    'message' => 'Profile image updated successfully',
                    'profile_image_url' => url($candidateUser->profile_image),
                ], 200);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'No image file found in the request',
                ], 400);
            }
        } catch (\Throwable $e) {
          return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }

    }
    public function getProfileImage(Request $request)
    {
        try {
            $request->validate([
                "candidate_id" => 'required|exists:candidate_login_users,candidate_id',
            ]);
            $candidateUser = CandidateLoginUser::where('candidate_id', $request->candidate_id)->first();
            if ($candidateUser->profile_image) {
                return response()->json([
                    'status' => true,
                    'profile_image_url' => 'https://white-force.com/plus/src/public/' . $candidateUser->profile_image,
                ], 200);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Profile image not found',
                ], 404);
            }
        } catch (\Throwable $e) {
          return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

  

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);
        $user = CandidateLoginUser::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Email not registered'
            ], 404);
        }
        $otp = rand(100000, 999999);
        $user->update([
            'password_reset_otp' => $otp,
            'password_reset_expires_at' => Carbon::now()->addMinutes(10),
        ]);
        Mail::to($user->email)->send(new ForgotPasswordOtpMail($otp));
        return response()->json([
            'status' => true,
            'otp' => $otp,
            'message' => 'OTP sent to registered email'
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'password' => 'required|min:8'
        ]);
        $user = CandidateLoginUser::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid email'
            ], 404);
        }
        if ($user->password_reset_otp !== $request->otp) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP'
            ], 400);
        }
        if (!$user->password_reset_expires_at || now()->greaterThan($user->password_reset_expires_at)) {
            return response()->json([
                'status' => false,
                'message' => 'OTP expired'
            ], 400);
        }
        $user->update([
            'password' => Hash::make($request->password),
            'password_reset_otp' => null,
            'password_reset_expires_at' => null,
        ]);
        return response()->json([
            'status' => true,
            'data' => $user,
            'message' => 'Password reset successfully'
        ]);
    }

}
