<?php

use App\Models\Designation;
use App\Models\User;
use App\Utils\AppConstant;
use Carbon\Carbon;
use Hashids\Hashids;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\ClientAllotment;
use setasign\Fpdi\Fpdi;
use App\Models\Position;
use App\Models\Pipeline;
use App\Jobs\CandidateBatchHeader;
use App\Models\Candidate;
use App\Models\RelatedCandidateToken;
use App\Models\RelatedCandidateWatiReport;


function uploadImageWithBase64($fileName, $path = '')
{
    $name = "default.png";
    if ($fileName) {
        $time = time();
        //Base64 To Image Convert
        list($type, $image) = explode(';', $fileName);
        list(, $image) = explode(',', $image);
        $file = base64_decode($image);
        $name = $time . '.png';


        // $filePath = $path . '/' . $name;


        $filePath = $path . '/' . $name;
        $fullPath = base_path();
        $filePath = str_replace("src", $filePath, $fullPath);

        $img = Image::make($file);
        $img->resize(800, null, function ($constraint) {
            $constraint->aspectRatio();
        })->save($filePath);

        //detach method is the key! Hours to find it... :/

        // $resource = $img->stream()->detach();

        // $filePath = $path . '/' . $name;
        // Storage::disk('public_uploads')->put($filePath, $resource);



        //Thumb
        // $filePath = $path . '/thumb/' . $name;

        $filePath = $path . '/thumb/' . $name;
        $fullPath = base_path();
        $filePath = str_replace("src", $filePath, $fullPath);



        $img = Image::make($file);
        $img->resize(100, null, function ($constraint) {
            $constraint->aspectRatio();
        })->save($filePath);
        //detach method is the key! Hours to find it... :/

        // $resource = $img->stream()->detach();

        // $filePath = $path . '/thumb/' . $name;
        // Storage::disk('public_uploads')->put($filePath, $resource);
    }
    return $name;
}

function thumb($path)
{
    $array = explode('/', $path);
    $lastvalue = end($array);
    return $array[0] . '/thumb/' . end($array);
}

function getSuperParentDesignation($type)
{
    $designation = Designation::where('role', $type)->first();
    if ($designation->id >= 3) {
        $superParentDeignation = Designation::find($designation->id - 1);
        return $superParentDeignation->role;
    }
    return 0;
}

function getDesignationList($type)
{
    $designation = Designation::where('role', $type)->first();
    if ($designation->id <= 6) {
        $demotionFirstStep = Designation::find($designation->id + 1);
        return $demotionFirstStep->role;
    }
    return 0;
}

function getParent($user, $level)
{
    $user = User::find($user);
    if ($level == 1) {
        return $user->parent;
    }
    if ($level == 2) {
        return $user->parent->parent;
    }
    if ($level == 3) {
        return $user->parent->parent->parent;
    }
    if ($level == 4) {
        return $user->parent->parent->parent->parent;
    }
    if ($level == 5) {
        return $user->parent->parent->parent->parent->parent;
    }
    if ($level == 6) {
        return $user->parent->parent->parent->parent->parent->parent;
    }
}



function modDate($date, $format)
{
    return Carbon::parse($date)->format($format);
}

function encValue($value)
{
    $hashids = new Hashids('', 6);
    return $hashids->encode($value);
}

function decValue($value)
{
    $hashids = new Hashids('', 6);
    return $hashids->decode($value)[0];
}

function stagesArr()
{
    return [
        'sourcing',
        'telephonic',
        'f2f',
        'not_attend',
        'rejected',
        'hot',
        'hold',
        'selected',
        'backout',
        'offered',
        'joined',
    ];
}



function getAllParentRollWise()
{
    $user = User::find(Auth::user()->id);
    $descendantIds = $user->descendantIds();
    $descendantIds = [Auth::user()->id, ...$descendantIds];
    $allChilds = [];
    $roles = [
        'business_head' => 'Business Head',
        'general_manager' => 'General Manager',
        'senior_manager' => 'Senior Manager',
        'manager' => 'Manager',
        'assistant_manager' => 'Assistant Manager',
        // 'talent_acquisition'=>'Talent Acquisition'
    ];
    if (Auth::user()->role == 'talent_acquisition') {
        $roles = [
            'talent_acquisition' => 'Talent Acquisition'
        ];
    }
    foreach ($roles as $role => $role_name) {
        $users = User::whereIn('id', $descendantIds)->where('role', $role)->pluck('name', 'id')->toArray();
        if (!empty($users)) {
            $allChilds[$role_name] = $users;
        }
    }

    return $allChilds;
}

function getAllChildrenRollWise($id)
{
    $user = User::find($id);
    $descendantIds = $user->descendantIds();
    $allChilds = [];
    $roles = [
        'business_head' => 'Business Head',
        'general_manager' => 'General Manager',
        'senior_manager' => 'Senior Manager',
        'manager' => 'Manager',
        'assistant_manager' => 'Assistant Manager',
        'talent_acquisition' => 'Talent Acquisition'
    ];
    foreach ($roles as $role => $role_name) {
        $users = User::whereIn('id', $descendantIds)->where('role', $role)->pluck('name', 'id')->toArray();
        if (!empty($users)) {
            $allChilds[$role_name] = $users;
        }
    }
    return $allChilds;
}

function allRoles()
{
    return [
        'business_head' => 'Business Head',
        'general_manager' => 'General Manager',
        'senior_manager' => 'Senior Manager',
        'manager' => 'Manager',
        'assistant_manager' => 'Assistant Manager',
        'talent_acquisition' => 'Talent Acquisition',
        'social_media' => 'Social Media',
    ];
}

function monthsArray()
{
    return [
        '01' => 'Jan',
        '02' => 'Feb',
        '03' => 'Mar',
        '04' => 'Apr',
        '05' => 'May',
        '06' => 'Jun',
        '07' => 'Jul',
        '08' => 'Aug',
        '09' => 'Sep',
        '10' => 'Oct',
        '11' => 'Nov',
        '12' => 'Dec',
    ];
}

function getQuarterMonths($quarter)
{
    if ($quarter == 1) {
        $months = ['01' => 'JAN', '02' => 'FEB', '03' => 'MAR'];
    } elseif ($quarter == 2) {
        $months = ['04' => 'APR', '05' => 'MAY', '06' => 'JUN'];
    } elseif ($quarter == 3) {
        $months = ['07' => 'JUL', '08' => 'AUG', '09' => 'SEP'];
    } elseif ($quarter == 4) {
        $months = ['10' => 'OCT', '11' => 'NOV', '12' => 'DEC'];
    }
    return $months;
}

function levelArray($level)
{
    $array = [
        1 => "A",
        2 => "B",
        3 => "C",
        4 => "D",
        5 => "E",
        6 => "F",
        7 => "G",
        8 => "H",
        9 => "I",
        10 => "J",
        11 => "K",
        12 => "L",
        13 => "M",
        14 => "N",
        15 => "O",
        16 => "P",
        17 => "Q",
        18 => "R",
        19 => "S",
        20 => "T",
        21 => "U",
        22 => "V",
        23 => "W",
        24 => "X",
        25 => "Y",
        26 => "Z"
    ];
    return $array[$level];
}


function getRoleDisplay($role)
{
    $array = [
        'admin' => "Admin",
        'business_head' => "Business Head",
        'general_manager' => "General Manager",
        'senior_manager' => "Senior Manager",
        'manager' => "Manager",
        'assistant_manager' => "Assistant Manager",
        'talent_acquisition' => "Talent Acquisition",
        'social_media' => "Social Media"
    ];

    return $array[$role] ?? '';
}


function inc_format($num)
{
    $explrestunits = "";
    $num = abs((int) $num);
    if (strlen($num) > 3) {
        $lastthree = substr($num, strlen($num) - 3, strlen($num));
        $restunits = substr($num, 0, strlen($num) - 3); // extracts the last three digits
        $restunits = (strlen($restunits) % 2 == 1) ? "0" . $restunits : $restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.
        $expunit = str_split($restunits, 2);
        for ($i = 0; $i < sizeof($expunit); $i++) {
            // creates each of the 2's group and adds a comma to the end
            if ($i == 0) {
                $explrestunits .= (int) $expunit[$i] . ","; // if is first value , convert into integer
            } else {
                $explrestunits .= $expunit[$i] . ",";
            }
        }
        $thecash = $explrestunits . $lastthree;
    } else {
        $thecash = $num;
    }
    return $thecash; // writes the final format where $currency is the currency symbol.
}

function diffWithDate($date)
{
    $createdAt = Carbon::parse($date);
    $today = Carbon::now();
    $daysSinceCreation = $createdAt->diffInDays($today);
    if ($daysSinceCreation <= 1) {
        return 'Today';
    }
    return $daysSinceCreation . ' Days';
}

function getClientAllotedToNames($client_id, $childUsers)
{
    $alloted_to_names = ClientAllotment::join('users', 'client_allotment.alloted_to', "=", "users.id")
        ->whereIn('alloted_to', $childUsers)
        ->where('client_id', $client_id)
        ->pluck('users.name')
        ->toArray();
    return $alloted_to_names ?? [];
}

function getManagerAndSmList($software_category = null)
{
    if (empty($software_category)) {
        $software_category = Auth::user()->software_category;
    }
    $roles = [
        'senior_manager' => 'Senior Manager',
        'manager' => 'Manager',
    ];
    $allUsers = [];
    foreach ($roles as $role => $role_name) {
        $data = User::where('software_category', $software_category)->where('role', $role)->where('is_active', 1)->pluck('name', 'id')->toArray();
        if (!empty($data)) {
            $allUsers[$role_name] = $data;
        }
    }
    return $allUsers;
}

