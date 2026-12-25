 <div class="deznav">
     <div class="deznav-scroll" style="margin-top:35px;">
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
                     <li class="liwithmargin"><a href="{{ url('nsdc/nsdc-dashboard') }}">Dashboard</a></li>
                 </ul>
             </li>
             <li class="nav-label">Users</li>
             <li class="{{ Request::is('user*') ? 'mm-active' : '' }}"><a class="has-arrow ai-icon "
                     href="javascript:void()" aria-expanded="false">
                     <i data-feather="users"></i>
                     <span class="nav-text">Users</span>
                 </a>
                 <ul aria-expanded="false">
                     <h6 class="dropdown-header cnav-head">Manage Team Section </h6>
                     <li class="liwithmargin"><a href="{{ route('user.index') }}"
                             class="{{ Request::is('user*') ? 'mm-active' : '' }}">My
                             Teams</a></li>
                     <!-- Admin Specific -->
                     @if (Auth::user()->role == 'admin')
                         <li class="liwithmargin"><a href="{{ route('user.create') }}">Add New
                                 User</a></li>
                     @endif
                 </ul>
             </li>
             <li class="nav-label">NSDC Section</li>
             <li><a class="has-arrow ai-icon " href="javascript:void()" aria-expanded="false">
                     <i data-feather="folder-plus"></i>
                     <span class="nav-text">Dashboard</span>
                 </a>
                 <ul aria-expanded="false">
                     <h6 class="dropdown-header cnav-head">NSDC Section </h6>
                     <li class="liwithmargin"><a href="{{ url('nsdc/add-user') }}">Add NSDC
                             Enquiry</a></li>
                     <li class="liwithmargin"><a href="{{ url('nsdc/nsdc-enquiry-list') }}">NSDC Enquiry List</a>
                     </li>
                     <li class="liwithmargin"><a href="{{ url('nsdc/nsdc-calling-sheet') }}">Upload Daily Calling
                             Sheet</a>
                     </li>
                 </ul>
             </li>

             <li class="nav-label">Report</li>
             <li><a class="has-arrow ai-icon " href="javascript:void()" aria-expanded="false">
                     <i data-feather="folder-plus"></i>
                     <span class="nav-text">Report</span>
                 </a>
                 <ul aria-expanded="false">
                     <h6 class="dropdown-header cnav-head">Report Section</h6>
                     <li class="liwithmargin"><a href="{{ url('nsdc/daily-lineup-report') }}">Daily Calling Sheet
                             Report</a>
                     </li>
                     <li class="liwithmargin"><a href="{{ url('nsdc/promotional-message') }}">promotional message</a>
                     </li>
                     <li class="liwithmargin"><a href="{{ url('nsdc/promotional-message-report') }}">promotional
                             message Report</a>
                     </li>
                 </ul>
             </li>
         </ul>

         <ul class="metismenu" id="menu" style="margin-top:-22px;">
             <li class="nav-label">Wati Sms Report</li>
             <li><a class="has-arrow ai-icon " href="javascript:void()" aria-expanded="false">
                     <i data-feather="folder-plus"></i>
                     <span class="nav-text">Sms Report</span>
                 </a>
                 <ul aria-expanded="false">
                     <h6 class="dropdown-header cnav-head">Wati Sms Report </h6>
                     <li class="liwithmargin"><a href="{{ url('nsdc-enquiry-list-for-wati') }}">NSDC Enquiry
                             List</a></li>
                     <li class="liwithmargin"><a href="{{ url('wati-sms-report') }}">Wati
                             Sms Report</a></li>
                     <li class="liwithmargin"><a href="{{ route('whatsapp.monitoring.report') }}">WhatsApp Message
                             Report</a></li>


                     <li class="liwithmargin"><a href="{{ url('/nsdc/email-log-report') }}">Bulk Email Report</a></li>
                 </ul>
             </li>
         </ul>


     </div>
 </div>
