<?php

namespace App\Services\RelatedCandidate;

/**
 * Word lists used to understand position titles and locations.
 * Keys and values are plain lower-case words / phrases; they are normalized by CandidateMatcher.
 */
class MatchDictionary
{
    /** Words that say nothing about the role itself */
    public const SOFT_WORDS = [
        'hardworking', 'honest', 'punctual', 'sincere', 'dedicated', 'smart', 'energetic', 'good', 'fresher',
        'communication', 'basic', 'work', 'job', 'task', 'staff', 'member', 'person', 'male', 'female', 'urgent',
        'immediate', 'experienced', 'hiring', 'required', 'requirement', 'opening', 'vacancy', 'for', 'and',
        'the', 'with', 'of', 'in', 'at', 'to', 'cum', 'wfh', 'remote', 'onsite', 'site', 'only',
    ];

    /** Seniority / role suffixes: they count, but a title matching only on these is not a role match */
    public const GENERIC_ROLE_WORDS = [
        'executive', 'associate', 'officer', 'assistant', 'specialist', 'agent', 'representative', 'consultant',
        'trainee', 'senior', 'junior', 'sr', 'jr', 'lead', 'coordinator', 'manager', 'head', 'intern', 'staff',
        'team', 'leader', 'supervisor', 'incharge', 'deputy', 'asst', 'exe', 'professional', 'expert', 'analyst',
    ];

    /** Role word => related roles / phrases. Only role words, never seniority words. */
    public const SYNONYMS = [
        'marketing' => ['brand', 'digital marketing', 'advertising', 'growth marketing', 'product marketing'],
        'brand' => ['branding', 'marketing', 'advertising'],
        'growth' => ['growth marketing', 'business development'],
        'digital' => ['digital marketing', 'seo', 'sem', 'social media', 'online marketing'],
        'seo' => ['digital marketing', 'sem', 'search engine optimization'],
        'picker' => ['packer', 'warehouse', 'loader', 'packing', 'picking', 'inventory'],
        'packer' => ['picker', 'warehouse', 'loader', 'packing', 'picking', 'inventory'],
        'warehouse' => ['logistics', 'picker', 'packer', 'store keeper', 'inventory'],
        'logistics' => ['warehouse', 'supply chain', 'dispatch'],
        'delivery' => ['courier', 'driver', 'rider', 'delivery boy'],
        'courier' => ['delivery', 'rider', 'dispatch'],
        'rider' => ['delivery', 'courier', 'delivery boy'],
        'dso' => ['field sales', 'direct sales', 'sales officer'],
        'bda' => ['business development', 'inside sales', 'sales'],
        'bde' => ['business development', 'field sales', 'sales'],
        'bd' => ['business development'],
        'sales' => ['telesales', 'business development', 'bde', 'bda', 'field sales', 'inside sales', 'direct sales'],
        'telesales' => ['telecaller', 'inside sales', 'tele sales', 'telemarketing'],
        'telecaller' => ['telecalling', 'tele caller', 'telesales', 'customer support', 'call center', 'voice process'],
        'bpo' => ['call center', 'customer support', 'voice process', 'customer care'],
        'counsellor' => ['counselor', 'academic counsellor', 'admission counsellor', 'career counsellor', 'education counsellor', 'student advisor'],
        'counselor' => ['counsellor', 'academic counsellor', 'admission counsellor', 'career counsellor'],
        'customer' => ['customer support', 'customer service', 'customer care'],
        'support' => ['customer support', 'technical support', 'helpdesk'],
        'back' => ['back office', 'data entry', 'computer operator', 'mis'],
        'office' => ['back office', 'office assistant', 'office boy', 'data entry'],
        'data' => ['data entry', 'data analyst', 'mis'],
        'driver' => ['chauffeur', 'cab driver', 'delivery driver'],
        'nurse' => ['nursing', 'staff nurse', 'gnm', 'anm', 'compounder'],
        'cook' => ['chef', 'kitchen', 'commis'],
        'chef' => ['cook', 'kitchen', 'commis'],
        'waiter' => ['steward', 'server', 'captain'],
        'helper' => ['labour', 'loader', 'worker'],
        'accountant' => ['accounts', 'account', 'finance', 'tally', 'billing'],
        'accounts' => ['accountant', 'finance', 'tally'],
        'receptionist' => ['front desk', 'front office'],
        'technician' => ['mechanic', 'service engineer', 'fitter'],
        'electrician' => ['wireman', 'electrical'],
        'hr' => ['human resource', 'human resources', 'recruiter', 'talent acquisition'],
        'recruiter' => ['recruitment', 'talent acquisition', 'staffing', 'human resource'],
        'developer' => ['programmer', 'software engineer', 'coder'],
        'software' => ['developer', 'programmer', 'software engineer'],
        'programmer' => ['developer', 'software engineer'],
        'node' => ['nodejs', 'backend developer'],
        'nodejs' => ['node', 'backend developer'],
        'php' => ['laravel', 'codeigniter'],
        'laravel' => ['php'],
        'react' => ['reactjs', 'frontend developer'],
        'java' => ['spring boot', 'j2ee'],
        'it' => ['information technology', 'software'],
        'qa' => ['quality assurance', 'tester', 'testing'],
        'tester' => ['testing', 'quality assurance', 'qa'],
        'ac' => ['air conditioner', 'hvac', 'refrigeration'],
        'security' => ['security guard', 'guard', 'bouncer'],
        'guard' => ['security guard', 'security'],
        'teacher' => ['tutor', 'faculty', 'educator', 'trainer'],
        'trainer' => ['training', 'faculty', 'teacher'],
        'designer' => ['graphic designer', 'ui ux', 'visual designer'],
        'pharmacist' => ['pharmacy', 'chemist'],
        'beautician' => ['beauty', 'salon', 'makeup artist'],
    ];

