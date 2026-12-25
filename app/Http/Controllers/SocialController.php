<?php

namespace App\Http\Controllers;

use App\Models\SocialPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use App\Models\ContactQuery;


class SocialController extends Controller
{

    public function create()
    {
        return view("pages.social_media.create");
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:5',
            'caption' => 'required|min:15',
            'contact' => 'required|min:10|max:10',
            'img_link' => 'required_without:image',
            'image' => 'required_without:img_link',
            'company' => ['required', 'in:whiteforce,happiest,homes,petro'],
        ]);
        // dd($request->all());

        $social_post = new SocialPost();

        $social_post->title = $request->title;
        $social_post->caption = $request->caption;
        $social_post->hashtags = $request->hashtags;
        $social_post->company = $request->company;
        $social_post->contact = $request->contact;
        $social_post->name = $request->name;
        $social_post->contact = $request->contact;
        $social_post->email = $request->email;
        $social_post->created_by = Auth::user()->id;


        if (isset($request->image)) {
            $image = $request->file('image');

            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $publicPath = 'social-posts-images/' . $imageName;
            file_put_contents($publicPath, file_get_contents($image));



            $social_post->img_link = url($publicPath);
        } else {
            $social_post->img_link = $request->img_link;
        }
        $social_post->save();

        session('company', $request->company);

        return redirect('/social/list')->with(["success" => "Post have been saved to list"]);
    }
    public function list()
    {
        $admin = Auth::user()->role == "admin";
        if ($admin) $posts = SocialPost::where('company', session('company') ?? "whiteforce")->orderBy('id', 'desc')->with('createdBy')->get();
        else $posts = SocialPost::where('created_by', Auth::user()->id)->where('company', session('company') ?? "whiteforce")->orderBy('id', 'desc')->get();

        return view("pages.social_media.list", compact(['posts', 'admin']));
    }
    public function edit($id)
    {
        $post = SocialPost::find($id);

        return view('pages.social_media.create', compact('post'));
    }
    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|min:5',
            'caption' => 'required|min:15',
            'contact' => 'required|min:10|max:10',
            'img_link' => 'required_without:image',
            'image' => 'required_without:img_link',
        ]);

        $social_post = SocialPost::find($request->id);

        $social_post->title = $request->title;
        $social_post->caption = $request->caption;
        $social_post->contact = $request->contact;
        $social_post->name = $request->name;
        $social_post->contact = $request->contact;
        $social_post->email = $request->email;

        if (isset($request->image)) {
            $image = $request->file('image');

            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $publicPath = 'social-posts-images/' . $imageName;
            file_put_contents($publicPath, file_get_contents($image));

            $social_post->img_link = url($publicPath);
        } else {
            $social_post->img_link = $request->img_link;
        }

        $social_post->save();

        return redirect('/social/list')->with(["success" => "Post have been updated successfully"]);
    }
    public function change_company($name)
    {
        session(['company' => $name]);
    }
    public function delete($id)
    {
        SocialPost::find($id)->delete();
        return redirect()->back()->with(["success" => "Post have been deleted successfully"]);
    }
    public function fetch_url_get($apiUrl)
    {
        $response = Http::get($apiUrl);
        $data = $response->json();
        return $data;
    }
    public function fetch_url_post($apiUrl, $body)
    {
        $response = Http::post($apiUrl, $body);
        $data = $response->json();
        return $data;
    }
    public function fetch_url_post_headers($apiUrl, $body, $headers)
    {
        $response =  HTTP::withHeaders($headers)->post($apiUrl, $body);
        $data = $response->json();
        return $data;
    }
    public function upload($siteName, $id)
    {
        $company = session('company');

        $companyMap = [
            'whiteforce' => 'White Force',
            'homes' => 'Rajpal Homes',
            'petro' => 'Rajpal Petroleum',
            'happiest' => 'Happiest Resume',
        ];

        if (!in_array($company, ['whiteforce', 'happiest', 'homes', 'petro'])) {
            return response(['error' => true, 'message' => 'Currently ' . ucfirst($companyMap[$company]) . ' is not supported.']);
        }

        $post = SocialPost::find($id);

        if ($siteName === "instagram") {
            $response = $this->uploadToInstagram(strtoupper($company), $post->title, $post->caption, $post->hashtags, $post->img_link);
        } elseif ($siteName === 'linkedin') {
            $response = $this->uploadToLinkedIn(strtoupper($company), $post->title, $post->caption, $post->hashtags, $post->img_link);
        } elseif ($siteName === 'facebook') {
            $response = $this->uploadToFacebook(strtoupper($company), $post->title, $post->caption, $post->hashtags, $post->img_link);
        } else {
            return response(['error' => true, 'message' => 'Currently ' . ucfirst($siteName) . ' is not supported.']);
        }

        if (isset($response['error'])) {
            if (isset($response['error']['message'])) return response(['success' => false, 'message' => $response['error']['message']]);
            elseif (isset($response['message'])) return response(['success' => false, 'message' => $response['message']]);
            else return response(['success' => false, 'message' => 'Something went wrong']);
        }

        if (isset($response['id'])) {
            $post->{$siteName} = 1;
            $post->save();

            return response(['success' => true, 'message' => 'Post have been uploaded successfully.']);
        }

        return response(['success' => false, 'message' => 'Nothing was returned']);
    }
    public function uploadToFacebook($company, $title, $caption, $hashtags, $img_link)
    {
        $pageIDMap = [
            'HAPPIEST' => '101460574711506',
            'WHITEFORCE' => '100158924961655',
            'PETRO' => '108749787439433',
            'HOMES' => '104049285249125',

        ];

        if ($pageIDMap[$company] === 0) {
            return ['error' => true, 'message' => 'Facebook not supported for this company.'];
        }

        // dd(env('FACEBOOK_TOKEN_' . $company));

        $facebookAccessToken = env('FACEBOOK_TOKEN_' . $company);
        $facebookPageId = $pageIDMap[$company];
        $facebookPostURL = 'https://graph.facebook.com/' . $facebookPageId . '/photos?url=';
        $facebookPostBody = ['message' => $title . "\r\n" . $caption . "\r\n\r\n\r\n" . $hashtags, 'url' => $img_link, 'access_token' => $facebookAccessToken];
        $facebookPostResponse = $this->fetch_url_post($facebookPostURL, $facebookPostBody);


        if (isset($facebookPostResponse['error'])) return ['error' => true, 'message' => $facebookPostResponse['error']['message']];


        return ['success' => true, 'id' => $facebookPostResponse['id'], 'message' => 'Posted to Facebook Successfully!'];
    }
    public function uploadToInstagram($company, $title, $caption, $hashtags, $img_link)
    {
        $text = $title . "\r\n\r\n" . $caption . "\r\n\r\n\r\n" . $hashtags;
        $link = $img_link;

        $pageIDMap = [
            'HAPPIEST' => '17841427309305300',
            'WHITEFORCE' => '17841431484693091',
            'PETRO' => 0,
            'HOMES' => '17841448664555782',

        ];

        if ($pageIDMap[$company] === 0) {
            return ['error' => true, 'message' => 'Instagram not supported for this company.'];
        }

        $containerUploadApiUrl = 'https://graph.facebook.com/v18.0/' . $pageIDMap[$company] . '/media';
        $containerPublishApiUrl = 'https://graph.facebook.com/v18.0/' . $pageIDMap[$company] . '/media_publish';

        $instagramAccessToken = env('INSTAGRAM_TOKEN_' . $company);

        $containerUploadResponse = $this->fetch_url_post(
            $containerUploadApiUrl,
            [
                'image_url' => $link,
                'caption' => $text,
                'access_token' => $instagramAccessToken,
            ]
        );
        if (isset($containerUploadResponse['error'])) {
            return ['error' => true, 'success' => false, 'message' => $containerUploadResponse['error']['message']];
        }

        $containerPublishResponse = $this->fetch_url_post($containerPublishApiUrl, ['access_token' => $instagramAccessToken, 'creation_id' => $containerUploadResponse['id']]);
        return $containerPublishResponse;
    }
    // public function uploadToInstagramHappiest($title, $caption, $hashtags, $img_link)
    // {
    //     $text = $title . "\r\n\r\n" . $caption . "\r\n\r\n\r\n" . $hashtags;
    //     $link = $img_link;

    //     $containerUploadApiUrl = 'https://graph.facebook.com/v18.0/17841427309305300/media';
    //     $containerPublishApiUrl = 'https://graph.facebook.com/v18.0/17841427309305300/media_publish';

    //     $instagramAccessToken = env('HAPPIEST_INSTAGRAM_TOKEN');



    //     $containerUploadResponse = $this->fetch_url_post(
    //         $containerUploadApiUrl,
    //         [
    //             'image_url' => $link,
    //             'caption' => $text,
    //             'access_token' => $instagramAccessToken,
    //         ]
    //     );
    //     if (isset($containerUploadResponse['error'])) {
    //         return ['error' => true, 'success' => false, 'message' => $containerUploadResponse['error']['message']];
    //     }

    //     $containerPublishResponse = $this->fetch_url_post($containerPublishApiUrl, ['access_token' => $instagramAccessToken, 'creation_id' => $containerUploadResponse['id']]);
    //     return $containerPublishResponse;
    // }
    public function uploadToLinkedIn($company, $title, $caption, $hashtags, $img_link)
    {

        $pageIDMap = [
            'HAPPIEST' => 0,
            'WHITEFORCE' => 'whiteFORCE',
            'PETRO' => 0,
            'HOMES' => 0,

        ];

        if ($pageIDMap[$company] === 0) {
            return ['error' => true, 'message' => 'LinkedIn not supported for this company.'];
        }

        $companyURNLink = "urn:li:organization:68198091";
        $linkedinAccessToken = env('LINKEDIN_TOKEN');
        $linkedInHeader = [
            'X-Restli-Protocol-Version' => '2.0.0',
            'Content-Type' => 'application/json',
            'LinkedIn-Version' => '202311',
            'Authorization' => 'Bearer ' . $linkedinAccessToken,
        ];

        $imageInitializeAPI = 'https://api.linkedin.com/rest/images?action=initializeUpload';
        $postPublishAPI = 'https://api.linkedin.com/rest/posts';

        $imageInitializeBody = ['initializeUploadRequest' => ['owner' => $companyURNLink]];

        // Create a Guzzle client
        $client = new Client();

        // Image Initialize Request
        try {
            $imageInitializeResponse = $client->post($imageInitializeAPI, [
                'headers' => $linkedInHeader,
                'json' => $imageInitializeBody,
            ]);

            $imageInitializeResponseStatus = $imageInitializeResponse->getStatusCode();
            $imageInitializeResponseData = json_decode($imageInitializeResponse->getBody(), true);

            if ($imageInitializeResponseStatus === 400) {
                return ['error' => true, 'message' => $imageInitializeResponseData['message']];
            }

            if (isset($imageInitializeResponseData['message'])) {
                return ['error' => true, 'message' => $imageInitializeResponseData['message']];
            }

            $imageURNLink = $imageInitializeResponseData["value"]["image"];
            $imageUploadURLLink  = $imageInitializeResponseData["value"]["uploadUrl"];

            // Image Upload Request
            $imageUploadResponse = $client->put($imageUploadURLLink, [
                'headers' => array_merge($linkedInHeader, ['Content-Type' => 'image/jpeg']),
                'body' => file_get_contents($img_link),
            ]);

            $imageUploadResponseData = json_decode($imageUploadResponse->getBody(), true);
            $imageUploadResponseStatus = $imageUploadResponse->getStatusCode();

            if (isset($imageUploadResponseData['message'])) {
                return ['error' => true, 'message' => $imageUploadResponseData['message']];
            }

            if (isset($imageUploadResponseData['error'])) {
                return ['error' => true, 'message' => $imageUploadResponseData['error']['message']];
            }

            if ($imageUploadResponseStatus === 400) {
                return ['error' => true, 'message' => 'Bad request'];
            }

            // Post Upload Request
            $postUploadBody = [
                "author" => $companyURNLink,
                "commentary" => $title . "\n\n" . $caption . "\n\n\n" . $hashtags,
                "visibility" => "PUBLIC",
                "distribution" => [
                    "feedDistribution" => "MAIN_FEED",
                    "targetEntities" => [],
                    "thirdPartyDistributionChannels" => []
                ],
                "content" => [
                    "media" => [
                        "title" => $title,
                        "id" => $imageURNLink
                    ]
                ],
                "lifecycleState" => "PUBLISHED",
                "isReshareDisabledByAuthor" => false
            ];

            $contentPublishedResponse = $client->post($postPublishAPI, [
                'headers' => $linkedInHeader,
                'json' => $postUploadBody,
            ]);

            $contentPublishedResponseBody = json_decode($contentPublishedResponse->getBody(), true);
            $contentPublishedResponseHeader = $contentPublishedResponse->getHeaders();
            $contentPublishedResponseStatus = $contentPublishedResponse->getStatusCode();

            if (isset($contentPublishedResponseBody['message'])) {
                return ['error' => true, 'message' => $contentPublishedResponseBody['message']];
            }

            if (isset($contentPublishedResponseBody['error'])) {
                return ['error' => $contentPublishedResponseBody['error']['message']];
            }

            if ($contentPublishedResponseStatus === 400) {
                return ['error' => true, 'message' => 'Bad request'];
            }

            if (isset($contentPublishedResponseHeader['x-restli-id'])) {
                return ['id' => $contentPublishedResponseHeader['x-restli-id'], 'message' => "Posted successfully to LinkedIn"];
            }

            return $contentPublishedResponse;
        } catch (RequestException $e) {
            // Handle request exception
            return ['error' => true, 'message' => 'An error occurred during the request'];
        }
    }

    public function nsdcEnquiryList(){ 
        $nsdcenquirys = ContactQuery::where('from_website', 'nsdc-enq')->paginate(25);
        return view('pages.social_media.nsdc-enq-list', compact('nsdcenquirys'));
    }


    public function searchNsdc(Request $request){
        
        $name = $request->input('name');
        $email = $request->input('email');
        $phone = $request->input('mobile');
        $category = $request->input('category');

        $nsdcenquirys = ContactQuery::where('from_website', 'nsdc-enq');

        if($name){
            $nsdcenquirys->where('name', 'like', '%' . $name . '%');
        }

        if($phone){
            $nsdcenquirys->where('contact', 'like', '%' . $phone . '%');
        }

        if($email){
            $nsdcenquirys->where('email', 'like', '%' . $email . '%');
        }

        $nsdcenquirys = $nsdcenquirys->paginate(25);
        if($nsdcenquirys->isEmpty()){
            return 'no data';
        }
        return view('pages.social_media.nsdc-enq-list', compact('nsdcenquirys'));
    } 

}
