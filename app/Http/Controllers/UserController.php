<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class UserController extends Controller
{

    // public function index()
    // {
    //     $parentId = Auth::user()->id;
    //     $user = User::find($parentId);
    //     if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
    //         return view('partner.pages.user_section.list', compact('user'));
    //     }
    //     return view('pages.user_section.list', compact('user'));
    // }

    public function index()
    {
        $authUser = Auth::user();
        $user = User::find($authUser->id);

        if ($authUser->software_category == 'partner' || $authUser->software_category == 'franchise-onrole') {
            if ($authUser->role == 'admin') {
                $user = User::find(1) ?? $user;
            }
            return view('partner.pages.user_section.list', compact('user'));
        }
        return view('pages.user_section.list', compact('user'));
    }

    function renderDescendants(User $node)
    {
        $html = '<li>' . $node->name;
        if ($node->descendants->isNotEmpty()) {
            $html .= '<ul>';
            foreach ($node->descendants as $descendant) {
                $html .= $this->renderDescendants($descendant);
            }
            $html .= '</ul>';
        }
        $html .= '</li>';
        return $html;
    }


    public function create()
    {
        $users = User::where('software_category', Auth::user()->software_category)->get();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.user_section.create', compact('users'));
        }
        return view('pages.user_section.create', compact('users'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|unique:users',
            'password' => 'required',
            'software_category' => 'required',
            'role' => 'required',
            'parent_id' => 'required',
            'contact' => 'required',
            'is_dummy' => 'required',
            'designation' => 'required'
        ]);

        $user = User::create($request->all());
        if ($request->has('wira_call_daily_limit')) {
            $limitVal = (int) $request->input('wira_call_daily_limit', 200);
            $user->wira_call_daily_limit = $limitVal > 0 ? $limitVal : 200;
        }
        $user->password = Hash::make($request->password);
        $basePath = "user-image/";
        $user->profile_image = $basePath . uploadImageWithBase64($request->imageBaseString, $basePath);
        $user->save();
        return back()->with('success', 'User Added Successfully..');
    }


    public function show(Request $request) {}

    public function edit(User $user)
    {
        $users = User::where('software_category', Auth::user()->software_category)->get();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.user_section.edit', compact('user', 'users'));
        }
        return view('pages.user_section.edit', compact('user', 'users'));
    }


    public function update(Request $request, $user)
    {
        // return $request->all();
        $user = User::find($user);
        if (!$request->profile) {
            $user->name = $request->name;
            $user->email = $request->email;
            $user->software_category = $request->software_category;
            $user->is_wira_call_allowed = $request->input('is_wira_call_allowed', 0);
            if ($request->has('wira_call_daily_limit')) {
                $limitVal = (int) $request->input('wira_call_daily_limit', 200);
                $user->wira_call_daily_limit = $limitVal > 0 ? $limitVal : 200;
            }
            $user->contact = $request->contact;
            $user->designation = $request->designation;
            $user->is_dummy = $request->is_dummy;
            if ($user->role == 'admin') {
                $user->parent_id = '';
                $user->role = 'admin';
            } else {
                $user->parent_id = $request->parent_id;
                $user->role = $request->role;
            }
            $user->is_active = 1;
        }
        if ($request->imageBaseString) {
            $basePath = "user-image/";
            $user->profile_image = $basePath . uploadImageWithBase64($request->imageBaseString, $basePath);
        }
        $user->save();
        if (!$request->profile) {
            return redirect('user')->with('success', 'User details updated successfully..');
        } else {
            return redirect('dashboard')->with('success', 'User details updated successfully..');
        }
    }


    public function destroy(User $user)
    {
        //
    }

    public function leftResion(User $id)
    {

        $ckech_role = User::where('id', $id->id)->value('role');
        if ('admin' == $ckech_role || 'business_head' == $ckech_role) {
            return redirect('user');
        } else

            $userData = $id;
        $userData->is_active = 0;
        $userData->update();
        return back()->with('status', 'User Resined Successfully');
    }



    public function getParentUser(Request $request)
    {
        $role = $request->role;
        $software_category = $request->software_category;
        if ($role == 'business_head') {
            $parent = 'admin';
            $user = User::first();
            $data = "";
            $data .= "<option value=" . $user->id . ">" . ucwords($user->name) . "</option>";
            return $data;
        }
        if ($role == 'general_manager') {
            $parent = 'business_head';
        }
        if ($role == 'senior_manager') {
            $parent = 'general_manager';
        }
        if ($role == 'manager') {
            $parent = 'senior_manager';
        }
        if ($role == 'assistant_manager') {
            $parent = 'manager';
        }
        if ($role == 'talent_acquisition') {
            $parent = 'assistant_manager';
        }
        $users = User::where(['role' => $parent, 'software_category' => $software_category])->get();
        $data = "";
        foreach ($users as $user) {
            $data .= "<option value=" . $user->id . ">" . ucwords($user->name) . "</option>";
        }
        return $data;
    }

    public function editProfile()
    {
        $user = Auth::user();
        $users = User::where('software_category', Auth::user()->software_category)->get();
        $isProfileEdit = 1;
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.user_section.edit', compact('user', 'users', 'isProfileEdit'));
        }
        return view('pages.user_section.edit', compact('user', 'users', 'isProfileEdit'));
    }

    public function designation($id)
    {
        $user = User::find($id);
        if (auth::user()->software_category == 'partner' || auth::user()->software_category == 'franshise-onrole') {
            return view('partner.pages.user_section.designation', compact('user'));
        }
        return view('pages.user_section.designation', compact('user'));
    }

    public function designationUpdate(Request $request, $id)
    {
        $user = User::find($id);
        $user->designation = $request->designation;
        $user->save();
        return redirect('user')->with('success', 'Designation updated successfully..');
    }

    public function toggleStatus($id)
    {
        $targetUser = User::findOrFail($id);
        $currentUser = Auth::user();

        if ($targetUser->id == $currentUser->id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $isAuthorized = false;
        if (in_array($currentUser->role, ['admin', 'business_head', 'general_manager'])) {
            $isAuthorized = true;
        } else {
            $childUsers = $currentUser->descendantIds();
            array_unshift($childUsers, $currentUser->id);
            if (in_array($targetUser->id, $childUsers) || $targetUser->parent_id == $currentUser->id) {
                $isAuthorized = true;
            }
        }

        if (! $isAuthorized) {
            return back()->with('error', 'Unauthorized to modify status for this user.');
        }

        $targetUser->is_active = ($targetUser->is_active == 1) ? 0 : 1;
        $targetUser->save();

        $statusText = ($targetUser->is_active == 1) ? 'Activated' : 'Deactivated';
        return back()->with('success', "User {$targetUser->name} has been {$statusText} successfully.");
    }

    public function getUserInfo(Request $r)
    {
        try {
            $user = User::where('is_active', 1)->select('id', 'name', 'contact', 'email', 'software_category')->get();
            return response()->json([
                'status' => true,
                'message' => 'User details fetched successfully.',
                'data' => $user
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateWiraLimit(Request $request, $id)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'super_admin', 'general_manager', 'director'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }
        $request->validate([
            'wira_call_daily_limit' => 'required|integer|min:1|max:50000',
        ]);
        $targetUser = User::findOrFail($id);
        $targetUser->wira_call_daily_limit = (int) $request->wira_call_daily_limit;
        if ($request->has('is_wira_call_allowed')) {
            $targetUser->is_wira_call_allowed = (int) $request->is_wira_call_allowed;
        }
        $targetUser->save();
        return response()->json([
            'success' => true,
            'message' => 'Daily AI call limit for ' . $targetUser->name . ' updated to ' . $targetUser->wira_call_daily_limit . '.',
            'limit' => $targetUser->wira_call_daily_limit
        ]);
    }

    public function userAddress()
    {
        $users = User::leftJoin('user_addresses', 'users.id', '=', 'user_addresses.user_id')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'user_addresses.address',
                'user_addresses.city',
                'user_addresses.state',
                'user_addresses.pincode'
            )
            ->orderBy('users.id', 'desc')
            ->paginate(20);

        return view('partner.user-address.index', compact('users'));
    }

    public function userStore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:20',
        ]);

        DB::table('user_addresses')->updateOrInsert(
            ['user_id' => $request->user_id],
            [
                'address' => $request->address,
                'city' => $request->city,
                'state' => $request->state,
                'pincode' => $request->pincode,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return back()->with('success', 'User address saved successfully!');
    }
}
