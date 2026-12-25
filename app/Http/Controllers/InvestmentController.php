<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ClientAllotment;
use App\Models\Gift;
use App\Models\Hr;
use App\Models\Investment;
use App\Models\User;
use App\Models\WfInvestorSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\InvestorUpdate;
use App\Models\InvestorSection;
use App\Models\InvestorDoc;

class InvestmentController extends Controller
{
    public function index()
    {
        $parent = User::find(Auth::user()->id);
        $allChilds = $parent->descendantIds();
        if (in_array(Auth::user()->role, ['manager', 'assistant_manager', 'talent_acquisition'])) {
            $getupperHierarchy = User::where('software_category', Auth::user()->software_category)->whereIn('role', ['business_head', 'general_manager'])->pluck('id')->toArray();
            array_push($getupperHierarchy, 1);
            $parentids = array_diff($parent->ascendantIds(), $getupperHierarchy);
            $allChilds = array_merge($allChilds, $parentids);
        }
        array_unshift($allChilds, (int) Auth::user()->id);
        $allotted_clients = ClientAllotment::whereIn('alloted_to', $allChilds)->pluck('client_id')->toArray();
        $clients = Client::where(function ($query) use ($allChilds, $allotted_clients) {
            $query->whereIn('created_by', $allChilds)
                ->orWhereIn('id', $allotted_clients);
        })->pluck('id')->toArray();
        $client_id = Client::whereIn('created_by', $allChilds)->pluck('id')->toArray();
        $hrs = Hr::with('clientName')->where('is_active', 1)->whereIn('client_id', $clients)->paginate(25);
        return view('pages.investment.hrList', compact('hrs'));
    }

    public function searchInvestment(Request $request)
    {
        $parent = User::find(Auth::user()->id);
        $allChilds = $parent->descendantIds();

        if (in_array(Auth::user()->role, ['manager', 'assistant_manager', 'talent_acquisition'])) {
            $getupperHierarchy = User::where('software_category', Auth::user()->software_category)
                ->whereIn('role', ['business_head', 'general_manager'])
                ->pluck('id')->toArray();
            array_push($getupperHierarchy, 1);
            $parentids = array_diff($parent->ascendantIds(), $getupperHierarchy);
            $allChilds = array_merge($allChilds, $parentids);
        }
        array_unshift($allChilds, (int) Auth::user()->id);

        $allotted_clients = ClientAllotment::whereIn('alloted_to', $allChilds)->pluck('client_id')->toArray();
        $clients = Client::where(function ($query) use ($allChilds, $allotted_clients) {
            $query->whereIn('created_by', $allChilds)
                ->orWhereIn('id', $allotted_clients);
        })->pluck('id')->toArray();

        // Apply search filters
        $query = Hr::with('clientName')->where('is_active', 1)->whereIn('client_id', $clients);
        if ($request->filled('companyName')) {
            $query->where('client_id', $request->input('companyName'));
        }
        if ($request->filled('hrName')) {
            $query->where('id', $request->input('hrName'));
        }
        $hrs = $query->paginate(25);
        return view('pages.investment.searchResultHrlist', compact('hrs'));
    }

    public function giftDetail($hrId)
    {
        $hrs = Hr::with('clientName')->where('id', $hrId)->first();
        $Hrgift = Gift::get();
        $giftInvestment = DB::table('investments')->where('hrId', $hrId)->orderBy('id', 'DESC')->get();
        // return $giftInvestment;
        return view('pages.investment.allinvestment', compact('Hrgift', 'hrId', 'hrs', 'giftInvestment'));
    }

    public function saveInvestment(Request $request, $hrId)
    {
        $hr = Hr::find($hrId);
        $Investment = new Investment();
        $Investment->hrId = $hrId;
        $Investment->gift = $request->gift;
        $Investment->occasion = $request->occasion;
        $Investment->price = $request->price;
        $Investment->remark = $request->remark;
        $Investment->docketnumber = $request->docket;
        $Investment->delivery = $request->delivery;
        $image_code = $request->imageBaseString;
        if (!empty($image_code)) {
            $image_code = preg_replace('#^data:image/\w+;base64,#i', '', $image_code);
            $filepath = time() . '_' . rand() . '.png';
            Storage::disk('s3')->put('gift_images/' . $filepath, base64_decode($image_code), 'public');
            $Investment->image = $filepath;
        }

        $Investment->software_category = $hr->software_category ?? 'onrole';
        $Investment->save();
        return back()->with('success', 'Gift details added successfully..');
    }

