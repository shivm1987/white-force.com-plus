<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    public function memberProfileCreate()
    {
        return view('members.create');
    }


    public function getResponse(Request $request)
    {
        $category = $request->query('category');
        $response = Member::where('role', $category)->orderBy('id', 'desc')->first();
        if ($response) {
            $result = [
                'sno' => $response->sno, // Assuming 'id' is the serial number
                'name' => $response->name,
                'responseId' => $response->role
            ];
            return response()->json($result);
        } else {
            return response()->json([
                'sno' => null,
                'name' => null,
                'responseId' => null
            ]);
        }
    }

    public function uploadImageWithBase64new($base64Image, $basePath)
    {
        $imageInfo = explode(";base64,", $base64Image);
        $extension = explode('/', $imageInfo[0])[1];
        $fileName = Str::random(20) . '.' . $extension;
        $imageData = base64_decode($imageInfo[1]);
        $filePath = public_path($basePath . $fileName);
        file_put_contents($filePath, $imageData);
        return $fileName;
    }

    public function directorPage()
    {
        $directors = Member::where('role', 'Director')->orderBy('sno')->get();
        $seniorManagers = Member::where('role', 'Senior Manager')->orderBy('sno')->get();
        $whiteForceTeams = Member::where('role', 'Manager')->orderBy('sno')->get();
        return view('members.directors', compact('directors', 'seniorManagers', 'whiteForceTeams'));
    }



    public function searchCatagory(Request $request)
    {
        $category = $request->input('category');
        $directors = Member::where('role', $category)->orderBy('id', 'desc')->get();
        return view('members.searchResult', compact('directors'));
    }

    public function leadershipProfile()
    {
        $seniorManagers = Member::where('role', 'Senior Manager')->orderBy('sno')->get();
        $whiteForceTeams = Member::where('role', 'Manager')->orderBy('sno')->get();
        return view('members.leader-ship', compact('seniorManagers', 'whiteForceTeams'));
    }

    public function manageOrder(Request $request)
    {
        $directors = Member::orderBy('sno')->paginate(15);
        $page = $request->input('page', 1);
        return view('members.manage-order', compact('directors', 'page'));
    }

    public function manageOrderSave(Request $request)
    {
        foreach ($request->personId as $index => $id) {
            $director = Member::findOrFail($id);
            $director->sno = $request->order[$index];
            $director->save();
        }
        return redirect()->back()->with('success', 'Directors updated successfully');
    }


    public function editProfile($id, $page)
    {
        $director = Member::findOrFail($id);
        return view('members.edit-profile', compact('director', 'page'));
    }

    public function ProfileDelete($id)
    {
        $director = Member::findOrFail($id);
        $director->delete();
        return back()->with('success', 'Directors Profile Deleted successfully');
    }



    public function serialnoCheck(Request $request)
    {
        $sno = $request->input('serialNo');
        $exists = Member::where('sno', $sno)->exists();
        return response()->json(['exists' => $exists]);
    }

    public function serachNsdc(Request $request) {}

    public function searchName(Request $request)
    {
        $query = $request->input('name');
        $directors = Member::where('name', 'LIKE', "%$query%")->paginate(15);
        return view('members.searchResult', compact('directors'));
    }

    public function storeProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
        ]);

        $data = new Member();
        $data->name = $request->name;
        $data->role = $request->category;
        $data->designation = $request->designation;
        $data->content = $request->content;
        $data->education = $request->education;
        $data->achivement = $request->achivement;
        $data->philosophy = $request->philosophy;
        $data->din_no = $request->din_no;

        if ($request->category == 'cfo&ceo') {
            $data->heading = $request->heading;
        }
        $data->professional_background = $request->professional_background;
        $data->leadershipvision = $request->leadershipvision;
        $basePath = "member_images/";
        $data->image = $this->uploadImageWithBase64new($request->imageBaseString, $basePath);
        $data->save();

        $data->sno = $data->id;
        $data->save();

        return back()->with('success', 'Profile created successfully.');
    }

    public function updateProfile(Request $request, $id)
    {
        $director = Member::findOrFail($id);
        $director->name = $request->name;
        $director->sno = $request->order_no;

        $director->role = $request->category;
        $director->designation = $request->role;

        $director->education = $request->education;
        $director->achivement = $request->achivement;
        $director->philosophy = $request->philosophy;
        $director->professional_background = $request->professional_background;
        $director->leadershipvision = $request->leadershipvision;
        $director->din_no = $request->din_no;

        if ($request->category == 'cfo&ceo') {
            $director->heading = $request->heading;
        }
        $director->content = $request->content;
        if ($request->imageBaseString) {
            $basePath = "member_images/";
            $director->image = $this->uploadImageWithBase64new($request->imageBaseString, $basePath);
        }
        $director->save();
        $page = $request->input('page', 1);
        $directors = Member::orderBy('sno')->paginate(15);
        return view('members.manage-order', compact('page', 'directors'));
    }
}