function onroleUser($id)
{
    $userList = [
        "1" => "admin@saisungroup.com",
        "2" => "bh1@white-force.com",
        "3" => "shiney@white-force.com",
        "4" => "franchiseadmin@white-force.com",
        "5" => "fgm1@white-force.com",
        "15" => "juhi@white-force.com",
        "16" => "shrutikaushik@white-force.com",
        "17" => "poonam.tiwari@saisungroup.org",
        "19" => "deepika@white-force.com",
        "21" => "anup@white-force.in",
        "22" => "ashishsharma@white-force.in",
        "24" => "mohit@white-force.com",
        "35" => "mili@saisungroup.com",
        "39" => "shristi@saisungroup.org",
        "10002" => "ashish@white-force.com",
        "10018" => "pooja@white-force.in",
        "10021" => "callaudit@white-force.com",
        "10026" => "franchisemasterwf@gmail.com",
        "10030" => "ilyas@white-force.com",
        "10032" => "priyanka.whiteforce@gmail.com",
        "10039" => "usadmin@white-force.com",
        "10042" => "jennifer@onlyitconsulting.com",
        "10043" => "aman@onlyitconsulting.com",
        "10044" => "manager@gmail.com",
        "10045" => "ashley@onlyitconsulting.com",
        "10046" => "tanish@white-force.in",
        "10065" => "saras.whiteforce@gmail.com",
        "10067" => "sagar.whiteforce@gmail.com",
        "10074" => "hr@white-force.in",
        "10075" => "khushi.jat@white-force.in",
        "10076" => "deepika2@white-force.com",
        "10077" => "priya@white-force.in",
        "10085" => "kritika.vishwakarma@white-force.in",
        "10086" => "harshal@white-force.in",
        "10094" => "himanshu.tamang@white-force.in",
        "10097" => "ritik.singh@white-force.in",
        "10098" => "renuka.rajak@white-force.in",
        "10103" => "harshaltrainee1@whiteforce.com",
        "10104" => "harshaltrainee2@whiteforce.com",
        "10105" => "harshaltrainee3@whiteforce.com",
        "10109" => "mili@white-force.com",
        "10110" => "madhavi@white-force.in",
        "10113" => "kishita.dubey@white-force.in",
        "10115" => "abhaykant.whiteforce@gmail.com",
        "10119" => "rahulk.kanojia@white-force.in",
        "10123" => "mushira@white-force.in",
        "10125" => "akansha.soni@white-force.in",
        "10129" => "govind.whiteforce@gmail.com",
        "10132" => "subham.whiteforce@gmail.com",
        "10143" => "mohit.yadav@white-force.in",
        "10144" => "juhiagrawalwhiteforce@gmail.com",
        "10145" => "ea.md@rajpal-group.com",
        "10148" => "deepika.trainee1@white-force",
        "10150" => "ganeshbahadur.thapa@white-force.in",
        "10151" => "aashi.chourasiya@white-force.in",
        "10153" => "mansi.mourya@white-force.in",
        "10154" => "mohit.trainee3@white-force.com",
        "10157" => "apeksha.peshwani@white-force.in",
        "10159" => "arya.badgaiyan@white-force.in",
        "10160" => "musarrat.jahan@white-force.in",
        "10163" => "tanishq.nikose@white-force.in",
        "10164" => "sreshthi.sunpal@white-force.in",
        "10165" => "vikas.whiteforce@gmail.com",
        "10166" => "mili@gmail",
        "10167" => "aman.whiteforce@gmail.com",
        "10168" => "utkarsh.satre@white-force.in",
        "10170" => "pushpraj.whiteforce@gmail.com",
        "10171" => "shikha.whiteforce@gmail.com",
        "10172" => "danish.ahmed@white-force.in",
        "10173" => "ziya.ansari@white-force.in",
        "10174" => "sm1@white-force.com",
        "10175" => "mgr1@white-force.com",
        "10176" => "asm1@white-force.com",
        "10177" => "assist@white-force.com",
        "10178" => "asm3@white-force.com",
        "10179" => "asm4@white-force.com",
        "10180" => "mgr2@white-force.com",
        "10182" => "asm5@white-force.com",
        "10183" => "asm6@white-force.com",
        "10184" => "asm7@white-force.com",
        "10185" => "asm8@white-force.com",
        "10187" => "asm9@white-force.com",
        "10188" => "asm10@white-force.com",
        "10190" => "dummy@franchise.com",
        "10191" => "simran.gyanani@white-force.in",
        "10192" => "shreya.dubey@white-force.in",
        "10195" => "gurpreet@white-force.in",
        "10196" => "aditya.thakur@white-force.in",
        "10197" => "sangeo.george@white-force.in",
        "10198" => "benedict.george@white-force.in",
        "10199" => "harleen.whiteforce@gmail.com",
        "10200" => "asmharshal@white-force.com",
        "10201" => "rahul.tiwari@white-force.in",
        "10202" => "manmeet.singh@white-force.in",
        "10203" => "shakil.whiteforce@gmail.com",
        "10205" => "abhilash.whiteforce@gmail.com",
        "10206" => "poonam.whiteforce1@gmail.com",
        "10207" => "prabha.whiteforce@gmail.com",
        "10208" => "yadava.whiteforce@gmail.com",
        "10209" => "blanck10203@white-force.com",
        "10210" => "ilyas.trainee2@white-force.com",
        "10211" => "anood.whiteforce@gmail.com",
        "10212" => "amit.whiteforce@gmail.com",
        "10213" => "shalini.whiteforce@gmail.com",
        "10214" => "parag.whiteforce@gmail.com",
        "10215" => "dummy.manager@franchise.com",
        "10216" => "priya.whiteforce1@gmail.com",
        "10217" => "kalpana.shukla@white-force.in",
        "10218" => "mohan.whiteforce@gmail.com",
        "10220" => "rohit.mishra@white-force.in",
        "10221" => "yash.whiteforce1@gmail.com",
        "10222" => "trainee@gmail.com",
        "10223" => "shivangini.rajak@white-force.in",
        "10224" => "blanck10190@white-force.com",
        "10225" => "dummy.1@gmail.com",
        "10226" => "dummy.2@gmail.com",
        "10227" => "dummy.3@gmail.com",
        "10228" => "ashish.trainee1@whiteforce",
        "10229" => "ashish.trainee2@whiteforce",
        "10230" => "surbhiwhiteforce@gmail.com",
        "10231" => "anushawhiteforce@gmail.com",
        "10232" => "mohit.trainee1@white-force.com",
        "10233" => "janvi.narang@white-force.in",
        "10234" => "ankita.patel@white-force.in",
        "10235" => "vishakha.butey@white-force.in",
        "10236" => "gurmeet.trainee1@gmail.com",
        "10237" => "gurmeet.trainee2@gmail.com",
        "10238" => "priteshwhiteforce@gmail.com",
        "10239" => "mayankwhiteforce@gmail.com",
        "10240" => "asm3.kalpana@white-force.com",
        "10241" => "pragati.chouhan@white-force.in",
        "10242" => "kalpana.trainee2@white-force.com",
        "10243" => "ilyas.trainee1@white-force.com",
        "10244" => "nishthajwhiteforce@gmail.com",
        "10245" => "shruti.trainee2@whiteforce.com"
    ];
    $useremail = !empty($userList[$id]) ? $userList[$id] : 'admin@white-force.com';
    return $useremail;
}

function offroleUser($id)
{
    $userList = [
        "1" => "admin@saisungroup.com",
        "10005" => "akash@white-force.com",
        "10007" => "diksha@white-force.com",
        "10010" => "yasmeen@white-force.in",
        "10011" => "poonam@white-force.in",
        "10012" => "himanshi@white-force.in",
        "10021" => "shristi@white-force.in",
        "10024" => "deepali@white-force.com",
        "10035" => "ranjeet@white-force.com",
        "10038" => "parul@white-force.in",
        "10040" => "shivani@white-force.in",
        "10042" => "callaudit@white-force.com",
        "10043" => "shivani.jyotiki@white-force.in",
        "10049" => "manager@gmail.com",
        "10051" => "gadesaw903@5ubo.com",
        "10053" => "kunal@white-force.in",
        "10054" => "shiney@white-force.com",
        "10055" => "kotexe8260@mnqlm.com",
        "10057" => "deepak@white-force.in",
        "10061" => "samit@white-force.in",
        "10064" => "aayushi.chandra@white-force.in",
        "10068" => "off.trainee1@white-force.com",
        "10069" => "off.trainee2@white-force.com",
        "10070" => "waseem@white-force.in",
        "10071" => "geeta.khatri@white-force.in",
        "10073" => "mili@white-force.com",
        "10074" => "pratibha.thakur@white-force.in",
        "10075" => "ankit.srivas@white-force.in",
        "10078" => "christopher.whiteforce@gmail.com",
        "10079" => "ranjeet.trainee2@whiteforce.com",
        "10080" => "samit.trainee1@whiteforce.com",
        "10082" => "shivani.samundre@white-force.in",
        "10085" => "amrit@white-force.in",
        "10086" => "siddharth.raghuwanshi@white-force.in",
        "10088" => "akash.trainee4@white-force.com",
        "10089" => "diksha.trainee2@white-force.com",
        "10090" => "pranav.singh@white-force.in",
        "10092" => "ankita.dubey@white-force.in",
        "10093" => "vishal.rajput@white-force.in",
        "10094" => "rajani.dahayat@white-force.in",
        "10096" => "monty.sahu@white-force.in",
        "10097" => "ankit.gadari@white-force.in",
        "10099" => "dummy@whiteforce.com",
        "10100" => "ishrat.fatima@white-force.in",
        "10101" => "nitesh.kushwaha@white-force.in",
        "10102" => "kanchan.tiwari@white-force.in",
        "10103" => "siddhi.tiwari@white-force.in",
        "10104" => "shweta.sahu@white-force.in",
        "10106" => "nikita.yadav@white-force.in",
        "10108" => "miliwhiteforce25@gmail.com",
        "10109" => "khushi88whiteforce@gmail.com",
        "10110" => "satyawati@white-force.in",
        "10111" => "apoorva.mishra@white-force.in",
        "10112" => "deepali.trainee3@white-force.com",
        "10113" => "abhijeetpatil613@gmail.com",
        "10114" => "ranjeet.trainee3@whiteforce.com",
        "10115" => "tabassum.whiteforce@gmail.com",
        "10116" => "simran.dsouza@white-force.in",
        "10117" => "amansahuwhiteforce@gmail.com",
        "10118" => "rishabhpardeshi1996@gmail.com",
        "10119" => "diksha.trainee1@white-force.com",
        "10120" => "diksha.trainee3@white-force.com"
    ];
    $useremail = !empty($userList[$id]) ? $userList[$id] : 'admin@white-force.com';
    return $useremail;
}


function CATEGORIES()
{
    return AppConstant::CATEGORIES;
}
function ONROLE_CATEGORY()
{
    return AppConstant::ONROLE_CATEGORY;
}
function OFFROLE_CATEGORY()
{
    return AppConstant::OFFROLE_CATEGORY;
}
function FRANCHISE_CATEGORY()
{
    return AppConstant::FRANCHISE_CATEGORY;
}

function sanitizeSpecialCharsTitle($string)
{
    if (empty($string))
        return '';
    // Replace all unicode dashes (em-dash —, en-dash –, figure dash, etc.) and punctuation with spaces
    $string = preg_replace('/[\x{2010}-\x{2015}\x{2212}]/u', ' ', $string);
    $string = str_ireplace(['\'', '"', ',', ';', '<', '>', '-', '.', '&', '|', '/', '_', '+', '\\', '—', '–', '’', '“', '”', '•', '·', ':'], ' ', $string);
    $string = preg_replace('/\s+/', ' ', $string);
    return trim($string);
}
function changeStringToArray($string)
{
    return explode(' ', str_ireplace(['\'', '"', ',', ';', '<', '>', '-', '.', '&', '|'], ' ', $string));
    $clean = sanitizeSpecialCharsTitle($string);
    return array_values(array_filter(explode(' ', $clean)));
}

function convertPdfVersion_old($inputfile)
{
    $convertedPDFPath = '';
    try {
        $pdfVersion = getPDFVersion($inputfile);
        if ($pdfVersion > 1.4) {
            $convertedPDFPath = storage_path('app/converted_new.pdf');
            $s3FilePath = 'candidate_resume/' . time() . '-converted_new.pdf';
            $command = "gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dNOPAUSE -dBATCH -sOutputFile=" . escapeshellarg($convertedPDFPath) . " " . escapeshellarg($inputfile);
            $result = exec($command, $output, $returnCode);
        }
        return $convertedPDFPath;
    } catch (\Exception $e) {
        return $convertedPDFPath;
    }
}