    public function editInvestment($investId)
    {
        $Investment = Investment::find($investId);
        $Hrgift = Gift::get();
        if (!empty($Investment->image)) {
            $disk = Storage::disk('s3');
            $Investment->image = $disk->temporaryUrl('gift_images/' . $Investment->image, now()->addMinutes(5));
        }
        return view('pages.investment.editinvestment', compact('Investment', 'Hrgift'));
    }
    public function updateInvestment(request $request, $id)
    {
        $Investment = Investment::find($id);
        $Investment->gift = $request->gift;
        $Investment->occasion = $request->occasion;
        $Investment->price = $request->price;
        $Investment->remark = $request->remark;
        $Investment->docketnumber = $request->docket;
        $Investment->delivery = $request->delivery;
        $image_code = $request->imageBaseString;
        if (!empty($image_code)) {
            $image_code = preg_replace('#^data:image/\w+;base64,#i', '', $image_code);
            $filepath = time() . '_' . rand() . '.png';
            Storage::disk('s3')->put('gift_images/' . $filepath, base64_decode($image_code), 'public');
            $disk = Storage::disk('s3');
            $disk->delete($Investment->image);
            $Investment->image = $filepath;
        }
        $Investment->save();
        return redirect('gift-details/' . $Investment->hrId)->with('success', 'Gift details updated successfully..');
    }

    public function deleteInvestment($id)
    {
        $hrinvestments = Investment::find($id);
        $disk = Storage::disk('s3');
        // $disk->delete($hrinvestments->image);
        $hrinvestments = Investment::find($id)->delete();
        return redirect()->back()->with('success', 'Gift details deleted successfully..');
    }


    public function hrConsolidate(Request $request)
    {
        $parent = User::find(Auth::user()->id);
        $allChilds = $parent->descendantIds();

        if (in_array(Auth::user()->role, ['manager', 'assistant_manager', 'talent_acquisition'])) {
            $getupperHierarchy = User::where('software_category', Auth::user()->software_category)
                ->whereIn('role', ['business_head', 'general_manager'])
                ->pluck('id')
                ->toArray();
            array_push($getupperHierarchy, 1);
            $parentids = array_diff($parent->ascendantIds(), $getupperHierarchy);
            $allChilds = array_merge($allChilds, $parentids);
        }
        array_unshift($allChilds, (int) Auth::user()->id);
        $allotted_clients = ClientAllotment::whereIn('alloted_to', $allChilds)->pluck('client_id')->toArray();

        $clients = Client::where(function ($query) use ($allChilds, $allotted_clients) {
            $query->whereIn('created_by', $allChilds)
                ->orWhereIn('id', $allotted_clients);
        })->pluck('name', 'id')->toArray();

        // Query for the full HR list for the dropdown
        $fullHrList = Hr::whereIn('client_id', array_keys($clients))
            ->where('is_active', 1)
            ->paginate(25);

        // Query for filtered HRs based on search input
        $query = Hr::where('is_active', 1);

        if ($request->filled('company-name')) {
            $query->where('client_id', $request->input('company-name'));
        }

        if ($request->filled('hr-name')) {
            $query->where('id', $request->input('hr-name'));
        }
        $filteredHrList = $query->whereHas('investments')->paginate(25);


        $company = [];
        foreach ($filteredHrList as $hr) {
            if (!isset($clients[$hr->client_id])) {
                continue;
            }
            $allInvestment = Investment::where('hrId', $hr->id)->get();
            $company[$clients[$hr->client_id]][$hr->name] = $allInvestment;
        }

        return view('pages.investment.hrConsolidate', compact('company', 'clients', 'fullHrList', 'filteredHrList'));
    }

    public function searchConsolidate(Request $request)
    {
        $parent = User::find(Auth::user()->id);
        $allChilds = $parent->descendantIds();

        if (in_array(Auth::user()->role, ['manager', 'assistant_manager', 'talent_acquisition'])) {
            $getupperHierarchy = User::where('software_category', Auth::user()->software_category)
                ->whereIn('role', ['business_head', 'general_manager'])
                ->pluck('id')
                ->toArray();
            array_push($getupperHierarchy, 1);
            $parentids = array_diff($parent->ascendantIds(), $getupperHierarchy);
            $allChilds = array_merge($allChilds, $parentids);
        }
        array_unshift($allChilds, (int) Auth::user()->id);
        $allotted_clients = ClientAllotment::whereIn('alloted_to', $allChilds)->pluck('client_id')->toArray();

        $clients = Client::where(function ($query) use ($allChilds, $allotted_clients) {
            $query->whereIn('created_by', $allChilds)
                ->orWhereIn('id', $allotted_clients);
        })->pluck('name', 'id')->toArray();

        $fullHrList = Hr::whereIn('client_id', array_keys($clients))
            ->where('is_active', 1)
            ->paginate(25);

        $query = Hr::where('is_active', 1);

        if ($request->filled('companyName')) {
            $query->where('client_id', $request->input('companyName'));
        }

        if ($request->filled('hrName')) {
            $query->where('id', $request->input('hrName'));
        }

        $filteredHrList = $query->paginate(25);

        $company = [];
        foreach ($filteredHrList as $hr) {
            if (!isset($clients[$hr->client_id])) {
                continue;
            }

            $allInvestment = Investment::where('hrId', $hr->id)->get();
            $company[$clients[$hr->client_id]][$hr->name] = $allInvestment;
        }
        return view('pages.investment.searchResultConsolidate', compact('company', 'clients', 'fullHrList', 'filteredHrList'));
    }

