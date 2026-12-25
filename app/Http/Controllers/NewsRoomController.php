<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewsRoom;

class NewsRoomController extends Controller
{
    public function newsRoom(Request $request)
    {
        return view('news_room.news_room');
    }


    public function imageCropper($fileName, $path)
    {
        $time = time();
        list($type, $image) = explode(';', $fileName);
        list(, $image) = explode(',', $image);
        $file = base64_decode($image);
        $name = $time . '.png';
        if (!file_exists(public_path($path))) {
            mkdir(public_path($path), 0777, true);
        }
        $filePath = public_path($path . '/' . $name);
        file_put_contents($filePath, $file);
        return $name;
    }


    public function storeStoreRoom(Request $request)
    {
        $request->validate([
            'heading'          => 'required|string|max:255',
            'sub_heading'      => 'required|string|max:255',
            'type'             => 'required|string|max:50',
            'news_link'        => 'required|string|max:255',
            'news_image'        => 'required_if:type,image',
            'video'            => 'required_if:type,video/pm4|mimes:mp4,mov,avi,wmv|max:50000',
        ]);

        $news = NewsRoom::create($request->except('imageBaseString', 'video'));
        $news->news_link = $request->news_link;

        if ($request->hasFile('news_image')) {
            $basePath = 'news_images_video/';
            $image = $request->file('news_image');
            $fileName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path($basePath), $fileName);
            $news->image = $basePath . $fileName;
            $news->type = 'image';
        }

        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $videoName = time() . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('news_images_video'), $videoName);
            $news->video = 'news_images_video/' . $videoName;
            $news->type = 'video';
        }
        $news->news = $request->news;
        $news->sub_heading = $request->sub_heading;
        $news->save();
        return back()->with('success', 'News Added Successfully!');
    }

    public function showNewsRoom(Request $request)
    {
        $newss = NewsRoom::orderBy('id', 'desc')->paginate(25);
        return view('news_room.show-all', compact('newss'));
    }

    public function editNewsRoom($id)
    {
        $new = NewsRoom::findOrFail($id);
        return view('news_room.edit-news-room', compact('new'));
    }

    public function updateNewsRoom(Request $request, $id)
    {
        $new = NewsRoom::findOrFail($id);

        $new->heading     = $request->heading;
        $new->sub_heading = $request->sub_heading;
        $new->news_link   = $request->news_link;
        $new->type        = $request->type;

        if ($request->hasFile('news_image')) {
            // Delete old file
            $oldPath = public_path('news_images_video/' . $new->news_image);
            if ($new->news_image && file_exists($oldPath)) {
                unlink($oldPath);
            }
            $file     = $request->file('news_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('news_images_video'), $filename);
            $new->image = $filename;
        }

        if ($request->hasFile('video')) {
            $oldPath = public_path('news_images_video/' . $new->news_image);
            if ($new->news_image && file_exists($oldPath)) {
                unlink($oldPath);
            }
            $file     = $request->file('video');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('news_images_video'), $filename);
            $new->video = $filename;
        }

        $new->save();

        return redirect(url('news-room/show-news_room'))->with('success', 'News updated successfully.');
    }

    public function deleteNewsRoom($id)
    {
        $new = NewsRoom::findOrFail($id);
        $new->delete();
        return redirect(url('news-room/show-news_room'))->with('success', 'News updated successfully.');
    }
}
