<div class="deznav">
    <div class="deznav-scroll">
        <div class="main-profile">
            <div class="image-bx">
                <img src="" alt="">
                <a href="javascript:void(0);"><i class="fa fa-cog" aria-hidden="true"></i></a>
            </div>
            <h5 class="name"><span class="font-w400">Hello,</span><span
                    style="color:rgb(243, 12, 12);">{{ ucwords(Auth::user()->name) }}</span></h5>
            <p class="email"><span style="color:#00ada3;font-weight:600;">{{ ucwords(Auth::user()->email) }}</span>
            </p>
        </div>
        <ul class="metismenu" id="menu" style="margin-top:-22px;">
            <li class="nav-label">Dashboard</li>
            <li><a class="has-arrow ai-icon " href="javascript:void()" aria-expanded="false">

                    <i data-feather="home"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
                <ul aria-expanded="false">
                    <h6 class="dropdown-header cnav-head">Home Section </h6>
                    <li class="liwithmargin"><a href="{{ url('candidate-master/dashboard') }}">Dashboard</a></li>
                </ul>
            </li>
        </ul>
        <ul class="metismenu" id="menu" style="margin-top:-22px;">
            <li class="nav-label">Dashboard</li>
            <li><a class="has-arrow ai-icon " href="javascript:void()" aria-expanded="false">
                    <i data-feather="folder-plus"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
                <ul aria-expanded="false">
                    <h6 class="dropdown-header cnav-head">User Section </h6>
                    <li class="liwithmargin"><a href="{{ url('candidate-master/upload_bulk_resume') }}">Resume
                            Parser</a></li>
                    <li class="liwithmargin"><a href="{{ url('candidate-master/uploaded_resume_list') }}">Uploaded
                            Resume List</a></li>

                    {{--  <li class="liwithmargin"><a href="{{ url('candidate-master/not-edited-resume') }}">Not Edited
                    Resume</a></li>  --}}
                </ul>
            </li>
        </ul>
        @if (Auth::user()->role == 'admin')
            <ul class="metismenu" id="menu" style="margin-top:-22px;">
                <li class="nav-label">Users</li>
                <li class="{{ Request::is('user*') ? 'mm-active' : '' }}"><a class="has-arrow ai-icon "
                        href="javascript:void()" aria-expanded="false">
                        <i data-feather="users"></i>
                        <span class="nav-text">Users</span>
                    </a>
                    <ul aria-expanded="false">
                        <li class="liwithmargin"><a href="{{ route('user.create') }}">Add New User</a></li>
                    </ul>
                </li>
            </ul>
        @endif
        <ul class="metismenu" id="menu" style="margin-top: -22px">
            <li class="nav-label">Sheet Section</li>
            <li>
                <a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                    <i data-feather="folder-plus"></i>
                    <span class="nav-text">Report</span>
                </a>
                <ul aria-expanded="false">
                    <h6 class="dropdown-header cnav-head">Report</h6>
                    <li class="liwithmargin">
                        <a href="{{ url('candidate-master/chrome-extension-report') }}">Chrome Extension Report
                        </a>
                    </li>
                </ul>
            </li>
        </ul>


        <ul class="metismenu" id="menu" style="margin-top: -22px">
            <li>
                <a class="has-search ai-icon" href="javascript:void()" aria-expanded="false">
                    <i class="feather" data-feather="search"></i>
                    <span class="nav-text">Contact Enquiry</span>
                </a>
                <ul aria-expanded="false">
                    <h6 class="dropdown-header cnav-head">Contact Enquiry</h6>
                    <li class="liwithmargin">
                        <a href="{{ url('candidate-master/contact-enquiry') }}">Contact Enquiry</a>
                    </li>
                </ul>
            </li>
        </ul>

        <ul class="metismenu" id="menu" style="margin-top: -22px">
            <li>
                <a class="has-user ai-icon" href="javascript:void()" aria-expanded="false">
                    <i class="feather" data-feather="user"></i>
                    <span class="nav-text">Website Setting </span>
                </a>
                <ul aria-expanded="false">
                    <h6 class="dropdown-header cnav-head">Website Setting</h6>
                    <li class="liwithmargin">
                        <a href="{{ url('candidate-master/member-profile-create') }}">Manage Team</a>
                    </li>
                    <li class="liwithmargin">
                        <a href="{{ url('candidate-master/manage-order') }}">Team List</a>
                    </li>
                    <li class="liwithmargin">
                        <a href="{{ url('candidate-master/finacial-Report') }}"> Finacial Report</a>
                    </li>
                    <li class="liwithmargin">
                        <a href="{{ url('candidate-master/investor-updates') }}"> Investor
                            Updates</a>
                    </li>
                    <li class="liwithmargin">
                        <a href="{{ url('candidate-master/investor-doc-list') }}"> Investor Doc</a>
                    </li>
                    <!-- <li class="liwithmargin">
                        <a href="{{ url('candidate-master/corporate-document') }}"> Coorporate Document</a>
                    </li> -->
                </ul>

            </li>
        </ul>
        <ul class="metismenu" id="menu" style="margin-top: -22px">
            <li>
                <a class="has-user ai-icon" href="javascript:void()" aria-expanded="false">
                    <i class="feather" data-feather="user"></i>
                    <span class="nav-text">New Candidate Import</span>
                </a>
                <ul aria-expanded="false">
                    <h6 class="dropdown-header cnav-head">New Candidate Import</h6>
                    <li class="liwithmargin">
                        <a href="{{ url('candidate-master/new-import-candidate') }}">Bulk Candidate Import</a>
                    </li>
                    <li class="liwithmargin">
                        <a href="{{ url('candidate-master/naukri-import-candidate') }}">Naukri
                            Response Import</a>
                    </li>
                </ul>

            </li>
        </ul>
        <ul class="metismenu" id="menu" style="margin-top: -22px">
            <li>
                <a class="has-arrow ai-icon {{ Request::is('candidate-master/nsdc-candidate-data*') ? 'mm-active' : '' }}"
                    href="javascript:void()" aria-expanded="false">
                    <i data-feather="award"></i>
                    <span class="nav-text">NSDC Candidate Data</span>
                </a>
                <ul aria-expanded="false"
                    class="{{ Request::is('candidate-master/nsdc-candidate-data*') ? 'mm-show' : '' }}">
                    <h6 class="dropdown-header cnav-head">NSDC Candidate Data</h6>
                    <li class="liwithmargin">
                        <a href="{{ url('candidate-master/nsdc-candidate-data') }}"
                            class="{{ Request::is('candidate-master/nsdc-candidate-data*') ? 'mm-active' : '' }}">Import
                            & Candidate List</a>
                    </li>
                </ul>
            </li>
        </ul>
        <ul class="metismenu" id="menu" style="margin-top: -22px">
            <li>
                <a class="has-user ai-icon" href="javascript:void()" aria-expanded="false">
                    <i class="feather" data-feather="user"></i>
                    <span class="nav-text">Generate Job Api Key Happiest Resume</span>
                </a>
                <ul aria-expanded="false">
                    <h6 class="dropdown-header cnav-head">Generate Key</h6>
                    <li class="liwithmargin">
                        <a href="{{ url('candidate-master/generate-api-key') }}">Generate API Key</a>
                    </li>
                </ul>

            </li>
        </ul>


        <ul class="metismenu" id="menu" style="margin-top: -22px">
            <li>
                <a class="has-user ai-icon" href="javascript:void()" aria-expanded="false">
                    <i class="feather" data-feather="user"></i>
                    <span class="nav-text">6 Month Old Data</span>
                </a>
                <ul aria-expanded="false">
                    <h6 class="dropdown-header cnav-head">6-month-old-data</h6>
                    <li class="liwithmargin">
                        <a href="{{ url('sixmonth-candidates-report') }}">
                            <i class="fa fa-envelope"></i>6-month-old-data
                        </a>
                    </li>
                </ul>

            </li>
        </ul>

    </div>
</div>
