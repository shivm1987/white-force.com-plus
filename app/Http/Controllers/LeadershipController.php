<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DirectorsProfile;
use Illuminate\Support\Str;
class LeadershipController extends Controller
{
    public function directorHome()
    {
        return view('director-profile.director-dashboard');
    }


    public function getResponse(Request $request)
    {
        $category = $request->query('category');
        $response = DirectorsProfile::where('role', $category)->orderBy('id', 'desc')->first();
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

    public function directorRegistration(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
        ]);

        $data = new DirectorsProfile();
        $data->name = $request->name;
        $data->role = $request->category;
        $data->designation = $request->designation;
        $data->content = $request->content;
        $basePath = "director_image/";
        $data->image = $this->uploadImageWithBase64new($request->imageBaseString, $basePath);
        $data->save();

        // Set `sno` after saving
        $data->sno = $data->id;
        $data->save();

        return back()->with('success', 'Director profile created successfully.');
    }



    public function directorPage()
    {
        $directors = DirectorsProfile::where('role', 'Director')->orderBy('sno')->get();
        $seniorManagers = DirectorsProfile::where('role', 'Senior Manager')->orderBy('sno')->get();
        $whiteForceTeams = DirectorsProfile::where('role', 'Manager')->orderBy('sno')->get();
        return view('director-profile.directors', compact('directors', 'seniorManagers', 'whiteForceTeams'));
    }

    public function directorProfile($id)
    {
        $director = DirectorsProfile::find($id);
        return view('director-profile.profile', compact('director'));
    }

    public function searchCatagory(Request $request)
    {
        $category = $request->input('category');
        $directors = DirectorsProfile::where('role', $category)->orderBy('id', 'desc')->get();
        return view('director-profile.searchResult', compact('directors'));
    }

    public function leadershipProfile()
    {
        $seniorManagers = DirectorsProfile::where('role', 'Senior Manager')->orderBy('sno')->get();
        $whiteForceTeams = DirectorsProfile::where('role', 'Manager')->orderBy('sno')->get();
        return view('director-profile.leader-ship', compact('seniorManagers', 'whiteForceTeams'));
    }
    public function manageOrder()
    {
        $directors = DirectorsProfile::orderBy('sno')->paginate(15);
        return view('director-profile.manage-order', compact('directors'));
    }

    public function changeTogether(Request $request)
    {
        foreach ($request->personId as $index => $id) {
            $director = DirectorsProfile::findOrFail($id);
            $director->sno = $request->order[$index];
            $director->save();
        }
        return redirect()->back()->with('success', 'Directors updated successfully');
    }
    public function editDirectorProfile($id)
    {
        $director = DirectorsProfile::findOrFail($id);
        return view('director-profile.edit-director-profile', compact('director'));
    }
    public function ProfileDelete($id)
    {
        $director = DirectorsProfile::findOrFail($id);
        $director->delete();
        return back()->with('success', 'Directors Profile Deleted successfully');
    }
    public function updateDirectorProfile(Request $request, $id)
    {
        $director = DirectorsProfile::findOrFail($id);
        $director->name = $request->name;
        $director->sno = $request->order_no;
        $director->role = $request->role;
        $director->content = $request->content;
        if ($request->imageBaseString) {
            $basePath = "director_image/";
            $director->image = $this->uploadImageWithBase64new($request->imageBaseString, $basePath);
        }
        $director->save();
        return redirect('candidate-master/manage-order')->with('success', 'Directors updated successfully');
    }

    public function serialnoCheck(Request $request) {
        $sno = $request->input('serialNo');
        $exists = DirectorsProfile::where('sno', $sno)->exists();
        return response()->json(['exists' => $exists]);
    }

    public function serachNsdc(Request $request){

    }
}