    /** Country / pan-India words: they put no restriction on location */
    public const NO_LOCATION_WORDS = [
        'india', 'pan india', 'all india', 'anywhere', 'any where', 'state', 'country', 'remote', 'work from home',
        'wfh', 'any location', 'all location', 'all locations', 'multiple locations', 'multiple cities', 'na', 'n a',
    ];

    /** A city and its well known areas / old names count as the same place */
    public const CITY_AREAS = [
        ['bengaluru', 'bangalore', 'blr', 'kengeri', 'whitefield', 'koramangala', 'indiranagar', 'electronic city', 'marathahalli', 'hsr layout', 'jp nagar', 'jayanagar', 'btm layout', 'yelahanka', 'hebbal', 'bellandur', 'banashankari', 'rajajinagar', 'malleswaram', 'peenya', 'kr puram', 'sarjapur', 'bommanahalli', 'kammanahalli', 'domlur', 'kadugodi', 'yeshwanthpur', 'nagawara'],
        ['mumbai', 'navi mumbai', 'thane', 'bombay', 'andheri', 'bandra', 'borivali', 'kandivali', 'malad', 'goregaon', 'dadar', 'kurla', 'ghatkopar', 'mulund', 'vashi', 'belapur', 'nerul', 'kharghar', 'panvel', 'kalyan', 'dombivli', 'bhiwandi', 'mira road', 'bhayandar', 'powai', 'chembur', 'santacruz', 'worli', 'lower parel'],
        ['delhi', 'new delhi', 'delhi ncr', 'noida', 'greater noida', 'gurgaon', 'gurugram', 'faridabad', 'ghaziabad', 'rohini', 'dwarka', 'saket', 'lajpat nagar', 'connaught place', 'janakpuri', 'pitampura', 'karol bagh', 'okhla', 'nehru place', 'laxmi nagar', 'preet vihar', 'manesar'],
        ['hyderabad', 'secunderabad', 'gachibowli', 'hitec city', 'hitech city', 'madhapur', 'kondapur', 'kukatpally', 'ameerpet', 'begumpet', 'jubilee hills', 'banjara hills', 'dilsukhnagar', 'manikonda', 'miyapur', 'uppal', 'lb nagar'],
        ['pune', 'pcmc', 'hinjawadi', 'hinjewadi', 'wakad', 'baner', 'kothrud', 'viman nagar', 'kharadi', 'hadapsar', 'magarpatta', 'pimpri', 'chinchwad', 'aundh', 'kalyani nagar', 'bavdhan', 'yerwada'],
        ['chennai', 'madras', 'velachery', 'guindy', 't nagar', 'anna nagar', 'annanagar', 'tambaram', 'porur', 'ambattur', 'perungudi', 'sholinganallur', 'chromepet', 'adyar', 'mylapore', 'egmore'],
        ['kolkata', 'calcutta', 'howrah', 'salt lake', 'saltlake', 'new town kolkata', 'rajarhat', 'park street', 'tollygunge', 'dum dum', 'behala', 'garia', 'ballygunge'],
        ['chandigarh', 'mohali', 'panchkula', 'zirakpur'],
        ['prayagraj', 'allahabad'],
        ['varanasi', 'benaras', 'banaras', 'kashi'],
        ['vadodara', 'baroda'],
        ['kochi', 'cochin', 'ernakulam'],
        ['thiruvananthapuram', 'trivandrum'],
        ['mysuru', 'mysore'],
        ['visakhapatnam', 'vizag'],
        ['kozhikode', 'calicut'],
        ['mangaluru', 'mangalore'],
        ['puducherry', 'pondicherry'],
        ['gandhinagar', 'ahmedabad'],
    ];

    /** Industry words too common to say two industries are the same */
    public const INDUSTRY_STOP_WORDS = ['services', 'service', 'and', 'other', 'others', 'miscellaneous', 'industry', 'pvt', 'ltd', 'consulting'];
}
