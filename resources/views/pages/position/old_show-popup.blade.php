<style>
    /* Chrome, Edge, Safari */
    .popup-text::-webkit-scrollbar {
        width: 4px; /* VERY THIN */
    }
    
    .popup-text::-webkit-scrollbar-track {
        background: rgba(0,0,0,0.1);
    }
    
    .popup-text::-webkit-scrollbar-thumb {
        background: rgba(0,0,0,0.2); /* light minimal */
        border-radius: 10px;
    }
    
    /* Optional: slightly visible on hover */
    .popup-text:hover::-webkit-scrollbar-thumb {
        background: rgba(0,0,0,0.4);
    }
    
    .popup-text{
        padding: 20px 25px;
        overflow-y: auto;
        max-height: 450px;
    }
    
    .popup-heading{
        padding: 18px 25px;
        background: #1a1c25;
        position: relative;
        width: 100%;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
    } 
    
    .popup-heading h3{
        width: max-content;
        margin: 0;
        color: white;
        font-size: 20px;
        font-weight: 500;
    }
    
    .close-btn {
        position: absolute;
        right: 20px;
        top: 15px;
        font-size: 30px;
        cursor: pointer;
        color: white;
        line-height: 1;
    }
    
    .popup-text p{
        font-size: 13px;
        color: #1a1c25;
        font-weight: 400;
        margin-bottom: 0;
    }
    .popup-text h4{
        border-bottom: 2px solid;
        border-image: linear-gradient(to right, #8f5f06, #ffcc70, #ffe1aa) 1;
        width: max-content;
        padding-bottom: 4px;
        font-size: 14px;
        margin-top: 5px;
        margin-bottom: 8px;
    }
    .update-date{
        font-weight: 600 !important;
        font-size: 12px !important;
        text-align: right;
        white-space: nowrap;
    }
</style>

<div class="d-flex justify-content-between align-items-center popup-heading">
    <div class="d-flex align-items-center gap-3">
        <img src="https://static.vecteezy.com/system/resources/thumbnails/069/444/507/small/3d-render-refresh-png.png" width="40" />
        <h3 class="text-white"> New Update Available</h3>
    </div>
    <span class="close-btn text-white" onclick="closeUpdatePopup();">&times;</span>
</div>

<div class="popup-text">
    @forelse($updates as $update)
    <div class="mb-4 p-3" style="border-left: 4px solid {{ $update->color_tag }}; background: #fcfcfc; border-radius: 4px; border-top: 1px solid #f0f0f0; border-right: 1px solid #f0f0f0; border-bottom: 1px solid #f0f0f0;">
        <h4 style="font-size: 14px;">{{ $update->title }}</h4>
        <div class="d-flex justify-content-between align-items-start">
            <p class="col-10 ps-0 text-dark">{{ $update->description }}</p>
            <p class="col-2 text-right update-date text-muted">{{ date('d-m-y', strtotime($update->update_date)) }}</p>
        </div>
    </div>
    @empty
    <div style="padding: 30px; text-align: center;">
        <p class="text-muted">No new updates currently available.</p>
    </div>
    @endforelse
</div>