@extends('master.master')
@section('title', 'Latest Updates')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #211713;
        color: white;
        width: 100%;
        padding: 15px 20px;
        margin-bottom: 20px;
        border-radius: 5px;
    }

    .heading h3{
       color: white;
       margin-bottom: 0;
    }

    .content-body {
        margin-left: 20px;
        margin-right: 20px;
        background-color: white;
        min-height: max-content !important;
    }

    [data-sidebar-style="full"][data-layout="vertical"] .menu-toggle .content-body {
        margin-left: 7rem;
    }

    [data-header-position="fixed"] .content-body {
        margin-top: 5.5rem;
        padding-top: 0;
    }
    .latest-text p{ 
         font-size: 13px;
         color: #1a1c25;
         font-weight: 400;
         margin: 0;
     }
     .latest-text-h4{
         border-bottom: 2px solid;
         border-image: linear-gradient(to right, #8f5f06, #ffcc70, #ffe1aa) 1;
         width: max-content;
         padding-bottom: 4px;
         margin-bottom: 5px;
         font-size: 14px; 
         display: flex; 
         gap: 10px; 
         align-items: center;
     }
     .latest-text h4{
         font-size: 14px;
     }
     .update-date{
         font-weight: 600 !important;
         font-size: 12px !important;
         text-align: right;
     }
     .section-content{
        padding: 0px 0px;
     }
     .latest-text{
        padding: 20px 0px;
        width: 90%;
        margin: auto;
     }
     .update-date{
        width: max-content;
        background: #d9a549;
        color: white;
        padding: 3px 20px;
        border-radius: 17px;
     }
     .latest-text-block{
        margin-top: 10px;
        border: 1px solid #e7e7e7;
        padding: 15px 20px;
        border-left: 3px solid gray;
        border-radius: 5px;
     }
</style>
<div class="content-body" style="min-height: max-content;">
    <div class="container-fluid first-section p-0 ">
        <div class="section-content">
            <div class="col-12 heading">
                <div class="d-flex gap-2 align-items-center justify-content-start">
                    <img src="https://png.pngtree.com/png-clipart/20250510/original/pngtree-3d-yellow-notification-bell-icon-for-alerts-and-reminders-png-image_20948837.png" width="50" />
                    <h3>Latest Updates</h3>
                </div>
                <p class="m-0 d-none d-md-block">New features, fixes, and improvements — all in one place.</p>
            </div>

            <div class="latest-text">
                @forelse($updates as $update)
                <div class="latest-text-block" style="border-left: 3px solid {{ $update->color_tag }};">
                    <div class="latest-text-h4">
                        <i class="fa-solid fa-location-arrow" style="color: rgb(24, 36, 50); transform: rotate(45deg);"></i>
                        <h4 class="m-0">{{ $update->title }}</h4> 
                        @if($update->created_at->diffInDays(now()) <= 7)
                        <span class="badge badge-success text-white" style="font-size: 9px; padding: 2px 6px;">NEW</span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-start row">
                        <p class="col-md-10 col-12">{{ $update->description }}</p>
                        <div class="col-md-2 col-12 text-right d-flex justify-content-end mt-2 mt-md-0">
                            <span class="update-date" style="background: {{ $update->color_tag }}; color: white;">
                                {{ date('d-m-y', strtotime($update->update_date)) }}
                            </span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center p-5">
                    <p class="text-muted">No updates recorded yet.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