if (!function_exists('convertPdfVersion')) {
    function convertPdfVersion($inputPath)
    {
        if (empty($inputPath) || !file_exists($inputPath)) {
            return null;
        }

        $gs = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN'
            ? env('GHOSTSCRIPT_PATH', 'gswin64c')
            : env('GHOSTSCRIPT_PATH', 'gs');

        $outputPath = storage_path('app/converted_' . uniqid() . '_' . rand(1000, 9999) . '.pdf');

        $cmd = escapeshellarg($gs)
            . ' -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dNOPAUSE -dQUIET -dBATCH'
            . ' -sOutputFile=' . escapeshellarg($outputPath)
            . ' ' . escapeshellarg($inputPath) . ' 2>&1';

        exec($cmd, $output, $returnCode);

        if ($returnCode !== 0 || !file_exists($outputPath) || filesize($outputPath) === 0) {
            \Log::warning('convertPdfVersion failed', ['cmd' => $cmd, 'code' => $returnCode, 'output' => $output]);
            if (file_exists($outputPath)) {
                @unlink($outputPath);
            }
            return null;
        }

        return $outputPath;
    }
}

function getPDFVersion(string $inputFile): float
{
    try {
        $handle = fopen($inputFile, 'rb');
        $firstLine = fgets($handle);
        fclose($handle);
        // Extract the PDF version from the first line
        preg_match('/\d+\.\d+/', $firstLine, $matches);

        return isset($matches[0]) ? (float) $matches[0] : 0.0;
    } catch (\Exception $e) {
        return 0.0;
    }
}

function clientNameFixer()
{
    $positions = Position::get();
    foreach ($positions as $position) {
        $position->clientname = $position->findClientGet->name ?? 'Not Mentioned';
        $position->save();
    }
    return 'done';
}

function updateBatchHeader($old_data, $changed_data)
{
    try {
        $will_batch_header_chnage = false;
        if (
            $old_data->name != $changed_data->name ||
            $old_data->languages != $changed_data->languages ||
            $old_data->gender != $changed_data->gender ||
            $old_data->current_company != $changed_data->company_name ||
            $old_data->current_title != $changed_data->designation ||
            $old_data->current_salary != $changed_data->current_salary ||
            $old_data->expected_salary != $changed_data->expected_salary ||
            $old_data->total_experience != $changed_data->total_experience ||
            $old_data->notice_period != $changed_data->notice_period ||
            $old_data->highest_qualification != $changed_data->education_name ||
            $old_data->highest_qualification_year != $changed_data->education_year ||
            $old_data->current_location != $changed_data->current_location ||
            $old_data->date_of_birth != $changed_data->date_of_birth ||
            (!empty($changed_data->resume) && $old_data->resume_file != $changed_data->resume)
        ) {
            $will_batch_header_chnage = true;
        }
        if (!empty($will_batch_header_chnage)) {
            $pipelines = Pipeline::where('candidate_id', $old_data->id)->select('id', 'position_id', 'candidate_id', 'batch_header_file', 'batch_header_date')->get();
            foreach ($pipelines as $pipeline) {
                if (!empty($pipeline->batch_header_file)) {
                    Storage::disk('s3')->delete('candidate_batch_header/' . $pipeline->batch_header_file);
                }
                $pipeline->batch_header_file = null;
                $pipeline->batch_header_date = null;
                $pipeline->save();
                CandidateBatchHeader::dispatch($pipeline->id, $pipeline->position_id, $pipeline->candidate_id);
            }
        }
    } catch (\Exception $e) {
    }
}

function getDispatchTime()
{
    $current_time = date('H:i:s');
    // if($current_time > '08:00:00' && $current_time < '13:59:59'){
    //     $dispach_time = Carbon::today()->setTime(14, 0, 0);
    // } elseif($current_time >= '14:00:00' && $current_time < '20:59:59'){
    //     $dispach_time = Carbon::today()->setTime(21, 0, 0);
    // } else {
    //     $dispach_time = now()->addMinutes(10);
    // }
    $dispach_time = Carbon::today()->setTime(21, 0, 0);
    return $dispach_time;
}

function logo()
{
    $logos = [
        "shine" => url('logo/shine.png'),
        "clickindia" => url('images/jobpostingportal/clickIndia.png'),
        "linkedin" => url('logo/Linkedin1.png'),
        "monster" => url('images/jobpostingportal/monster.png'),
        "jobIsJob" => url('logo/jobisjob.png'),
        "careerJet" => url('images/jobpostingportal/careerjet.png'),
        "post_job_free" => url('images/jobpostingportal/postJobFree.png'),
        "jora" => url('logo/jora.png'),
        "naukri" => url('logo/Naukri.com.png'),
        "indeed" => url('images/jobpostingportal/Indeed-logo.png'),
        "jooble" => url('logo/Jooble1.png'),
        "timesjob" => url('images/jobpostingportal/TimesJobs-logo.png'),
        "facebook" => url('logo/facebook.png'),
        "whatsjob india" => url('logo/whatjobs.png'),
        "Drjobs india" => url('logo/DrJob.png'),
        "Adzuna india" => url('images/jobpostingportal/Adzuna_Logo.png'),
        "Linkedin Ats" => url('logo/Linkedin1.png'),
        "Jobsora" => url('logo/jobsora.png'),
        "learn4good" => url('logo/learn4good.jpg'),
        "jobgrin" => url('logo/jobgrin.png'),
        "careerbliss" => url('logo/careerbliss.png'),
        "indiajob" => url('logo/theIndiaJobs.png'),
        "jobrapido" => url('logo/jobrapido.png'),
        "google" => url('logo/google_happiest.png'),
        "my_job_helper" => url('logo/MyJobHelper.png'),
        "job_vertise" => url('logo/jobvertise.webp'),
        "Cv Library" => url('logo/CVLibrary.png'),
        "adzuna usa" => url('images/jobpostingportal/Adzuna_Logo.png'),
        "whatsjob USA" => url('logo/whatjobs.png'),
        "Times Ascent USA" => url('logo/TimeAscent.png'),
        "Tanqeeb UAE" => url('logo/tanqeeb.png'),
        "ziprecruiter" => url('logo/ziprecruiter.png'),
        "eluta" => url('logo/eluta.png'),
        "jobisite" => url('logo/jobisite.jpg'),
        "jobswype" => url('logo/jobswype.png'),
        "workcircle" => url('logo/workcircle.png'),
        "juju" => url('logo/juju.jpg'),
        "econ" => url('logo/econ.png'),
        "cari" => url('logo/cari.png'),
        "bebee" => url('logo/bebee.jpg'),
        "jobinventory" => url('logo/jobinventory.png'),
        "talent" => url('logo/talent.png'),
        "reed" => url('logo/reed.png'),
        "whiteforce-google" => url('logo/google_whiteforce.png'),
        "easyhire" => url('logo/easyhire.png'),
        "builtin" => url('logo/builtin.jpg'),
        "jazzhr" => url('logo/jazzhr.jpg'),
        "jobvertise" => url('logo/jobvertise.jpg'),
        "sercanto" => url('logo/sercanto.png'),
        "whiteforce" => url('logo/whiteforce.png'),
        "happiest" => url('logo/HappiestResume.png'),
    ];
    return $logos;
}

function calculateCandidateDataPercentage($candidate_id)
{
    $candidate = \App\Models\Candidate::find($candidate_id);
    if (!$candidate) return 0;

    $parsed = [];
    if (!empty($candidate->resume_parser_json)) {
        if (is_array($candidate->resume_parser_json)) {
            $parsed = $candidate->resume_parser_json;
        } elseif (is_string($candidate->resume_parser_json)) {
            $parsed = json_decode($candidate->resume_parser_json, true) ?: [];
        }
    }

    // 1. If explicit accuracy is present in parsed JSON
    if (!empty($parsed['accuracy'])) {
        $rawAcc = preg_replace('/[^0-9]/', '', (string)$parsed['accuracy']);
        if (!empty($rawAcc)) {
            return (int) $rawAcc;
        }
    }

    $expList = [];
    if (!empty($parsed['experience_details']) && is_array($parsed['experience_details'])) $expList = array_merge($expList, $parsed['experience_details']);
    if (!empty($parsed['experiences']) && is_array($parsed['experiences'])) $expList = array_merge($expList, $parsed['experiences']);
    if (!empty($parsed['experience']) && is_array($parsed['experience'])) $expList = array_merge($expList, $parsed['experience']);
    if (!empty($parsed['internships']) && is_array($parsed['internships'])) $expList = array_merge($expList, $parsed['internships']);

    $eduList = [];
    if (!empty($parsed['education']) && is_array($parsed['education'])) $eduList = array_merge($eduList, $parsed['education']);
    if (!empty($parsed['educations']) && is_array($parsed['educations'])) $eduList = array_merge($eduList, $parsed['educations']);

    // 2. Comprehensive multi-field evaluation combining SQL columns + resume_parser_json
    $checks = [
        'name' => !empty($candidate->name) || !empty($parsed['full_name']) || !empty($parsed['name']),
        'mobile' => !empty($candidate->mobile) || !empty($parsed['contact']) || !empty($parsed['mobile']) || !empty($parsed['phone']),
        'email' => !empty($candidate->email) || !empty($parsed['email']),
        'skills' => !empty($candidate->skills) || !empty($parsed['skills']),
        'experience' => !empty($candidate->total_experience) || !empty($parsed['experience']) || !empty($parsed['total_experience']) || !empty($expList),
        'education' => !empty($candidate->highest_qualification) || !empty($eduList),
        'location' => !empty($candidate->address) || !empty($candidate->current_location) || !empty($parsed['location']) || !empty($parsed['current_location']) || !empty($parsed['preferred_location']),
        'designation_company' => !empty($candidate->current_company) || !empty($candidate->current_title) || !empty($parsed['current_company']) || !empty($parsed['current_designation']) || (!empty($expList) && (!empty($expList[0]['company']) || !empty($expList[0]['company_name']) || !empty($expList[0]['title']) || !empty($expList[0]['role']))),
        'dob_gender' => !empty($candidate->dob) || !empty($candidate->gender) || !empty($parsed['date_of_birth']) || !empty($parsed['gender']) || !empty($parsed['dob']),
        'languages' => !empty($candidate->languages) || !empty($parsed['languages']),
        'resume_file' => !empty($candidate->resume_file),
    ];

    $total = count($checks);
    $filled = count(array_filter($checks));
    $percentage = (int) round(($filled / $total) * 100);
    return $percentage;
}

function total_portal()
{
    return 51;
}

