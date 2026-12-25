<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function dashboard()
    {
        return view('partner.pages.franchiseDashboard');
    }

    public function index()
    {
        return view('partner.pages.Facilities.index');
    }

    public function facilityWira()
    {
        return view('partner.pages.Facilities.wiraAI');
    }

    public function facilityDatabase()
    {
        return view('partner.pages.Facilities.dataBase');
    }

    public function bulkMailing()
    {
        return view('partner.pages.Facilities.bulkMailing');
    }

    public function facilityBulkWhatsapp()
    {
        return view('partner.pages.Facilities.bulkWhatsapp');
    }

    public function facilityEmailSync()
    {
        return view('partner.pages.Facilities.emailSync');
    }

    public function facilityResumeMatching()
    {
        return view('partner.pages.Facilities.resumeMatching');
    }

    public function facilityGovtTenders()
    {
        return view('partner.pages.Facilities.governmentTender');
    }
}
