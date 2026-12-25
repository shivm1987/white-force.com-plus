<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewUpdate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class NewUpdateController extends Controller
{
    public function addUpdate()
    {
        $updates = NewUpdate::latest()->get();
        return view('partner.pages.new_updates.add_update', compact('updates'));
    }
    public function storeUpdate(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'color_tag' => 'required',
            'link_url' => 'nullable|url|max:2048',
            'image.*' => 'nullable|image|max:5120',
        ]);

        $update = new NewUpdate();
        $update->title = $request->title;
        $update->description = $request->description;
        $update->update_date = now();
        $update->color_tag = $request->color_tag;
        $update->link_url = $request->link_url;
        $update->added_by = auth()->id();
        $update->software_category = auth::user()->software_category;
        $images = [];

        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $image) {
                $fileName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

                Storage::disk('s3')->put(
                    'new_updates/' . $fileName,
                    file_get_contents($image),
                    'public'
                );

                $images[] = 'new_updates/' . $fileName;
            }
        }

        $update->image = $images;
        $update->save();
        return redirect('/new-updates')->with('success', 'Update Added Successfully');
    }

    public function listUpdates()
    {
        $updates = NewUpdate::latest()->get();
        return view('partner.pages.new_updates.update_list', compact('updates'));
    }


    public function delete($id)
    {
        NewUpdate::findOrFail($id)->delete();
        return back()->with('success', 'Update Deleted Successfully');
    }


    public function edit($id)
    {
        $edit = NewUpdate::findOrFail($id);
        $updates = NewUpdate::latest()->get();
        return view('partner.pages.new_updates.EditUpdate', compact('edit', 'updates'));
    }

    public function update(Request $request, $id)
    {
        $update = NewUpdate::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'edit_title' => 'required',
            'edit_description' => 'required',
            'edit_color_tag' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect('/new-updates/add')
                ->withErrors($validator)
                ->withInput()
                ->with('edit_update_id', $id)
                ->with('edit_image_path', $update->image);
        }

        if ($request->hasFile('image')) {
            $images = [];
            foreach ($request->file('image') as $image) {
                $fileName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                Storage::disk('s3')->put(
                    'new_updates/' . $fileName,
                    file_get_contents($image),
                    'public'
                );
                $images[] = 'new_updates/' . $fileName;
            }
            $update->image = $images;
        }

        $update->update([
            'title' => $request->edit_title,
            'description' => $request->edit_description,
            'update_date' => now(),
            'color_tag' => $request->edit_color_tag,
        ]);

        return redirect('new-updates')
            ->with('success', 'Update Updated Successfully');
    }
}