function sendWhatsappInterviewMessage($data)
{
    try {
        $candidate = Candidate::find($data->candidate_id);
        $user = User::find($data->created_by);
        $position = Position::find($data->position_id);
        if (!$candidate) {
            return [
                'status' => false,
                'message' => 'Candidate not found',
            ];
        }
        if (empty($candidate->mobile)) {
            return [
                'status' => false,
                'message' => 'Candidate mobile number not found',
            ];
        }
        $accessToken = 'EAAMBTEQ7FrwBRpKZC4t91hmhTHUACCZBZCkkcuI6fDxZCVUj3opouvMgjCQy8Dhfq92PfnHWtQpAq6lJ0ePOH41eBUfKU0ZBS4FwaLuHnK2SP2zifdauVHWVZCHm7JdZAfwiCGupH7WRko6cQ7wSayi7pZC4lWVDZCzf7LryO2c8Ogz31IqtEmH1ZBdkR7FC0g';
        $phoneNumberId = '1074482565758550';
        $whatsappNumber = '91' . preg_replace('/[^0-9]/', '', $candidate->mobile);

        $postData = [
            'messaging_product' => 'whatsapp',
            'to' => $whatsappNumber,
            'type' => 'template',
            'template' => [
                'name' => 'interview_schedule',
                'language' => [
                    'code' => 'en',
                ],
                'components' => [
                    [
                        'type' => 'header',
                        'parameters' => [
                            [
                                'type' => 'image',
                                'image' => [
                                    'link' => 'https://wfadmanager.astro-buddy.in/api/media/93d565e9-44aa-44fa-baf6-3b65255d0321/preview',
                                ],
                            ],
                        ],
                    ],
                    [
                        'type' => 'body',
                        'parameters' => [
                            [
                                'type' => 'text',
                                'parameter_name' => 'name',
                                'text' => trim($candidate->name ?? '') ?: 'Candidate',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => 'job_title',
                                'text' => trim($position->position_name ?? '') ?: 'Not Available',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => 'date',
                                'text' => $data->interview_date
                                    ? Carbon::parse($data->interview_date)->format('d-m-Y')
                                    : 'Not Scheduled',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => 'time',
                                'text' => (trim($data->interview_time_from ?? '') || trim($data->interview_time_to ?? ''))
                                    ? (($data->interview_time_from ?? '') . ' - ' . ($data->interview_time_to ?? ''))
                                    : 'Not Scheduled',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => 'location',
                                'text' => trim($data->interview_venue ?? '') ?: 'Not Available',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => 'source',
                                'text' => trim($user->name ?? '') ?: 'HR Recruiter',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => 'mobile',
                                'text' => trim($user->contact ?? '') ?: 'Not Available',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => 'link',
                                'text' => 'https://www.white-force.com/jobs/interview-question-answer/' . ($data->position_id ?? 'N/A'),
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://graph.facebook.com/v25.0/{$phoneNumberId}/messages",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($postData),
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer {$accessToken}",
                'Content-Type: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        $error = curl_error($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        if ($error) {
            return [
                'status' => false,
                'message' => $error,
            ];
        }

        $responseData = json_decode($response, true);

        if ($httpCode >= 200 && $httpCode < 300) {
            $msgId = isset($responseData['messages'][0]['id']) ? $responseData['messages'][0]['id'] : '';
            if ($msgId) {
                trackWhatsappMessage([
                    'phone_number_id' => $phoneNumberId,
                    'recipient_number' => preg_replace('/[^0-9]/', '', $whatsappNumber),
                    'message_id' => $msgId,
                    'template_name' => 'interview_schedule',
                    'source_user_id' => (string) ($data->created_by ?? ''),
                    'source_user_name' => $user->name ?? '',
                    'source_reference_id' => (string) ($data->candidate_id ?? ''),
                    'template_language' => 'en',
                    'template_params' => [
                        'name' => $candidate->name ?? '',
                        'job_title' => trim($candidate->current_title ?? '') ?: 'Not Available',
                        'date' => $data->interview_date ? Carbon::parse($data->interview_date)->format('d-m-Y') : '',
                        'time' => ($data->interview_time_from ?? '') . ' - ' . ($data->interview_time_to ?? ''),
                        'location' => $data->interview_venue ?? '',
                        'source' => $user->name ?? '',
                        'mobile' => $user->contact ?? '',
                        'link' => 'https://www.white-force.com/jobs/interview-question-answer/' . ($data->position_id ?? ''),
                    ],
                    'meta_response' => $responseData,
                ]);
            }

            return [
                'status' => true,
                'message' => 'WhatsApp message sent successfully',
                'response' => $responseData,
            ];
        }

        return [
            'status' => false,
            'message' => 'WhatsApp API Error',
            'response' => $responseData,
        ];
    } catch (\Exception $e) {

        return [
            'status' => false,
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
        ];
    }
}

function sendWhatsappMessageNotAttend($data, $candidateId, $senderUserId = null)
{
    $version = 'v25.0';
    $phoneId = '1074482565758550';
    $token = 'EAAMBTEQ7FrwBRpKZC4t91hmhTHUACCZBZCkkcuI6fDxZCVUj3opouvMgjCQy8Dhfq92PfnHWtQpAq6lJ0ePOH41eBUfKU0ZBS4FwaLuHnK2SP2zifdauVHWVZCHm7JdZAfwiCGupH7WRko6cQ7wSayi7pZC4lWVDZCzf7LryO2c8Ogz31IqtEmH1ZBdkR7FC0g';

    $mobileNo = preg_replace('/\D/', '', $data['candidate_mobile']);

    if (strlen($mobileNo) > 10 && substr($mobileNo, 0, 2) === '91') {
        $mobileNo = substr($mobileNo, -10);
    }

    $dateText = '';

    if (! empty($data['date']) && strtotime($data['date']) !== false) {
        $dateText = Carbon::parse($data['date'])->format('d/m/Y');
    } else {
        $dateText = $data['date'] ?? '';
    }

    $response = \Illuminate\Support\Facades\Http::withToken($token)
        ->post("https://graph.facebook.com/{$version}/{$phoneId}/messages", [
            'messaging_product' => 'whatsapp',
            'to' => $mobileNo,
            'type' => 'template',
            'template' => [
                'name' => 'not_atended_candidate',
                'language' => ['code' => 'en_US'],
                'components' => [
                    [
                        'type' => 'header',
                        'parameters' => [
                            [
                                'type' => 'image',
                                'image' => [
                                    'link' => 'https://wfadmanager.astro-buddy.in/api/media/83bbc263-0296-4a51-b595-a27bb8a4889f/preview'
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'body',
                        'parameters' => [
                            [
                                'type' => 'text',
                                'parameter_name' => '1',
                                'text' => trim($data['candidate_name'] ?? '') ?: 'Candidate',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => '2',
                                'text' => trim($data['job_title'] ?? '') ?: 'Not Available',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => '3',
                                'text' => trim($dateText ?? '') ?: 'Not Scheduled',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => '4',
                                'text' => trim($data['contact_person'] ?? '') ?: 'HR Recruiter',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => '5',
                                'text' => trim($data['phone'] ?? '') ?: 'Not Available',
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    $isSuccess = $response->successful();
    $message = json_encode($response->json());

    if ($isSuccess) {
        $responseData = $response->json();
        $msgId = isset($responseData['messages'][0]['id']) ? $responseData['messages'][0]['id'] : '';
        if ($msgId) {
            $recipientNumber = preg_replace('/\D/', '', $mobileNo);
            if (strlen($recipientNumber) === 10) {
                $recipientNumber = '91' . $recipientNumber;
            }
            $effectiveUserId = $senderUserId ?: (Auth::id() ?: ($data['user_id'] ?? 1));
            $effectiveUserName = Auth::user() ? Auth::user()->name : ($data['contact_person'] ?? 'White Force HR');

            trackWhatsappMessage([
                'phone_number_id' => '1074482565758550',
                'recipient_number' => $recipientNumber,
                'message_id' => $msgId,
                'template_name' => 'not_atended_candidate',
                'source_user_id' => (string)$effectiveUserId,
                'source_user_name' => $effectiveUserName,
                'source_reference_id' => (string)$candidateId,
                'template_language' => 'en_US',
                'template_params' => [
                    '1' => $data['candidate_name'] ?? '',
                    '2' => $data['job_title'] ?? '',
                    '3' => $dateText ?? '',
                    '4' => $data['contact_person'] ?? '',
                    '5' => $data['phone'] ?? '',
                ],
                'meta_response' => $responseData
            ]);
        }
    }

    $effectiveUserId = $senderUserId ?: (Auth::id() ?: ($data['user_id'] ?? 1));
    $res = new \App\Models\Jobalertreport();
    $res->name = $data['candidate_name'];
    $res->mobile = $data['candidate_mobile'];
    $res->candidate_id = $candidateId;
    $res->message_response = json_encode($response->json()) ?? $response->body();
    $res->created_by = $effectiveUserId;
    $res->message_type = 'not_attend_candidate';
    $res->save();

    return [
        'success' => $response->successful(),
        'response' => $response->json(),
    ];
}

function sendWhatsappCallingMessage($data)
{
    $candidateName = $data['name'];
    $candidateContact = $data['contact'];
    $company = $data['company'];
    $position = $data['position'];

    $user = User::where('id', Auth::user()->id)->first();

    $mobileNo = $candidateContact;

    //   $mobileNo = '7000545273';

    $postData = [
        "template_name" => "shortlisted_candidate",
        "broadcast_name" => "interview_2025",
        "parameters" => [
            ["name" => "candidate_name", "value" => $candidateName ?? 'Sir/Madam'],
            ["name" => "position_name", "value" => $position ?? 'Not Found'],
            ["name" => "recruiter_name", "value" => $user->name ?? 'Shanky'],
            ["name" => "recruiter_number", "value" => $user->contact ?? '9898989890']
        ]
    ];

    $authToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJhZjRiODYyMi1mYTlhLTQ5ZTEtOTBhMy1lNmYyMGM4YTVhNDEiLCJ1bmlxdWVfbmFtZSI6InN1cHBvcnRAYXN0cm8tYnVkZHkuY29tIiwibmFtZWlkIjoic3VwcG9ydEBhc3Ryby1idWRkeS5jb20iLCJlbWFpbCI6InN1cHBvcnRAYXN0cm8tYnVkZHkuY29tIiwiYXV0aF90aW1lIjoiMDUvMDUvMjAyNSAxMjo1MTozNyIsInRlbmFudF9pZCI6IjQzMzk1OCIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.Nji5FGoql7CeQICd5ZSLzgougafxuMr44iKicEqZNuk';

    if (!$authToken) {
        return response()->json(['status' => 'error', 'message' => 'API key missing'], 500);
    }

    $whatsappNumber = '91' . $mobileNo;

    $apiUrl = "https://live-mt-server.wati.io/433958/api/v2/sendTemplateMessage?whatsappNumber={$whatsappNumber}";

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $apiUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30, // Set timeout to avoid infinite waits
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($postData), // Encode JSON properly
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer $authToken",
            'Content-Type: application/json'
        ],
    ]);

    $response = curl_exec($curl);
    $error = curl_error($curl);
    curl_close($curl);

    if ($error) {
        return response()->json(['status' => 'error', 'message' => $error], 500);
    }

    $decodedResponse = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return response()->json(['status' => 'error', 'message' => 'Invalid JSON response'], 500);
    }

    return response()->json($decodedResponse);
}

if (!function_exists('checkNsdcUserDailyWhatsappLimit')) {
    function checkNsdcUserDailyWhatsappLimit($userId = null, $maxLimit = 250)
    {
        $userId = $userId ?: (auth()->check() ? auth()->id() : 0);
        if (!$userId) {
            return true;
        }
        $today = date('Y-m-d');
        $sentToday = 0;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('nsdc_sms_reports')) {
                $sentToday += \App\Models\NsdcSmsReport::where('created_by', $userId)
                    ->whereDate('created_at', $today)
                    ->count();
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('whatsapp_message_logs')) {
                $logCount = \DB::table('whatsapp_message_logs')
                    ->where('source_user_id', (string) $userId)
                    ->whereIn('template_name', ['clone_nsdc_1', 'nsdc_2027'])
                    ->whereDate('created_at', $today)
                    ->count();
                $sentToday = max($sentToday, $logCount);
            }
        } catch (\Exception $e) {
            \Log::error('Check NSDC daily limit error: ' . $e->getMessage());
        }
        return $sentToday < $maxLimit;
    }
}


function sendWhatsappNscdMessage($data)
{
    if (is_object($data)) {
        $data = (array) $data;
    }

    $currentUserId = auth()->check() ? auth()->id() : ($data['user_id'] ?? 0);
    if ($currentUserId && !checkNsdcUserDailyWhatsappLimit($currentUserId, 250)) {
        return [
            'status' => false,
            'message' => 'Daily WhatsApp limit of 250 messages per user reached for NSDC templates (clone_nsdc_1 / nsdc_2027).',
        ];
    }
    $accessToken = 'EAAMBTEQ7FrwBRpKZC4t91hmhTHUACCZBZCkkcuI6fDxZCVUj3opouvMgjCQy8Dhfq92PfnHWtQpAq6lJ0ePOH41eBUfKU0ZBS4FwaLuHnK2SP2zifdauVHWVZCHm7JdZAfwiCGupH7WRko6cQ7wSayi7pZC4lWVDZCzf7LryO2c8Ogz31IqtEmH1ZBdkR7FC0g';
    $phoneNumberId = '1074482565758550';

    $postData = [
        "messaging_product" => "whatsapp",
        "to"                => "91" . preg_replace('/[^0-9]/', '', $data['whatsappNumber']),
        "type"              => "template",
        "template"          => [
            "name"       => "clone_nsdc_1",
            "language"   => ["code" => "en"],
            "components" => [
                [
                    "type"       => "body",
                    "parameters" => [
                        ["type" => "text", "text" => trim($data['name'] ?? '') ?: 'Candidate'],
                        ["type" => "text", "text" => "Want to switch to HR?"],
                        ["type" => "text", "text" => date('d M Y')],
                        ["type" => "text", "text" => "Join our AI HR Generalist program to learn HR From scratch,"],
                        ["type" => "text", "text" => "gain industry exposure,and build future-ready"],
                        ["type" => "text", "text" => "skills in AI-based recruitment and hiring."],
                        ["type" => "text", "text" => "Career Growth Manager:Nidhi Shukla"],
                        ["type" => "text", "text" => "Contact- " . (Auth::user()->contact ?? 'N/A')],
                        ["type" => "text", "text" => "Email- " . (Auth::user()->email)],
                        ["type" => "text", "text" => "Team White Force"],
                    ]
                ]
            ]
        ]
    ];

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => "https://graph.facebook.com/v25.0/{$phoneNumberId}/messages",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($postData),
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer {$accessToken}",
            "Content-Type: application/json"
        ],
        CURLOPT_TIMEOUT => 30,
    ]);

    $response = curl_exec($curl);
    $error = curl_error($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($error) {
        return [
            'status' => false,
            'message' => $error
        ];
    }

    $isSuccess = ($httpCode >= 200 && $httpCode < 300);
    $responseData = json_decode($response, true);

    if ($isSuccess) {
        $msgId = isset($responseData['messages'][0]['id']) ? $responseData['messages'][0]['id'] : '';
        if ($msgId) {
            trackWhatsappMessage([
                'phone_number_id' => $phoneNumberId,
                'recipient_number' => preg_replace('/[^0-9]/', '', '91' . $data['whatsappNumber']),
                'message_id' => $msgId,
                'template_name' => 'clone_nsdc_1',
                'source_user_id' => (string)(auth()->check() ? auth()->id() : ''),
                'source_user_name' => auth()->check() ? auth()->user()->name : '',
                'source_reference_id' => (string)($data['candidate_id'] ?? ''),
                'template_language' => 'en',
                'template_params' => [
                    'name' => $data['name'] ?? '',
                    'p1' => "Want to switch to HR but confused where to start?",
                    'date' => date('d M Y'),
                    'p2' => "Stop wasting time scrolling job portals without direction.",
                    'p3' => "You don't lack potential, you just need the right guidance. HR Generalist Program will help you grow your career. Learn HR from scratch, gain real industry exposure, build confidence for job roles, and start your career with clarity.",
                    'p4' => "AI is transforming HR. White Force, in collaboration with NSDC, offers AI HR Training to help professionals build future-ready skills. Learn to screen resumes faster, automate interview scheduling, improve productivity, and make smarter hiring decisions. Join White Force today with NSDC Certified AI HR Training.",
                    'contact' => auth()->user()->contact ?? 'N/A',
                    'email_link' => (auth()->user()->email ?? 'N/A'),
                    'team' => "Team White Force"
                ],
                'meta_response' => $responseData
            ]);
        }
    }

    return [
        'status' => $isSuccess,
        'response' => $responseData
    ];
}
function sendWhatsappNscdMessage1($data)
{
    if (is_object($data)) {
        $data = (array) $data;
    }

    $currentUserId = auth()->check() ? auth()->id() : ($data['user_id'] ?? 0);
    if ($currentUserId && !checkNsdcUserDailyWhatsappLimit($currentUserId, 250)) {
        return [
            'status' => false,
            'message' => 'Daily WhatsApp limit of 250 messages per user reached for NSDC templates (clone_nsdc_1 / nsdc_2027).',
        ];
    }
    $accessToken = 'EAAMBTEQ7FrwBRpKZC4t91hmhTHUACCZBZCkkcuI6fDxZCVUj3opouvMgjCQy8Dhfq92PfnHWtQpAq6lJ0ePOH41eBUfKU0ZBS4FwaLuHnK2SP2zifdauVHWVZCHm7JdZAfwiCGupH7WRko6cQ7wSayi7pZC4lWVDZCzf7LryO2c8Ogz31IqtEmH1ZBdkR7FC0g';
    $phoneNumberId = '1074482565758550';



    $postData = [
        "messaging_product" => "whatsapp",
        "to" => '91' . $data['whatsappNumber'],
        "type" => "template",
        "template" => [
            "name" => "nsdc_2027",
            "language" => [
                "code" => "en"
            ],
            "components" => [
                [
                    "type" => "body",
                    "parameters" => [
                        [
                            "type" => "text",
                            "parameter_name" => "name",
                            "text" => trim($data['name'] ?? '') ?: 'Candidate'
                        ],
                        [
                            "type" => "text",
                            "parameter_name" => "phone",
                            "text" => trim($data['contact'] ?? '') ?: 'Not Available'
                        ]
                    ]
                ]
            ]
        ]
    ];

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => "https://graph.facebook.com/v25.0/{$phoneNumberId}/messages",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($postData),
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer {$accessToken}",
            "Content-Type: application/json"
        ],
    ]);

    $response = curl_exec($curl);
    $error = curl_error($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($error) {
        return [
            'status' => false,
            'message' => $error
        ];
    }

    $responseData = json_decode($response, true);

    if ($httpCode >= 200 && $httpCode < 300) {
        $msgId = isset($responseData['messages'][0]['id']) ? $responseData['messages'][0]['id'] : '';
        if ($msgId) {
            trackWhatsappMessage([
                'phone_number_id' => $phoneNumberId,
                'recipient_number' => preg_replace('/[^0-9]/', '', '91' . $data['whatsappNumber']),
                'message_id' => $msgId,
                'template_name' => 'nsdc_2027',
                'source_user_id' => (string)(auth()->check() ? auth()->id() : ''),
                'source_user_name' => auth()->check() ? auth()->user()->name : '',
                'source_reference_id' => (string)($data['candidate_id'] ?? ''),
                'template_language' => 'en',
                'template_params' => [
                    'name' => $data['name'] ?? '',
                    'phone' => $data['contact'] ?? ''
                ],
                'meta_response' => $responseData
            ]);
        }
    }

    return $responseData;
}

function sendWhatsappRelatedCandidates($data)
{

    if (is_object($data)) {
        $data = (array) $data;
    }

    $whatsappNumber = '91' . $data['candidate_mobile'];

    $postData = [
        "template_name" => "related_candidate_4",
        "broadcast_name" => "related_candidate_4",
        "parameters" => [
            ["name" => "name", "value" => $data['candidate_name']],
            ["name" => "job_title", "value" => $data['position_name']],
            ["name" => "phone", "value" => $data['person_contact']]
        ]
    ];



    $authToken   = config('services.whatsapp.token', env('WHATSAPP_TOKEN', ''));

    if (!$authToken) {
        return response()->json(['status' => 'error', 'message' => 'API key missing'], 500);
    }

    $apiUrl = "https://live-mt-server.wati.io/454040/api/v2/sendTemplateMessage?whatsappNumber={$whatsappNumber}";

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $apiUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($postData),
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer $authToken",
            'Content-Type: application/json'
        ],
    ]);

    $response = curl_exec($curl);
    $error = curl_error($curl);
    curl_close($curl);

    if ($error) {
        return response()->json(['status' => 'error', 'message' => $error], 500);
    }

    $decodedResponse = json_decode($response, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        return response()->json(['status' => 'error', 'message' => 'Invalid JSON response'], 500);
    }
    if (!empty($decodedResponse['result']) && $decodedResponse['result'] === true) {
        $candidate = RelatedCandidateToken::where('candidate_id', $data['candidate_id'])
            ->where('position_id', $data['position_id'])
            ->first();

        if ($candidate) {
            $candidate->is_send_whatsaap = 1;
            $candidate->save();
        } else {
            $can = new RelatedCandidateToken();
            $can->candidate_id = $data['candidate_id'];
            $can->position_id  = $data['position_id'];
            $can->is_send_whatsaap = 1;
            $can->save();
        }
    }

    return response()->json($decodedResponse);
}

function sendOtp($template_id, $contacts, $from, $sms_text)
{
    try {
        $api_key = "46066D0E0C9185" ?? env('otp_key');
        if (!$api_key) {
            return 'API key is missing.';
        }
        $api_url = "https://webmsg.smsbharti.com/app/smsapi/index.php?key=" . $api_key .
            "&campaign=0&routeid=9&type=text&contacts=" . $contacts .
            "&senderid=" . $from . "&msg=" . $sms_text . "&template_id=" . $template_id;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        if ($error) {
            return 'SMS API Error: ' . $error;
        }
        return $response;
    } catch (Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
}

if (!function_exists('getAllChildrenIds')) {
    function getAllChildrenIds($userId)
    {
        $children = \App\Models\User::where('parent_id', $userId)->where('is_active', 1)->get();
        $allChildrenIds = collect();
        foreach ($children as $child) {
            $allChildrenIds->push($child->id);
            $allChildrenIds = $allChildrenIds->merge(getAllChildrenIds($child->id));
        }
        return $allChildrenIds;
    }
    if (!function_exists('getUserNameById')) {
        function getUserNameById($id)
        {
            if (empty($id)) return null;
            return User::where('id', $id)->value('name');
        }
    }

    if (!function_exists('getQuarterDateRange')) {
        function getQuarterDateRange(int $quarter, int $year): array
        {
            switch ($quarter) {
                case 1:
                    $from = Carbon::create($year, 1, 1)->startOfDay();
                    $to = Carbon::create($year, 3, 31)->endOfDay();
                    break;

                case 2:
                    $from = Carbon::create($year, 4, 1)->startOfDay();
                    $to = Carbon::create($year, 6, 30)->endOfDay();
                    break;

                case 3:
                    $from = Carbon::create($year, 7, 1)->startOfDay();
                    $to = Carbon::create($year, 9, 30)->endOfDay();
                    break;

                case 4:
                    $from = Carbon::create($year, 10, 1)->startOfDay();
                    $to = Carbon::create($year, 12, 31)->endOfDay();
                    break;

                default:
                    throw new InvalidArgumentException('Invalid quarter');
            }

            return [$from, $to];
        }
    }

    function sendMessage($data)
    {
        $version = 'v25.0';
        $phoneId = config('services.whatsapp.phone_id', env('WHATSAPP_PHONE_ID', ''));
        $token   = config('services.whatsapp.token', env('WHATSAPP_TOKEN', ''));

        if (empty($data['candidate_mobile'])) {
            return [
                'status' => 'error',
                'message' => 'Candidate mobile number not found',
            ];
        }

        // $whatsappNumber = '91' . preg_replace('/[^0-9]/', '', $data['candidate_mobile']);
        $rawDigits = preg_replace('/[^0-9]/', '', $data['candidate_mobile']);
        if (strlen($rawDigits) >= 10) {
            $whatsappNumber = '91' . substr($rawDigits, -10);
        } else {
            $whatsappNumber = '91' . $rawDigits;
        }

        $response = Http::withToken($token)
            ->post("https://graph.facebook.com/{$version}/{$phoneId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $whatsappNumber,
                'type' => 'template',
                'template' => [
                    'name' => 'related_candidate_1',
                    'language' => ['code' => 'en'],
                    'components' => [
                        [
                            'type' => 'body',
                            'parameters' => [
                                [
                                    'type' => 'text',
                                    'parameter_name' => 'name',
                                    'text' => trim($data['candidate_name'] ?? '') ?: 'Candidate',
                                ],
                                [
                                    'type' => 'text',
                                    'parameter_name' => 'job_title',
                                    'text' => trim($data['position_name'] ?? '') ?: 'Not Available',
                                ],
                                [
                                    'type' => 'text',
                                    'parameter_name' => 'phone',
                                    'text' => trim($data['person_contact'] ?? '') ?: 'Not Available',
                                ],
                                [
                                    'type' => 'text',
                                    'parameter_name' => 'link',
                                    'text' => (isset($data['token']) && trim($data['token']) !== '') ? ('https://white-force.com/plus/prescreening-new?token=' . $data['token']) : 'https://white-force.com/plus',
                                ],
                            ],
                        ],
                    ],
                ],
            ]);

        $isSuccess = $response->successful();
        $message = json_encode($response->json());

        if ($isSuccess) {
            $responseData = $response->json();
            $msgId = isset($responseData['messages'][0]['id']) ? $responseData['messages'][0]['id'] : '';
            if ($msgId) {
                trackWhatsappMessage([
                    'phone_number_id' => $phoneId,
                    'recipient_number' => preg_replace('/[^0-9]/', '', $whatsappNumber),
                    'message_id' => $msgId,
                    'template_name' => 'related_candidate_1',
                    'source_user_id' => (string)($data['sender_id'] ?? (auth()->check() ? auth()->id() : '')),
                    'source_user_name' => auth()->check() ? auth()->user()->name : '',
                    'source_reference_id' => (string)($data['candidate_id'] ?? ''),
                    'template_language' => 'en',
                    'template_params' => [
                        'name' => $data['candidate_name'] ?? '',
                        'job_title' => $data['position_name'] ?? '',
                        'phone' => $data['person_contact'] ?? '',
                        'link' => isset($data['token']) ? 'https://white-force.com/plus/prescreening-new?token=' . $data['token'] : '',
                    ],
                    'meta_response' => $responseData
                ]);
            }
        }

        // ---- Report save ----
        $report = RelatedCandidateWatiReport::firstOrNew([
            'candidate_id' => $data['candidate_id'],
            'position_id' => $data['position_id'],
        ]);

        $report->sender_id = $data['sender_id'] ?? (auth()->check() ? auth()->id() : null);
        $report->is_send_whatsaap = $isSuccess ? 1 : 0;
        $report->wati_sms_response = $message;
        $report->token = $data['token'] ?? null;

        if ($isSuccess) {
            $report->is_success = ($report->is_success ?? 0) + 1;
        } else {
            $report->if_failed = ($report->if_failed ?? 0) + 1;
        }

        $report->save();
        // ---- /Report save ----

        return [
            'status' => $isSuccess ? 'success' : 'error',
            'message' => $isSuccess ? 'WhatsApp message sent successfully' : 'WhatsApp API Error',
            'response' => $response->json(),
        ];
    }
}

if (!function_exists('trackWhatsappMessage')) {
    function trackWhatsappMessage($params)
    {

        $url = env('WHATSAPP_TRACKING_URL', env('WHATSAPP_TRACK_BASE_URL', 'https://wfadmanager.astro-buddy.in'));
        $apiKey = env('WHATSAPP_TRACKING_API_KEY', env('WHATSAPP_TRACK_API_KEY', 'whiteforceadmanager2026garg18'));

        if (empty($params['source_app'])) {
            $params['source_app'] = env('WHATSAPP_TRACKING_SOURCE_APP', env('WHATSAPP_SOURCE_APP', 'ats'));
        }
        if (empty($params['recipient_name'])) {
            $params['recipient_name'] = $params['template_params']['name']
                ?? $params['template_params']['1']
                ?? 'Candidate';
        }

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'x-internal-api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])->post("{$url}/api/whatsapp/track-external-message", $params);

            return $response->json();
        } catch (\Exception $e) {
            \Log::error('WhatsApp Tracking API log failed: ' . $e->getMessage());
            return null;
        }
    }
}


function sendWiraAiScreeningWhatsapp($data, $templateType = 'success')
{
    if (is_object($data)) {
        $data = (array) $data;
    }

    $rawPhone = preg_replace('/[^0-9]/', '', $data['candidate_mobile'] ?? $data['phone_number'] ?? '');
    if (strlen($rawPhone) < 10) {
        return ['status' => false, 'message' => 'Invalid phone number'];
    }
    $whatsappNumber = (strlen($rawPhone) == 10) ? '91' . $rawPhone : $rawPhone;

    $candidateName = $data['candidate_name'] ?? 'Candidate';
    $jobTitle = $data['position_name'] ?? $data['job_title'] ?? 'Position';
    $score = $data['score'] ?? null;

    $accessToken = 'EAAMBTEQ7FrwBRpKZC4t91hmhTHUACCZBZCkkcuI6fDxZCVUj3opouvMgjCQy8Dhfq92PfnHWtQpAq6lJ0ePOH41eBUfKU0ZBS4FwaLuHnK2SP2zifdauVHWVZCHm7JdZAfwiCGupH7WRko6cQ7wSayi7pZC4lWVDZCzf7LryO2c8Ogz31IqtEmH1ZBdkR7FC0g';
    $phoneNumberId = '1074482565758550';

    $templateName = '';
    $bodyParams = [];

    if ($templateType === 'success' || $templateType === 'shortlisted') {
        $templateName = 'ai_screening_result_success';
        $scoreVal = ($score !== null) ? (string) $score . '%' : 'N/A';
        $bodyParams = [
            ['type' => 'text', 'text' => (string) $candidateName],
            ['type' => 'text', 'text' => (string) $jobTitle],
            ['type' => 'text', 'text' => (string) $scoreVal],
        ];
    } elseif ($templateType === 'unsuccessful' || $templateType === 'rejected') {
        $templateName = 'ai_screening_result_unsuccessful';
        $bodyParams = [
            ['type' => 'text', 'text' => (string) $candidateName],
            ['type' => 'text', 'text' => (string) $jobTitle],
        ];
    } elseif ($templateType === 'reschedule' || $templateType === 'no_response') {
        $templateName = 'ai_screening_call_reschedule';
        $bodyParams = [
            ['type' => 'text', 'text' => (string) $candidateName],
            ['type' => 'text', 'text' => (string) $jobTitle],
        ];
    } else {
        return ['status' => false, 'message' => 'Invalid template type'];
    }

    $postData = [
        'messaging_product' => 'whatsapp',
        'to' => $whatsappNumber,
        'type' => 'template',
        'template' => [
            'name' => $templateName,
            'language' => ['code' => 'en'],
            'components' => [
                [
                    'type' => 'body',
                    'parameters' => $bodyParams,
                ],
            ],
        ],
    ];

    $ch = curl_init("https://graph.facebook.com/v25.0/{$phoneNumberId}/messages");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($postData),
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer {$accessToken}",
            'Content-Type: application/json',
        ],
        CURLOPT_TIMEOUT => 30,
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($error) {
        \Illuminate\Support\Facades\Log::error("WhatsApp Meta Error ({$templateName}) for {$whatsappNumber}: " . $error);
        return ['status' => false, 'message' => $error];
    }

    $isSuccess = ($httpCode >= 200 && $httpCode < 300);
    $responseData = json_decode($response, true);
    \Illuminate\Support\Facades\Log::info("WhatsApp Meta Response ({$templateName}) for {$whatsappNumber}: " . $response);

    // ---- WhatsApp Tracking & Reporting ----
    try {
        $callLog = null;
        if (!empty($data['id'])) {
            $callLog = \App\Models\WiraCallHistory::find($data['id']);
        } elseif (!empty($data['call_id'])) {
            $callLog = \App\Models\WiraCallHistory::where('call_id', $data['call_id'])->first();
        }

        if ($callLog) {
            $callLog->update([
                'whatsapp_sent_status' => $isSuccess ? 'success_sent' : 'failed'
            ]);
        }

        $candidateId = $data['candidate_id'] ?? ($callLog ? $callLog->candidate_id : null);
        $positionId = $data['position_id'] ?? ($callLog ? $callLog->position_id : null);

        if ($isSuccess) {
            $msgId = isset($responseData['messages'][0]['id']) ? $responseData['messages'][0]['id'] : '';
            if ($msgId && function_exists('trackWhatsappMessage')) {
                trackWhatsappMessage([
                    'phone_number_id' => $phoneNumberId,
                    'recipient_number' => preg_replace('/[^0-9]/', '', $whatsappNumber),
                    'message_id' => $msgId,
                    'template_name' => $templateName,
                    'source_user_id' => (string) ($data['sender_id'] ?? (auth()->check() ? auth()->id() : '')),
                    'source_user_name' => auth()->check() ? auth()->user()->name : '',
                    'source_reference_id' => (string) ($candidateId ?? ''),
                    'template_language' => 'en',
                    'template_params' => [
                        'name' => $candidateName,
                        'job_title' => $jobTitle,
                        'score' => ($score !== null) ? (string) $score . '%' : 'N/A',
                    ],
                    'meta_response' => $responseData,
                ]);
            }
        }
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error("WIRA WhatsApp Tracking Error: " . $e->getMessage());
    }
    // ---- /WhatsApp Tracking ----

    return [
        'status' => $isSuccess,
        'response' => $responseData,
    ];
}


