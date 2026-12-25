<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Jobs\SendEmailsJob;
use App\Jobs\Sendhappybirthday;
use App\Jobs\Sendhbd;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\Industry;
use App\Models\User;
use App\Models\Source;
use App\Models\Degree;
use App\Models\Language;
use App\Models\Candidate;
use App\Models\Country;
use App\Models\Cities;
use App\Models\State;
use App\Models\History;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Jobs\SendShortlistEmailjob;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\CandidateMail;
use App\Models\Hr;
use App\Jobs\CandidateMailJob;
use App\Models\Target;
use Mpdf\Output\Destination;
use Mpdf\Output\OutputInterface;
use DB;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf as Mpdf;
use Illuminate\Validation\Rule;
use App\Models\EmailAttachmentSyncRequest;
use App\Models\InterviewQuestions;

class CloneOldDataController extends Controller
{
    public function mergeOldHappiestData(){
        $perPage = 3000;
        $totalRecords = 47727;
        $pages = ceil($totalRecords / $perPage);
        \Log::info('Happiest:Total Pages- '.$pages);
        for ($page = 1; $page <= $pages; $page++) {
            \Log::info('Happiest: Page- '.$page);
            $candidates = DB::connection('old_happiest')
            ->table('registrations as REG')
            ->leftJoin('user_profile as UP','REG.id','=','UP.user_id')
            ->leftJoin('user_skill as US','REG.id','=','US.user_id')
            ->select(
                'REG.id','REG.register_from','REG.name','REG.contact','REG.email','REG.experience',
                'UP.current_comapny','UP.current_title','UP.current_location','UP.pref_location','UP.total_exp','UP.date_of_birth','UP.current_ctc','UP.expected_salary','UP.marital_status','UP.industry','UP.language','UP.gender',
                'US.skills'
                )
            ->where('REG.register_from','!=','saisun_hire')
            ->where('REG.id','>',183129)
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();
            if($count = count($candidates)){
                \Log::info('Happiest:Total Count- '.$count);
            } else {
                \Log::info('Happiest:No Record Found');
                return 0;
                break;
            }
            foreach($candidates as $candidate){
                try{
                    $checkExist = Candidate::where('email', $candidate->email)->first();
                    if(!empty($checkExist)){
                        \Log::error($candidate->id.'-'.' Happiest:Already Exist');
                        continue;
                    }
                    $newcandidate = new Candidate();
                    $newcandidate->name                       = $candidate->name;
                    $newcandidate->mobile                     = $candidate->contact;
                    $newcandidate->email                      = $candidate->email;
                    $newcandidate->experience                 = $this->getExperience($candidate->experience);
                    $newcandidate->current_company            = !empty($candidate->current_comapny) ? $this->validateOnlyAlphabet($candidate->current_comapny) : null;
                    $newcandidate->current_title              = !empty($candidate->current_title) ? $this->validateOnlyAlphabet($candidate->current_title) : null;
                    $newcandidate->total_experience           = $candidate->total_exp;
                    $newcandidate->date_of_birth              = !empty($candidate->date_of_birth) ? $this->validateDOB($candidate->date_of_birth) : null;
                    $newcandidate->current_salary             = is_numeric($candidate->current_ctc) ? $candidate->current_ctc : null;
                    $newcandidate->expected_salary            = is_numeric($candidate->expected_salary) ? $candidate->expected_salary : null;
                    $newcandidate->languages                  = $candidate->language;
                    $newcandidate->skills                     = !empty($candidate->skills) ? $this->validateProperString($candidate->skills) : null;
                    $newcandidate->software_category          = 'candidates-master';
                    $newcandidate->industry                   = !empty($candidate->industry) ? $this->validateIndustry($candidate->industry) : null;
                    $newcandidate->current_location           = !empty($candidate->current_location) ? $this->validateOnlyAlphabet($candidate->current_location) : null;
                    $newcandidate->preferred_location         = !empty($candidate->pref_location) ? $this->validateOnlyAlphabet($candidate->pref_location) : null;
                    $newcandidate->added_from                 = 'old_happiest';
                    $newcandidate->marital_status             = !empty($candidate->marital_status) ? strtolower($candidate->marital_status) : null;
                    $newcandidate->gender                     = !empty($candidate->gender) ? strtolower($candidate->gender) : null;
                    $newcandidate->save();
    
                } catch(\Exception $e){
                    \Log::error($candidate->id.'-'.$e->getMessage());
                }
            }
        }
    }

    public static function getExperience($value = null){
        if(is_numeric($value)){
            return ($value == 1) ? 'yes' : ($value == 0 ? 'no' : null);
        } else {
            if($value == 'yes' || $value == 'Yes' || $value == 'YES'){
                return 'yes';
            } else if($value == 'no' || $value == 'No' || $value == 'NO'){
                return 'no';
            } else {
                return null;
            }
        }
    }

    public static function validateOnlyAlphabet($value = null) {
        $pattern = '/^[A-Za-z]+$/';
        if (preg_match($pattern, $value)) {
            return $value;
        } else {
            return null;
        }
    }

    public static function validateDOB($value = null){
        if($value < '2018-01-01'){
            return date('Y-m-d',strtotime($value));
        } else {
            return null;
        }
    }

    public static function validateProperString($value = null){
        if(empty($value)){
            return $value;
        }
        // Remove special characters and replace them with commas
        $cleanedString = preg_replace('/[^a-zA-Z0-9, ]/', ',', $value);

        // Remove extra commas
        $cleanedString = preg_replace('/,+/', ',', $cleanedString);

        // Trim leading and trailing commas
        $cleanedString = trim($cleanedString, ',');

        return $cleanedString;
    }

    public static function validateIndustry($value = null){
        $industry = null;
        if(is_numeric($value)){
            $industry = Industry::where('id', $value)->value('industry_name');
        } else {
            $industry = Industry::where('industry_name', $value)->value('industry_name');
        }
        return $industry;
    }
}