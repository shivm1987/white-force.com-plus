<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Pipeline;
use App\Models\Position;
use Illuminate\Http\Request;
use PDF;
use App;
use SnappyImage;
use Mpdf\Output\Destination;
use Mpdf\Output\OutputInterface;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf as Mpdf;

class BatchController extends Controller
{
    //
    public function load(Request $request)
    {
        $candidate = Candidate::find($request->candidateId);
        $position = Position::find($request->positionId);
        $pipline = Pipeline::find($request->piplineId);
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.batch.load', compact('candidate', 'position', 'pipline'));
        }
        return view('batch.load', compact('candidate', 'position', 'pipline'));
    }

    public function batchHeaderFromViewFile()
    {
        $candidate_id = 9;
        $position_id = 16;
        $pipline_id = 5;
        $candidate = Candidate::find($candidate_id);
        $position = Position::find($position_id);
        $pipline = Pipeline::find($pipline_id);
        $pdf = PDF::loadView('batch.new_load', compact('candidate', 'position', 'pipline'));
        return $pdf->download('invoice.pdf');
    }

    public function batchHeaderFromLink()
    {
        //return PDF::loadFile('https://white-force.com/batch-header/batch-header-view')->inline('github.pdf');
        $snappy = App::make('snappy.pdf');
        $snappy->generate('http://www.github.com', '/tmp/github.pdf');
    }

    public function batchHeaderView()
    {
        $candidate_id = 9;
        $position_id = 16;
        $pipline_id = 5;
        $candidate = Candidate::find($candidate_id);
        $position = Position::find($position_id);
        $pipline = Pipeline::find($pipline_id);
        return view('batch.batchheader', compact('candidate', 'position', 'pipline'));
    }
    public function generateImage()
    {
        $candidate_id = 9;
        $position_id = 16;
        $pipline_id = 5;
        $candidate = Candidate::find($candidate_id);
        $position = Position::find($position_id);
        $pipline = Pipeline::find($pipline_id);

        $html = '<html><body style="background:red;display:flex;"><h2>This is h2</h2><h1>Hello, World!</h1></body></html>';

        $img = SnappyImage::loadView('batch.new_load', compact('candidate', 'position', 'pipline'));

        $img->setOption('format', 'jpeg');
        // $img->setOption('width', 400);
        // $img->setOption('height', 400);

        return response($img->output(), 200, [
            'Content-Type' => 'image/jpeg',
        ]);
        // $image = SnappyImage::loadHTML($html);

        // return response($image->inline(), 200, [
        //     'Content-Type' => 'image/png',
        //     'Content-Disposition' => 'inline; filename="output.png"',
        // ]);
    }

    public function mpdfBatchHeader()
    {
        $candidate_id = 9;
        $position_id = 16;
        $pipline_id = 5;
        $candidate = Candidate::find($candidate_id);
        $position = Position::find($position_id);
        $pipline = Pipeline::find($pipline_id);

        $documentFileName = "/batch_header_test/" . time() . ".pdf";
        $document = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_header' => '0',
            'margin_top' => '0',
            'margin_left' => '0',
            'margin_right' => '0',
            'margin_bottom' => '0',
            'margin_footer' => '0',
        ]);

        $header = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $documentFileName . '"'
        ];

        $document->showWatermarkImage = true;

        $document->WriteHTML(view('batch.batchheader', compact('candidate', 'position')));
        //$document->WriteHTML(view('batch.load', compact('candidate','position','pipline')));
        //$document->WriteHTML(view('batch.test_load', compact('candidate','position','pipline')));

        Storage::disk('public_uploads')->put($documentFileName, $document->Output($documentFileName, "S"));

        return Storage::disk('public_uploads')->download($documentFileName, 'Request', $header); //
    }

    public function pythonBatchHeader()
    {
        $candidate_id = 9;
        $position_id = 16;
        $pipline_id = 5;
        $candidate = Candidate::find($candidate_id);
        $position = Position::find($position_id);
        $pipline = Pipeline::find($pipline_id);

        $html = view('batch.final_pdf', compact('candidate', 'position', 'pipline'))->render();

        $apiEndpoint = 'https://happyhire.co.in/html_to_pdf/api/demo/';
        $data = [
            "html" => $html
        ];
        $jsonData = json_encode($data);
        $curl = curl_init($apiEndpoint);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($curl, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($jsonData)
        ]);
        $response = curl_exec($curl);
        $responseBodyData = json_decode($response, true);

        $documentFileName = "/batch_header_test/" . time() . ".pdf";
        Storage::disk('public_uploads')->put($documentFileName, file_get_contents($responseBodyData['pdf_file_path']));
        $header = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $documentFileName . '"'
        ];

        return Storage::disk('public_uploads')->download($documentFileName, 'Request', $header);
    }
}