function partnerHasValidAccess($userId)
{
    return DB::table('partner_recharges')
        ->where('user_id', $userId)
        ->where('status', 'active')
        ->where('expires_at', '>=', now())
        ->exists();
}

if (! function_exists('formatIndianCurrency')) {
    function formatIndianCurrency($number)
    {
        if (is_null($number) || $number === '') {
            return null;
        }

        $number     = (string) $number;
        $isNegative = false;

        if ($number !== '' && $number[0] === '-') {
            $isNegative = true;
            $number = substr($number, 1);
        }

        $parts       = explode('.', $number);
        $integerPart = $parts[0];
        $decimalPart = isset($parts[1]) ? '.' . substr($parts[1], 0, 2) : '';

        $lastThree = substr($integerPart, -3);
        $remaining = substr($integerPart, 0, -3);

        if ($remaining !== '') {
            $remaining = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remaining);
            $lastThree = ',' . $lastThree;
        }

        return ($isNegative ? '-' : '') . $remaining . $lastThree . $decimalPart;
    }
}


function sendMessageToAddPipelineStage($data)
{
    // dd($data);
    $version = 'v25.0';
    $phoneId = env('WHATSAPP_PHONE_ID', '');
    $token   = env('WHATSAPP_TOKEN', '');

    if (empty($data['candidate_mobile'])) {
        return [
            'status' => 'error',
            'message' => 'Candidate mobile number not found',
        ];
    }

    // $whatsappNumber = '91' . preg_replace('/[^0-9]/', '', $data['candidate_mobile']);
    $rawDigits = preg_replace('/[^0-9]/', '', $data['candidate_mobile']);
    if (strlen($rawDigits) >= 10) {
        $whatsappNumber = '91' . substr($rawDigits, -10);
    } else {
        $whatsappNumber = '91' . $rawDigits;
    }

    $response = Http::withToken($token)
        ->post("https://graph.facebook.com/{$version}/{$phoneId}/messages", [
            'messaging_product' => 'whatsapp',
            'to' => $whatsappNumber,
            'type' => 'template',
            'template' => [
                'name' => 'start_hiring',
                'language' => ['code' => 'en'],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => [
                            [
                                'type' => 'text',
                                'parameter_name' => '1',
                                'text' => trim($data['candidate_name'] ?? '') ?: 'Candidate',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => '2',
                                'text' => trim($data['job_title'] ?? '') ?: 'Not Available',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => '3',
                                'text' => trim($data['contact_person'] ?? '') ?: 'Candidate',
                            ],
                            [
                                'type' => 'text',
                                'parameter_name' => '4',
                                'text' => trim($data['phone'] ?? '') ?: 'Not Available',
                            ],

                        ],
                    ],
                ],
            ],
        ]);

    $isSuccess = $response->successful();
    $responseData = $response->json();
    $msgId = $responseData['messages'][0]['id'] ?? '';
    // dd($isSuccess);
    // Success ho ya fail — dono case me log karo
    {
        trackWhatsappMessageForPipeline([
            'phone_number_id' => $phoneId,
            'recipient_number' => preg_replace('/[^0-9]/', '', $whatsappNumber),
            'message_id' => $msgId,
            'template_name' => 'start_hiring',
            'source_user_id' => (string)($data['sender_id'] ?? (auth()->check() ? auth()->id() : '')),
            'source_user_name' => auth()->check() ? auth()->user()->name : '',
            'source_reference_id' => (string)($data['candidate_id'] ?? ''),
            'template_language' => 'en',
            'status' => $isSuccess ? 'sent' : 'failed',
            'error_message' => $isSuccess ? null : json_encode($responseData),
            'template_params' => [
                'name' => $data['candidate_name'] ?? '',
                'job_title' => $data['job_title'] ?? '',
                'phone' => $data['phone'] ?? '',
                'contact_person' => $data['contact_person'] ?? '',
            ],
            'meta_response' => $responseData
        ]);
    }

    $message = json_encode($responseData);

    // ---- Report save ----

    return [
        'status' => $isSuccess ? 'success' : 'error',
        'message' => $isSuccess ? 'WhatsApp message sent successfully' : 'WhatsApp API Error',
        'response' => $response->json(),
    ];
}



