<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CanadaJob;
use App\Models\JobGrin;
use Illuminate\Support\Facades\Response;

class CanadaJobController extends Controller
{
    public function sendToCanadaJob()
    {
        $jobs = CanadaJob::orderby('id', 'desc')->get();
        $xml = new \SimpleXMLElement('<jobs/>');

        foreach ($jobs as $job) {
            $jobNode = $xml->addChild('job');

            // Escaping the necessary fields to avoid special characters causing XML errors
            $jobNode->addChild('title', htmlspecialchars($job->jobtitle, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            $jobNode->addChild('description', htmlspecialchars(strip_tags($job->job_description), ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            $jobNode->addChild('url', htmlspecialchars(url($job->joburl), ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            $jobNode->addChild('city', htmlspecialchars($job->city, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            $jobNode->addChild('state', htmlspecialchars($job->state, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            $jobNode->addChild('country', htmlspecialchars($job->country, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            $jobNode->addChild('company', htmlspecialchars($job->employer, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            $jobNode->addChild('jobtype', htmlspecialchars($job->job_type, ENT_XML1 | ENT_QUOTES, 'UTF-8'));

            // Only add the 'category' field once with proper escaping
            $jobNode->addChild('category', htmlspecialchars($job->category, ENT_XML1 | ENT_QUOTES, 'UTF-8'));

            $jobNode->addChild('dateposted', htmlspecialchars($job->dateposted, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            $jobNode->addChild('education', htmlspecialchars($job->education, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            $jobNode->addChild('skills', htmlspecialchars($job->skills, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
        }

        return Response::make($xml->asXML(), 200)->header('Content-Type', 'application/xml');
    }

    public function canadaJobsFeed()
    {
        $jobs = CanadaJob::orderby('id', 'desc')->get();

        $xml = new \SimpleXMLElement('<jobs/>');

        foreach ($jobs as $job) {
            $jobNode = $xml->addChild('job');

            $jobNode->addChild('title', htmlspecialchars($job->jobtitle, ENT_XML1, 'UTF-8'));
            $jobNode->addChild('description', htmlspecialchars(strip_tags($job->job_description), ENT_XML1, 'UTF-8'));
            $jobNode->addChild('url', htmlspecialchars(url($job->joburl), ENT_XML1, 'UTF-8'));
            $jobNode->addChild('city', htmlspecialchars($job->city, ENT_XML1, 'UTF-8'));
            $jobNode->addChild('state', htmlspecialchars($job->state, ENT_XML1, 'UTF-8'));
            $jobNode->addChild('country', htmlspecialchars($job->country, ENT_XML1, 'UTF-8'));
            $jobNode->addChild('company', htmlspecialchars($job->employer, ENT_XML1, 'UTF-8'));
            $jobNode->addChild('jobtype', htmlspecialchars($job->job_type, ENT_XML1, 'UTF-8'));
            $jobNode->addChild('category', htmlspecialchars($job->category, ENT_XML1, 'UTF-8'));
            $jobNode->addChild('dateposted', htmlspecialchars($job->dateposted, ENT_XML1, 'UTF-8'));
            $jobNode->addChild('education', htmlspecialchars($job->education, ENT_XML1, 'UTF-8'));
            $jobNode->addChild('skills', htmlspecialchars($job->skills, ENT_XML1, 'UTF-8'));
        }

        return response($xml->asXML(), 200)->header('Content-Type', 'application/xml');
    }

   public function jobGrin()
    {
    $jobs = JobGrin::orderby('id', 'desc')->get();
    $xml = new \SimpleXMLElement('<jobs/>');

    foreach ($jobs as $job) {
        $jobNode = $xml->addChild('job');
        $jobNode->addChild('title', htmlspecialchars($job->jobtitle, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
        $jobNode->addChild('description', htmlspecialchars(strip_tags($job->job_description), ENT_XML1 | ENT_QUOTES, 'UTF-8'));
        $jobNode->addChild('url', htmlspecialchars(url($job->joburl), ENT_XML1 | ENT_QUOTES, 'UTF-8'));
        $jobNode->addChild('city', htmlspecialchars($job->city, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
        $jobNode->addChild('state', htmlspecialchars($job->state, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
        $jobNode->addChild('country', htmlspecialchars($job->country, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
        $jobNode->addChild('company', htmlspecialchars($job->employer, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
        $jobNode->addChild('jobtype', htmlspecialchars($job->job_type, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
        $jobNode->addChild('category', htmlspecialchars($job->category, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
        $jobNode->addChild('dateposted', htmlspecialchars($job->dateposted, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
        $jobNode->addChild('education', htmlspecialchars($job->education, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
        $jobNode->addChild('skills', htmlspecialchars($job->skills, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
    }

    return Response::make($xml->asXML(), 200)->header('Content-Type', 'application/xml');
    }

}
