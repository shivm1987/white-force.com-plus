<style>
    ::-webkit-scrollbar {
        width: 10px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    ::-webkit-scrollbar-thumb {
        background: #888;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    .card {
        border: 1px dashed rgba(0, 0, 0, 0.125) !important;
    }


    .myCard {
        padding: 10px !important;
        border-radius: 6px !important;
        color: #ec815e !important;
        background: #f2f7fa70 !important;

        height: auto !important;
        box-shadow: none;
        position: relative;
        transition: all 0.2s;

        &:hover {
            border-color: #c4d1e1;
            box-shadow: 0 4px 10px -4px rgba(0, 0, 0, 0.15);
            transform: translate(-4px, -4px);
        }
    }

    .card__image {
        border-radius: 0.25em;
        height: 6em;
        min-width: 6em;
    }

    .card__content {
        flex: auto;
        padding: 0 1em;
    }

    .card h2 {
        font-weight: 700;
        margin: 0;
    }

    .card p {
        color: #546e7a;
        margin: 0;
    }
</style>
<style>
    .client_logoDiv {
        width: 75px;
        height: 75px;
        background: #f1f1f1;
        border-radius: 10px;
        margin: 0;
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 1px dashed #00000049;
        padding: 8px;
    }

    .client_logoDiv img {
        max-width: 100%;
        max-height: 100%;
        border-radius: 10px;
    }

    .candidate_img {
        width: 96px;
        height: 96px;
    }

    .candidate_img img {
        max-width: 100%;
        max-height: 100%;
    }

    .openModal button i {
        font-size: 20px;
    }

    .footer_details {
        background-color: rgb(228, 230, 230);
        border-radius: 5px;
    }

    .footer_details p {
        font-size: 12px;
    }

    .candidate_details span {
        display: flex;
        justify-content: center;

    }

    .tooltip {
        position: relative;
        display: inline-block;
        border-bottom: 1px dotted black;
    }

    .tooltip .tooltiptext {
        visibility: hidden;
        width: 120px;
        background-color: black;
        color: #fff;
        text-align: center;
        border-radius: 6px;
        padding: 5px 0;
        position: absolute;
        z-index: 1;
        bottom: 100%;
        left: 50%;
        margin-left: -60px;
    }

    .tooltip:hover .tooltiptext {
        visibility: visible;
    }


    .modal-body {
        max-height: 70vh;
        overflow-y: auto;
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<div class="modal-dialog modal-lg">
    <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header">
            <h4 class="modal-title">Detailds OF Candidates</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <!-- Modal body -->
        <div class="modal-body">
            @foreach ($candidates as $candidate)
                <div class="card">
                    <div class="d-flex justify-content-between card-header">
                        <div class="d-flex" style="margin-top: 5px;">
                            <div class="client_logoDiv" id="client_logoDiv">
                                <img class="" id="client_logo_img"
                                    src="http://localhost/whiteforceplus/assets/user-placeholder.png" alt="no image">
                            </div>

                            <div class="positionHeading mx-2">
                                <h5>{{ $candidate->name ?? '-' }}
                                    <small
                                        style="color: #3e2828;
                                        font-size: 11px;
                                        margin-left: 4px;"><span
                                            class="badge badge-success">Extension(Job Hai)</span></small>
                                </h5>


                                <div class="d-flex align-items-center ">
                                    <h6 class="heading" style="color:#28044d !important;line-height: 16px;">
                                        Mobile:
                                        <span class="text-primary"> {{ $candidate->mobile ?? '-' }}</span> &nbsp;

                                        Email :<span class="text-primary"> {{ $candidate->email ?? '-' }}</span>
                                        &nbsp;
                                    </h6>
                                </div>
                                <div class="d-flex align-items-center ">
                                    <h6 class="postedDate">
                                        <i class="fa fa-user-o" aria-hidden="true"></i>&nbsp;
                                        {{ $candidate->current_location ?? '-' }}
                                    </h6>
                                    &nbsp;
                                    &nbsp;
                                    <h6 class="postedDate">
                                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                                        {{ $candidate->created_at->format('d M, Y') }}
                                    </h6>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>



    </div>
</div>