    public function finacialReport()
    {
        $investors = WfInvestorSection::orderby('id', 'DESC')->paginate(25);
        return view('candidate-master.investment.investment-list', compact('investors'));
    }

    public function createInvestment()
    {
        $parentLists = WfInvestorSection::where('website', 'white-force')->where('section', 'financial-report')->get();
        return view('candidate-master.investment.investment-create', compact('parentLists'));
    }

    public function deleteFinancialReport($id)
    {
        $investors = WfInvestorSection::find($id);
        $investors->delete();
        return back()->with('success', 'Report deleted successfully');
    }

    public function storeInvestment(Request $request)
    {
        $investment = new WfInvestorSection();
        $investment->title = $request->title;
        $investment->description = $request->description;
        $investment->section = $request->section;
        $investment->website = $request->website;
        $investment->parent_id = $request->parent;
        $investment->sub_section = $request->sub_section;



        if ($request->section === 'governance-committees') {
            $investment->sub_section = 'committees';
        }

        $filePath = "investment_pdfs";

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            try {
                $fileName = time() . '_' . $request->file('file')->getClientOriginalName();
                $request->file('file')->move($filePath, $fileName);
                $investment->file = 'investment_pdfs/' . $fileName;
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred while uploading the file: ' . $e->getMessage());
            }
        }

        // Uploading logo
        if ($request->hasFile('logo') && $request->file('logo')->isValid()) {
            try {
                $logoName = time() . '_' . $request->file('logo')->getClientOriginalName();
                $request->file('logo')->move($filePath, $logoName);
                $investment->logo = 'investment_pdfs/' . $logoName; // Use 'logo' column
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred while uploading the logo.');
            }
        }