function trackWhatsappMessageForPipeline($params)
{
    try {
        \App\Models\WhatsappPipelineLog::create([
            'phone_number_id'   => $params['phone_number_id']   ?? null,
            'recipient_number'  => $params['recipient_number']  ?? null,
            'message_id'        => $params['message_id']        ?? null,
            'template_name'     => $params['template_name']     ?? null,
            'template_language' => $params['template_language'] ?? 'en',
            'source_user_id'    => $params['source_user_id']    ?? null,
            'source_user_name'  => $params['source_user_name']  ?? null,
            'source_reference_id' => $params['source_reference_id'] ?? null,
            'recipient_name'    => $params['recipient_name']    ?? null,
            'template_params'   => $params['template_params']   ?? [],
            'meta_response'     => $params['meta_response']     ?? [],
            'status'            => $params['status']            ?? 'sent',
            'error_message'     => $params['error_message']     ?? null,
            'source_app'        => $params['source_app']        ?? 'pipeline',
        ]);
    } catch (\Throwable $e) {
        \Log::error('WhatsApp local log failed: ' . $e->getMessage(), [
            'file'    => $e->getFile(),
            'line'    => $e->getLine(),
            'payload' => $params,
        ]);
    }

    $url = env('WHATSAPP_TRACKING_URL', env('WHATSAPP_TRACK_BASE_URL', 'https://wfadmanager.astro-buddy.in'));
    $apiKey = env('WHATSAPP_TRACKING_API_KEY', env('WHATSAPP_TRACK_API_KEY', 'whiteforceadmanager2026garg18'));
    $params['source_app'] = 'pipeline';

    if (empty($params['recipient_name'])) {
        $params['recipient_name'] = $params['template_params']['name']
            ?? $params['template_params']['1']
            ?? 'Candidate';
    }

    try {
        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'x-internal-api-key' => $apiKey,
            'Content-Type' => 'application/json',
        ])->post("{$url}/api/whatsapp/track-external-message", $params);

        return $response->json();
    } catch (\Exception $e) {
        \Log::error('WhatsApp Tracking API log failed: ' . $e->getMessage());
        return null;
    }
}

