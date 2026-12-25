<style>
    .dot {
        width: 35px;
        background: #ded7dc;
        font-size: 18px;
        color: #f20a95;
        border-radius: 15%;
        display: inline-block;
        font-weight: bold;
        text-align: center;
    }

    body,
    html {
        font-family: 'Lato', monospace;
        font-size: ~'calc(1rem + 1vw)';
    }

    .label__checkbox {
        display: none;
    }

    .label__check {
        display: inline-block;
        border-radius: 50%;
        border: 5px solid rgba(0, 0, 0, 0.1);
        background: white;
        vertical-align: middle;
        margin-right: 20px;
        width: 2em;
        height: 2em;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: border .3s ease;

        i.icon {
            opacity: 0.2;
            font-size: ~'calc(1rem + 1vw)';
            color: transparent;
            transition: opacity .3s .1s ease;
            -webkit-text-stroke: 3px rgba(0, 0, 0, .5);
        }

        &:hover {
            border: 5px solid rgba(0, 0, 0, 0.2);
        }
    }

    .label__checkbox:checked+.label__text .label__check {
        animation: check .5s cubic-bezier(0.895, 0.030, 0.685, 0.220) forwards;

        .icon {
            opacity: 1;
            transform: scale(0);
            color: white;
            -webkit-text-stroke: 0;
            animation: icon .3s cubic-bezier(1.000, 0.008, 0.565, 1.650) .1s 1 forwards;
        }
    }

    .center {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    @keyframes icon {
        from {
            opacity: 0;
            transform: scale(0.3);
        }

        to {
            opacity: 1;
            transform: scale(1)
        }
    }

    @keyframes check {
        0% {
            width: 1.5em;
            height: 1.5em;
            border-width: 5px;
        }

        10% {
            width: 1.5em;
            height: 1.5em;
            opacity: 0.1;
            background: rgba(0, 0, 0, 0.2);
            border-width: 15px;
        }

        12% {
            width: 1.5em;
            height: 1.5em;
            opacity: 0.4;
            background: rgba(0, 0, 0, 0.1);
            border-width: 0;
        }

        50% {
            width: 2em;
            height: 2em;
            background: #00d478;
            border: 0;
            opacity: 0.6;
        }

        100% {
            width: 2em;
            height: 2em;
            background: #00d478;
            border: 0;
            opacity: 1;
        }
    }
</style>

<style>
    .checkbox-wrapper-40 {
        --borderColor: #48c;
        --borderWidth: .125em;
    }

    .checkbox-wrapper-40 label {
        display: block;
        max-width: 100%;
        margin: 0 auto;
    }

    .checkbox-wrapper-40 input[type=checkbox] {
        -webkit-appearance: none;
        appearance: none;
        vertical-align: middle;
        background: #fff;
        font-size: 1.8em;
        border-radius: 0.125em;
        display: inline-block;
        border: var(--borderWidth) solid var(--borderColor);
        width: 1em;
        height: 1em;
        position: relative;
    }

    .checkbox-wrapper-40 input[type=checkbox]:before,
    .checkbox-wrapper-40 input[type=checkbox]:after {
        content: "";
        position: absolute;
        background: var(--borderColor);
        width: calc(var(--borderWidth) * 3);
        height: var(--borderWidth);
        top: 50%;
        left: 10%;
        transform-origin: left center;
    }

    .checkbox-wrapper-40 input[type=checkbox]:before {
        transform: rotate(45deg) translate(calc(var(--borderWidth) / -2), calc(var(--borderWidth) / -2)) scaleX(0);
        transition: transform 200ms ease-in 200ms;
    }

    .checkbox-wrapper-40 input[type=checkbox]:after {
        width: calc(var(--borderWidth) * 5);
        transform: rotate(-45deg) translateY(calc(var(--borderWidth) * 2)) scaleX(0);
        transform-origin: left center;
        transition: transform 200ms ease-in;
    }

    .checkbox-wrapper-40 input[type=checkbox]:checked:before {
        transform: rotate(45deg) translate(calc(var(--borderWidth) / -2), calc(var(--borderWidth) / -2)) scaleX(1);
        transition: transform 200ms ease-in;
    }

    .checkbox-wrapper-40 input[type=checkbox]:checked:after {
        width: calc(var(--borderWidth) * 5);
        transform: rotate(-45deg) translateY(calc(var(--borderWidth) * 2)) scaleX(1);
        transition: transform 200ms ease-out 200ms;
    }

    .checkbox-wrapper-40 input[type=checkbox]:focus {
        outline: calc(var(--borderWidth) / 2) dotted rgba(0, 0, 0, 0.25);
    }
</style>

<?php use Illuminate\Support\Facades\Auth; ?>
@if (count($nsdcenquirys))
    @foreach ($nsdcenquirys as $i => $nsdcenquiry)
        <div class="card"
            style="border-top: 1px solid #EB8153; border-right: 1px solid #EB8153; border-left: 1px solid #EB8153; border-radius:10px !important;">

            <div class="checkbox-wrapper-40" style="padding: 6px 8px">
                <label>
                    <input type="checkbox" name="ids[]" value="{{ $nsdcenquiry->id }}">
                    <span class="checkbox"></span>
                </label>
            </div>


            <div class="d-flex justify-content-between card-header">

                <div class="d-flex" style="margin-top: 5px;">
                    <div class="client_logoDiv" id="client_logoDiv">
                        <img class="" id="client_logo_img"
                            src="https://white-force.com/plus/assets/user-placeholder.png" alt="no image"
                            style="width: 45px;">
                    </div>

                    <div class="positionHeading mx-2">
                        <h5>Name:{{ ucfirst($nsdcenquiry->name ?? 'Na') }}</h5>

                        <div class="d-flex align-items-center ">
                            <h6 class="heading" style="color:#28044d !important;line-height: 16px;">
                                Email :<span class="text-primary"> {{ $nsdcenquiry->email ?? '-' }}</span>
                                &nbsp;
                            </h6>
                        </div>
                    </div>
                </div>

                <div class="flex-shrink-0 ms-2">
                    <ul class="list-inline mb-0 font-size-16 d-flex justify-content-between align-items-center">
                        @if ($nsdcenquiry->status == 4)
                            <li class="list-inline-item"><b>Hot Day</b>
                                <span class="dot">
                                    {{ Carbon\Carbon::parse($nsdcenquiry->hot_date)->diffInDays(Carbon\Carbon::now()) }}
                                </span>
                            </li>
                        @endif

                        <li class="list-inline-item" style="flex: 1;">
                            <div>
                                <select name="status" class="form-control status-dropdown"
                                    id="status_{{ $nsdcenquiry->id }}"
                                    onchange="changeStatus(this.value, {{ $nsdcenquiry->id }});">
                                    <option value="">Status</option>

                                    @foreach ($nsdc_status as $value)
                                        <option value="{{ $value->id }}"
                                            {{ $nsdcenquiry->status == $value->id ? 'selected' : '' }}>
                                            {{ $value->name }}
                                        </option>
                                    @endforeach
                                </select>


                                <input type="hidden" value="{{ $nsdcenquiry->id }}" name="EnqId" id="EnqId">
                            </div>
                        </li>

                        <li class="list-inline-item" style="flex: 1; text-align: right;">
                            <div class="dropdown">
                                <a style="font-weight: 500; width: 133px; line-height: initial;"
                                    class="dropdown-toggle font-size-16 btn btn-primary" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true">
                                    <i class="fa fa-check-square"></i> Action
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <center>

                                        <a href="{{ url('nsdc/edit-nsdc-enq', $nsdcenquiry->id) }}"
                                            class="dropdown-item">Edit</a>
                                        <a href="{{ url('nsdc/delete-nsdc-enq', $nsdcenquiry->id) }}"
                                            style="color: #7E7E7E;">Delete</a>
                                        <a href="javascript:void(0);"
                                            onclick="Remark('{{ url('nsdc/nsdc-remark', $nsdcenquiry->id) }}')"
                                            class="dropdown-item">Remark</a>

                                        <a href="javascript:void(0);"
                                            onclick="statusHistory('{{ url('nsdc-status-history', $nsdcenquiry->id) }}')"
                                            class="dropdown-item">status history</a>
                                    </center>
                                </div>
                            </div>
                        </li>

                    </ul>
                </div>

            </div>

            <div class="card-body" style="border-bottom: 1px solid #EB8153; border-radius:10px;">
                <div class="row">
                    <div class="col-sm-4 mb-sm-0 mb-3 d-flex">
                        <div class="dt-icon bgl-info me-3">
                            <strong><i class="flaticon-032-briefcase text-black"
                                    style="font-size: larger;"></i></strong>
                        </div>
                        <div>
                            <h6 class="text-dark">Contact</h6>
                            <p class="mb-0 pt-1 font-w500 text-black">{{ $nsdcenquiry->contact ?? '-' }} </p>
                        </div>
                    </div>
                    <div class="col-sm-4 mb-3 d-flex">
                        <div class="dt-icon me-3 bgl-danger">

                            <strong><i class="flaticon-055-cube text-black" style="font-size: larger;"></i></strong>
                        </div>
                        <div>
                            <h6 class="text-dark">Course</h6>
                            <p class="mb-0 pt-1 font-w500 text-black">
                                {{ $nsdcenquiry->course ?? '-' }}
                            </p>
                        </div>

                    </div>
                    <div class="col-sm-4 mb-sm-0 mb-3 d-flex">
                        <div class="dt-icon bgl-primary me-3">
                            <strong><i class="flaticon-381-location text-black" style="font-size: larger;"></i></strong>
                        </div>
                        <div>
                            <h6 class="text-dark">Added From </h6>
                            <p class="mb-0 pt-1 font-w500 text-black">{{ $nsdcenquiry->enquiry_from }}
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-4  mb-3 d-flex">
                        <div class="dt-icon me-3 bgl-success">

                            <strong><i class="flaticon-068-pencil text-black"></i></strong>
                        </div>
                        <div>
                            <h6 class="text-dark">Added By</h6>
                            <p class="mb-0 pt-1 font-w500 text-black">
                                {{ $nsdcenquiry->findUserGet->name ?? '-' }}
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-4 mb-3  d-flex ">
                        <div class="dt-icon bgl-secondary me-3">
                            <strong><i class="flaticon-147-medal text-black" style="font-size: larger;"></i></strong>
                        </div>
                        <div>
                            <h6 class="text-dark">Education</h6>
                            <p class="mb-0 pt-1 font-w500 text-black">
                                {{ $nsdcenquiry->education ?? '-' }} </p>
                        </div>
                    </div>
                    <div class="col-sm-4 mb-sm-0 d-flex ">
                        <div class="dt-icon bgl-warning me-3">
                            <strong><i class="flaticon-381-notepad-2 text-black"
                                    style="font-size: larger;"></i></strong>
                        </div>
                        <div>
                            <h6 class="text-dark">Create Date</h6>
                            <p>
                                {{ $nsdcenquiry->created_at->format('d M, Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    @endforeach

    {{ $nsdcenquirys->appends($_GET)->links() }}
@else
    <div class="card">
        @include('master.404')
    </div>
@endif

<script>
    $(document).ready(function() {
        $('#selectAll').on('click', function() {
            $('input[name="ids[]"]').prop('checked', this.checked);
        });

        $('#sendSmsBtn').one('click', function() {

            $(this).prop('disabled', true);

            let ids = [];

            $('input[name="ids[]"]:checked').each(function() {
                ids.push($(this).val());
            });

            if (ids.length === 0) {
                alert('Please select at least one checkbox');
                $(this).prop('disabled', false);
                return;
            }

            $.ajax({
                url: "{{ route('send.sms') }}",
                type: "POST",
                data: {
                    ids: ids,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    alert('SMS Sent Successfully');
                    location.reload();
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    $('#sendSmsBtn').prop('disabled', false);
                }
            });

        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#selectAll').on('click', function() {
            $('input[name="ids[]"]').prop('checked', this.checked);
        });

        $('#sendEmailBtn').one('click', function() {

            $(this).prop('disabled', true);

            let ids = [];

            $('input[name="ids[]"]:checked').each(function() {
                ids.push($(this).val());
            });

            if (ids.length === 0) {
                alert('Please select at least one checkbox');
                $(this).prop('disabled', false);
                return;
            }

            $.ajax({
                url: "{{ url('send-bulk-email-nsdc') }}",
                type: "POST",
                data: {
                    ids: ids,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    alert('email Sent Successfully');
                    location.reload();
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    $('#sendEmailBtn').prop('disabled', false);
                }
            });

        });
    });
</script>

<script>
    function updateCountValue(count) {
        $('#totalCountDiv').html('<h4>Total: ' + count + '</h4>');
    }

    @if ($nsdcenquirys->isNotEmpty())
        updateCountValue({{ $nsdcenquirys->total() }});
    @endif
</script>



<script>
    function changeStatus(status, EnqId) {
        $.ajax({
            url: 'nsdc-status-change',
            method: 'POST',
            data: {
                status: status,
                EnqId: EnqId,
                _token: '{{ csrf_token() }}' // Correctly wrap the CSRF token
            },
            success: function(response) {
                alert('Status updated successfully');
                window.location.reload(); // Reload the page to reflect changes
            },
            error: function(xhr, status, error) {
                console.error('Error updating status:', error);
            }
        });
    }
</script>