        $investment->save();
        return redirect()->back()->with('success', 'Investment successfully saved!');
    }





    public function investorUpdateSection()
    {
        $sections = InvestorSection::get();

        return view('candidate-master.investment.update-section', compact('sections'));
    }

    public function updateSectionStore(Request $request)
    {
        $investor = new InvestorUpdate();
        $investor->section_id = $request->section;
        $investor->name = $request->name;
        $investor->sort_order = $request->sort_order;
        $investor->description = $request->description;

        $investor->save(); // Save first to get an ID
        return back()->with(['message' => 'Section created successfully!']);
    }

    public function sectionList()
    {
        $investorUpdateList = InvestorUpdate::where('is_active', 1)->orderBy('id', 'DESC')->paginate(25);
        return view('candidate-master.investment.section-list', compact('investorUpdateList'));
    }


    public function addSection(Request $request)
    {
        InvestorSection::create([
            'name' => $request->name,
        ]);
        return back()->with(['message' => 'Section created successfully!']);
    }
    public function uploadeDocument(Request $request)
    {
        $id = $request->id;
        $investor = InvestorUpdate::find($id);
        return view('candidate-master.investment.document-uploade', compact('investor'));
    }
    public function uploadeDocumentSave(Request $request, $id)
    {

        $investorUpdate = InvestorUpdate::find($id);
        $storagePath = base_path('investor_Doc');
        if ($request->hasFile('doc_file') && $request->file('doc_file')->isValid()) {
            try {
                $fileName = time() . '_' . $request->file('doc_file')->getClientOriginalName();
                $request->file('doc_file')->move($storagePath, $fileName);
                $investor = new InvestorDoc();
                $investor->investor_update_id = $id;
                $investor->name = $request->name ?? $investorUpdate->name;
                $investor->icon = $investorUpdate->icon;
                $investor->section_id = $investorUpdate->section_id;
                $investor->file = 'investor_Doc/' . $fileName; // Save relative path
                $investor->save();

                return back()->with('message', 'PDF uploaded successfully!');
            } catch (\Exception $e) {
                return back()->with('error', 'File upload failed: ' . $e->getMessage());
            }
        }
        return back()->with('error', 'Invalid file upload.');
    }

    public function investorUpdateEdit($id)
    {
        $investorUpdate = InvestorUpdate::find($id);
        $sections = InvestorSection::get();
        return view('candidate-master.investment.investor-update-edit', compact('investorUpdate', 'sections'));
    }

    public function investorDocList()
    {
        $investorDocs = InvestorDoc::orderBy('id', 'DESC')->paginate(25);
        return view('candidate-master.investment.investor-doc-list', compact('investorDocs'));
    }

    public function investorDocEdit($id)
    {
        $investorDocs = InvestorDoc::find($id);
        $sections = InvestorSection::get();
        return view('candidate-master.investment.investor-doc-edit', compact('investorDocs', 'sections'));
    }

    public function investorDocumentStore(Request $request, $id)
    {
        $investorDocs = InvestorDoc::find($id);
        $investorDocs->name = $request->name;
        $investorDocs->icon = $request->icon;
        $investorDocs->section_id = $request->section;

        $filePath = base_path('investor_Doc');

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            try {
                $fileName = time() . '_' . $request->file('file')->getClientOriginalName();
                $request->file('file')->move($filePath, $fileName);
                $investorDocs->file = 'investor_Doc/' . $fileName;
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred while uploading the file: ' . $e->getMessage());
            }
        }

        $investorDocs->save();
        return redirect('candidate-master\investor-doc-list')->with('success', 'document updated sucessfully');
    }

    public function investorDocDelete($id)
    {
        $investorDocs = InvestorDoc::find($id);
        $investorDocs->delete();
        return back()->with('success', 'Document Deleted Successfully');
    }

    public function investorUpdateEditStore(Request $request, $id)
    {
        $investor = InvestorUpdate::find($id);
        $investor->section_id = $request->section;
        $investor->name = $request->name;
        $investor->sort_order = $request->sort_order;
        $investor->description = $request->description;
        $investor->icon = $request->icon;
        $investor->save();
        return redirect('candidate-master/section-list')->with(['success' => 'Section created successfully!']);
    }

    public function investorDelete($id)
    {
        $investor = InvestorUpdate::find($id);
        if (!$investor) {
            return back()->with('error', 'PDF not found.');
        }
        $filePath = base_path($investor->name); // Assuming 'name' contains file path
        if (file_exists($filePath)) {
            unlink($filePath); // Delete the file
        }
        $investor->delete();
        return back()->with('message', 'PDF deleted successfully!');
    }





    // public function getParents(Request $request)
    // {
    //     $website = $request->input('website');
    //     $section = $request->input('section');
    //     $parents = WfInvestorSection::where('website', $website)->where('section', $section)->orderBy('id', 'DESC')->get();
    //     return response()->json($parents);
    // }

    public function getParents(Request $request)
    {
        $website = $request->input('website');
        $section = $request->input('section');

        $parents = WfInvestorSection::select(
            'wf_investor_sections.*',
            'p.title as parent_name'
        )
            ->leftJoin('wf_investor_sections as p', 'wf_investor_sections.parent_id', '=', 'p.id')
            ->where('wf_investor_sections.website', $website)
            ->where('wf_investor_sections.section', $section)
            ->orderBy('wf_investor_sections.id', 'DESC')
            ->get();

        return response()->json($parents);
    }

    public function investmentEdit($id)
    {
        $investment = WfInvestorSection::find($id);
        return view('candidate-master.investment.edit-investment', compact('investment'));
    }

    public function updateInvestmentSave(Request $request, $id)
    {
        $investment = WfInvestorSection::find($id);
        $investment->title = $request->title;
        $investment->description = $request->description;
        $investment->section = $request->section;
        $investment->website = $request->website;
        $investment->sub_section = $request->sub_section;
        $investment->icon = $request->icon;
        if (!empty($request->parent)) {
            $investment->parent_id = $request->parent;
        }

        $filePath = "investment_pdfs"; // Correct path

        // Uploading file
        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            try {
                $fileName = time() . '_' . $request->file('file')->getClientOriginalName();
                $request->file('file')->move($filePath, $fileName);
                $investment->file = 'investment_pdfs/' . $fileName;
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred while uploading the file: ' . $e->getMessage());
            }
        }

        // Uploading logo
        if ($request->hasFile('logo') && $request->file('logo')->isValid()) {
            try {
                $logoName = time() . '_' . $request->file('logo')->getClientOriginalName();
                $request->file('logo')->move($filePath, $logoName);
                $investment->logo = 'investment_pdfs/' . $logoName; // Use 'logo' column
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'An error occurred while uploading the logo.');
            }
        }

        $investment->save();
        return redirect()->back()->with('success', 'Investment saved successfully!');
    }
}