function SendCromExtentionWhatsAppInfo($data)
{
    $version = 'v25.0';
    $phoneId = config('services.whatsapp.phone_id', env('WHATSAPP_PHONE_ID', ''));
    $token   = config('services.whatsapp.token', env('WHATSAPP_TOKEN', ''));

    if (empty($data['mobile'])) {
        return ['status' => 'error', 'message' => 'Candidate mobile number not found'];
    }

    $rawDigits = preg_replace('/[^0-9]/', '', $data['mobile']);

    if (strlen($rawDigits) < 10) {
        return ['status' => 'error', 'message' => 'Invalid mobile number'];
    }

    $whatsappNumber = '91' . substr($rawDigits, -10);
    $supportPhone  = 'White Force Team';
    $imageUrl      = 'https://wfadmanager.astro-buddy.in/api/media/cc1d5318-b745-4047-aad7-fb11738a79fc/preview';
    $plainPassword = $data['plain_password'] ?? '';
    $candidateIds = $data['candidate_id'] ?? $data['id'] ?? '';
    $candidateId = enc($candidateIds);


    $response = \Illuminate\Support\Facades\Http::withToken($token)
        ->post("https://graph.facebook.com/{$version}/{$phoneId}/messages", [
            'messaging_product' => 'whatsapp',
            'to'                => $whatsappNumber,
            'type'              => 'template',
            'template'          => [
                'name'          => 'candidate_profile_completion_reminder',
                'language'   => ['code' => 'en_US'],
                'components' => [
                    [
                        'type'       => 'header',
                        'parameters' => [[
                            'type'  => 'image',
                            'image' => ['link' => $imageUrl],
                        ]],
                    ],
                    [
                        'type'       => 'body',
                        'parameters' => [
                            ['type' => 'text', 'parameter_name' => '1', 'text' => trim($data['name'] ?? '') ?: 'Candidate Name'],
                            ['type' => 'text', 'parameter_name' => '2', 'text' => 'Your profile is incomplete. Completing your profile will help recruiters'],
                            ['type' => 'text', 'parameter_name' => '3', 'text' => 'review your details and assess your suitability for relevant job opportunities.'],
                            ['type' => 'text', 'parameter_name' => '4', 'text' => 'Complete Your Profile'],
                            ['type' => 'text', 'parameter_name' => '5', 'text' => "App Login : https://play.google.com/store/apps/details?id=com.whiteforce.hiringapp&hl=en_IN&pli=1"],
                            ['type' => 'text', 'parameter_name' => '9', 'text' => 'Email: ' . (trim($data['email'] ?? '') ?: 'Email Id')],
                            ['type' => 'text', 'parameter_name' => '6', 'text' => 'Mobile: ' . (trim($data['mobile'] ?? '') ?: 'mobile')],
                            ['type' => 'text', 'parameter_name' => '7', 'text' => 'Password: ' . ($plainPassword ?: 'login Password')],
                            ['type' => 'text', 'parameter_name' => '8', 'text' => "Resume Update Link : http://www.white-force.com/plus/fill-data/{$candidateId}"],
                        ],
                    ],
                ],
            ],
        ]);

    $isSuccess    = $response->successful();
    $responseData = $response->json();

    if (!$isSuccess) {
        \Log::error('WhatsApp send failed', [
            'to'       => $whatsappNumber,
            'status'   => $response->status(),
            'response' => $responseData,
        ]);
    }

    if ($isSuccess) {
        $msgId = $responseData['messages'][0]['id'] ?? '';
        if ($msgId) {
            trackWhatsappMessage([
                'phone_number_id'     => $phoneId,
                'recipient_number'    => $whatsappNumber,
                'message_id'          => $msgId,
                'template_name'       => 'candidate_profile_completion_reminder',
                'source_app'          => 'chrome_extention',
                'source_user_id'      => (string)($data['sender_id'] ?? (auth()->check() ? auth()->id() : '')),
                'source_user_name'    => auth()->check() ? auth()->user()->name : '',
                'source_reference_id' => (string)$candidateId,
                'template_language'   => 'en_US',
                'template_params'     => [
                    'name'     => $data['name'] ?? '',
                    'email'    => $data['email'] ?? '',
                    'password' => $plainPassword ? '******' : '',
                    'phone'    => $supportPhone,
                ],
                'meta_response'       => $responseData,
            ]);
        }
    }

    // ---------------- Email (candidate-new-opportunity) ----------------
    $emailStatus = 'skipped';
    $c = \App\Models\Candidate::where('id', $candidateIds)->first();
    $toEmail = trim($c->email ?? ($data['email'] ?? ''));

    if ($toEmail !== '' && filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
        $subject           = 'New Career Opportunities';
        $candidateName     = trim($c->name ?? ($data['name'] ?? '')) ?: 'Candidate';
        $profileUpdateLink = 'https://white-force.com/plus/fill-data/' . $candidateId;
        $appDownloadLink   = 'https://play.google.com/store/apps/details?id=com.whiteforce.hiringapp&hl=en_IN&pli=1';

        $senderId   = $data['sender_id'] ?? (auth()->check() ? auth()->id() : null);
        $senderName = auth()->check() ? auth()->user()->name : '';

        $mailError    = null;
        $mailResponse = null;

        try {
            $sent = \Illuminate\Support\Facades\Mail::send('emails.candidate-new-opportunity', [
                'candidateName'     => $candidateName,
                'profileUpdateLink' => $profileUpdateLink,
                'appDownloadLink'   => $appDownloadLink,
            ], function ($message) use ($toEmail, $candidateName, $subject) {
                $message->to($toEmail, $candidateName)->subject($subject);
            });

            $emailStatus  = 'sent';
            $mailResponse = [
                'message_id' => $sent ? $sent->getMessageId() : null,
                'smtp_debug' => $sent ? mb_substr($sent->getDebug(), -2000) : null,   // last part me server ka "250 OK / queued as" hota hai
                'to'         => $toEmail,
                'link'       => $profileUpdateLink,
            ];
        } catch (\Throwable $e) {
            $emailStatus  = 'failed';
            $mailError    = mb_substr($e->getMessage(), 0, 60000);
            $mailResponse = [
                'exception' => get_class($e),
                'message'   => $e->getMessage(),
                'to'        => $toEmail,
            ];

            \Log::error('Chrome extension candidate email failed', [
                'candidate_id' => $candidateIds,
                'to'           => $toEmail,
                'error'        => $e->getMessage(),
            ]);
        }

        try {
            \Illuminate\Support\Facades\DB::table('bulk_send_report')->insert([
                'source'              => 'shine_crowel',
                'source_reference_id' => (int) $candidateIds,   // raw candidate id
                'segment'             => 'chrome_extension',
                'source_table'        => 'candidates',
                'source_user_id'      => $senderId,
                'channel'             => 'email',
                'contact_person'      => $candidateName,
                'recipient'           => $toEmail,
                'subject'             => $subject,
                'template_name'       => 'candidate-new-opportunity',
                'status'              => $emailStatus,
                'sender_name'         => $senderName,
                'sender_id'           => $senderId,
                'error'               => mb_substr(
                    json_encode($mailResponse, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                    0, 60000
                ),
                'sent_at'             => $emailStatus === 'sent' ? now() : null,
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);
        } catch (\Throwable $e) {
            \Log::error('bulk_send_report insert failed (shine_crowel)', ['error' => $e->getMessage()]);
        }
    }

    return [
        'status'       => $isSuccess ? 'success' : 'error',
        'message'      => $isSuccess ? 'WhatsApp message sent successfully' : 'WhatsApp API Error',
        'response'     => $responseData,
        'email_status' => $emailStatus,   // sent / failed / skipped
    ];
}

if (!function_exists('enc')) {
    function enc($candidateIds)
    {
        $key = substr(hash('sha256', config('services.shine_link.key')), 0, 16);
        $iv  = substr(md5(config('services.shine_link.key')), 0, 16);
        $raw = openssl_encrypt((string) $candidateIds, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }
}

function sendPramossionalMessage($data)
{
    $version = 'v25.0';
    $phoneId = config('services.whatsapp.phone_id', env('WHATSAPP_PHONE_ID', ''));
    $token   = config('services.whatsapp.token', env('WHATSAPP_TOKEN', ''));

    $number = $data['whatsappNumber'] ?? $data['mobile'] ?? '';

    if (empty($number)) {
        return ['status' => 'error', 'message' => 'Candidate mobile number not found'];
    }

    $rawDigits = preg_replace('/[^0-9]/', '', $number);

    if (strlen($rawDigits) < 10) {
        return ['status' => 'error', 'message' => 'Invalid mobile number'];
    }

    $whatsappNumber = '91' . substr($rawDigits, -10);

    $imageUrl      = 'https://wfadmanager.astro-buddy.in/api/media/cc1d5318-b745-4047-aad7-fb11738a79fc/preview';

    $response = \Illuminate\Support\Facades\Http::withToken($token)
        ->timeout(30)
        ->post("https://graph.facebook.com/{$version}/{$phoneId}/messages", [
            'messaging_product' => 'whatsapp',
            'to'                => $whatsappNumber,
            'type'              => 'template',
            'template'          => [
                'name'          => 'temp_bd',
                'language'   => ['code' => 'en'],
                'components' => [
                    [
                        'type'       => 'header',
                        'parameters' => [[
                            'type'  => 'image',
                            'image' => ['link' => $imageUrl],
                        ]],
                    ],
                    [
                        'type'       => 'body',
                        'parameters' => [
                            ["type" => "text", "parameter_name" => "1", "text" => trim($data['name'] ?? '') ?: 'Candidate'],
                            ["type" => "text", "parameter_name" => "2", "text" => 'Are you looking for an opportunity to gain practical'],
                            ["type" => "text", "parameter_name" => "3", "text" => 'experience and develop your professional skills? 🚀'],
                            ["type" => "text", "parameter_name" => "4", "text" => 'White Force, in collaboration with NSDC,'],
                            ["type" => "text", "parameter_name" => "5", "text" => 'brings you an exciting Stipend-Based Internship Opportunity!'],
                            ["type" => "text", "parameter_name" => "6", "text" => '📩 Interested candidates can reply to this message or contact us'],
                            ["type" => "text", "parameter_name" => "7", "text" => 'Dont miss this opportunity to Learn, Grow & Earn! 🌟'],
                            ["type" => "text", "parameter_name" => "8", "text" => '📞9996668580'],
                            ["type" => "text", "parameter_name" => "9", "text" => '💌nidhi.shukla@white-force.in'],
                        ],
                    ],
                ],
            ],
        ]);

    $isSuccess    = $response->successful();
    $responseData = $response->json();

    if (!$isSuccess) {
        \Log::error('WhatsApp send failed', [
            'to'       => $whatsappNumber,
            'status'   => $response->status(),
            'response' => $responseData,
        ]);
    }

    if ($isSuccess) {
        $msgId = $responseData['messages'][0]['id'] ?? '';
        if ($msgId) {
            if (!empty($data['enq'])) {
                $e = \App\Models\NsdcEnquiry::find($data['enq']);
                $e->is_pramossional = 1;
                $e->save();
            }
            trackWhatsappMessage([
                'phone_number_id'     => $phoneId,
                'recipient_number'    => $whatsappNumber,
                'message_id'          => $msgId,
                'template_name'       => 'temp_bd',
                'source_app'          => 'promotional-message',
                'source_user_id'      => (string)($data['sender_id'] ?? (auth()->check() ? auth()->id() : '')),
                'source_user_name'    => auth()->check() ? auth()->user()->name : '',
                'source_reference_id' => (string)($data['enq'] ?? ''),
                'template_language'   => 'en',
                'template_params'     => [
                    'name'  => $data['name'] ?? '',
                    'phone' => '9996668580',
                ],
                'meta_response'       => $responseData,
            ]);
        }
    }
    return $responseData;
}

function sendPotiosionForPartner($data)
{
    $version = 'v25.0';
    $phoneId = config('services.whatsapp.phone_id', env('WHATSAPP_PHONE_ID', ''));
    $token   = config('services.whatsapp.token', env('WHATSAPP_TOKEN', ''));
    $templateName = 'partner_position1';

    if (empty($phoneId) || empty($token)) {
        \Log::error('WhatsApp partner config missing');
        return ['status' => 'error', 'message' => 'WhatsApp partner configuration is missing'];
    }

    $partners = \App\Models\User::where('software_category', 'partner')
        ->whereNotNull('contact')
        ->where('contact', '!=', '')
        ->get(['id', 'name', 'contact']);

    if ($partners->isEmpty()) {
        return ['status' => 'error', 'message' => 'No partner contact numbers found'];
    }

    $sent = 0;
    $failed = 0;
    $skipped = 0;
    $processedNumbers = [];

    foreach ($partners as $user) {
        $rawDigits = preg_replace('/[^0-9]/', '', (string) $user->contact);

        if (strlen($rawDigits) < 10) {
            $skipped++;
            continue;
        }

        $whatsappNumber = '91' . substr($rawDigits, -10);

        if (isset($processedNumbers[$whatsappNumber])) {
            $skipped++;
            continue;
        }

        $processedNumbers[$whatsappNumber] = true;

        try {
            $response = \Illuminate\Support\Facades\Http::withToken($token)
                ->timeout(30)
                ->post("https://graph.facebook.com/{$version}/{$phoneId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to'                => $whatsappNumber,
                    'type'              => 'template',
                    'template'          => [
                        'name'       => $templateName,
                        'language'   => ['code' => 'en'],
                        'components' => [
                            [
                                'type'       => 'body',
                                'parameters' => [
                                    ['type' => 'text', 'parameter_name' => '1', 'text' => trim($user->name ?? '') ?: 'Partner'],
                                    ['type' => 'text', 'parameter_name' => '2', 'text' => trim($data['position_name'] ?? '') ?: 'Position name'],
                                    ['type' => 'text', 'parameter_name' => '3', 'text' => trim($data['created_at'] ?? now()->format('d-m-Y'))],
                                    ['type' => 'text', 'parameter_name' => '4', 'text' => trim($data['location'] ?? '') ?: 'location'],
                                ],
                            ],
                        ],
                    ],
                ]);
        } catch (\Throwable $e) {
            $failed++;
            \Log::error('WhatsApp send exception', [
                'to'    => $whatsappNumber,
                'error' => $e->getMessage(),
            ]);
            continue;
        }

        $responseData = $response->json();
        if (!$response->successful()) {
            $failed++;
            \Log::error('WhatsApp send failed', [
                'to'       => $whatsappNumber,
                'status'   => $response->status(),
                'response' => $responseData,
            ]);
            continue;
        }

        $sent++;
        $msgId = $responseData['messages'][0]['id'] ?? '';

        if ($msgId) {
            trackWhatsappMessage([
                'phone_number_id'     => $phoneId,
                'recipient_number'    => $whatsappNumber,
                'message_id'          => $msgId,
                'template_name'       => 'partner_position',
                'source_app'          => 'partner',
                'source_user_id'      => (string) ($data['sender_id'] ?? (auth()->check() ? auth()->id() : '')),
                'source_user_name'    => auth()->check() ? auth()->user()->name : '',
                'source_reference_id' => (string) ($data['position_id'] ?? ''),
                'template_language'   => 'en',
                'template_params'     => [
                    'name'          => trim($user->name ?? ''),
                    'position_name' => trim($data['position_name'] ?? ''),
                    'date'          => trim($data['created_at'] ?? now()->format('d-m-Y')),
                    'location'      => trim($data['location'] ?? ''),
                ],
                'meta_response'       => $responseData,
            ]);
        }
    }

    return [
        'status'  => $sent > 0 ? 'success' : 'error',
        'message' => "Sent: {$sent}, Failed: {$failed}, Skipped: {$skipped}",
        'sent'    => $sent,
        'failed'  => $failed,
        'skipped' => $skipped,
    ];
}
