@extends('partner_master.master')
@section('title', 'Recharge')
@section('content')

    {{-- Partner Recharge Card --}}
    <div class="wf-recharge-wrap">
        <div class="wf-recharge-card">
            <div class="container-fluid px-0">
                <div class="wf-recharge-head">
                    <div class="wf-recharge-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M13 2 3 14h7l-1 8 10-12h-7l1-8z" />
                        </svg>
                    </div>
                    <div>
                        <h5 class="wf-recharge-title">Recharge partner</h5>
                        <p class="wf-recharge-sub">Grant credits and set an access validity window.</p>
                    </div>
                </div>

                @if ($message = Session::get('error'))
                    <div class="alert alert-danger alert-dismissible fade in" role="alert">
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <strong>Error!</strong> {{ $message }}
                    </div>
                @endif

                @if ($message = Session::get('success'))
                    <div class="position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 320px;">
                        <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
                            <strong>Success!</strong> {{ $message }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('partner.recharge.store') }}" id="wfRechargeForm">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="wf-label">Partner</label>
                            <select name="partner_id" id="partner_id" class="form-control wf-input" required>
                                <option value="" disabled selected>Select partner</option>
                                @foreach ($partners as $partner)
                                    <option value="{{ $partner->id }}">{{ $partner->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label class="wf-label">Amount (₹)</label>
                            <input type="number" name="amount" id="wfAmount" class="form-control wf-input" min="1"
                                placeholder="e.g. 1000" value="{{ old('amount') }}">
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-12 form-group">
                            <label class="wf-label">Credits to allocate</label>
                            <input type="number" name="credits" id="wfCredits" class="form-control wf-input" min="1"
                                placeholder="e.g. 50" value="{{ old('credits') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label class="wf-label">Validity</label>
                            <input type="number" name="valid_days" id="wfValidDays" class="form-control wf-input"
                                min="1" value="30" value="{{ old('valid_days') }}">
                            <div class="wf-chip-row">
                                <button type="button" class="wf-chip" data-days="7">7d</button>
                                <button type="button" class="wf-chip" data-days="15">15d</button>
                                <button type="button" class="wf-chip active" data-days="30">30d</button>
                                <button type="button" class="wf-chip" data-days="60">60d</button>
                                <button type="button" class="wf-chip" data-days="90">90d</button>
                            </div>
                        </div>
                    </div>

                    <div class="wf-preview">
                        <span class="wf-preview-dot"></span>
                        <span>Valid until</span>
                        <strong id="wfValidUntil">—</strong>
                    </div>

                    <button type="submit" class="wf-submit">Recharge partner</button>
                </form>

            </div>
        </div>
    </div>

    <style>
        .wf-hint {
            font-size: 12px;
            color: #64748B;
            margin: 6px 0 0;
        }

        .wf-hint.wf-hint-warn {
            color: #E11D48;
            font-weight: 600;
        }

        .wf-recharge-wrap {
            top: 60px;
            padding: 4px;
            position: relative;
            z-index: 1;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .wf-recharge-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
            padding: 28px;
            width: 100%;
            max-width: 620px;
            box-sizing: border-box;
        }

        .wf-recharge-head {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 24px;
        }

        .wf-recharge-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #6366F1 0%, #14B8A6 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            flex-shrink: 0;
        }

        .wf-recharge-title {
            margin: 0;
            font-size: 17px;
            font-weight: 600;
            color: #1E293B;
        }

        .wf-recharge-sub {
            margin: 2px 0 0;
            font-size: 13px;
            color: #64748B;
        }

        .wf-label {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
            display: block;
        }

        .wf-input {
            border: 1.5px solid #E2E8F0;
            border-radius: 10px;
            height: 44px;
            font-size: 14px;
            color: #1E293B;
            padding: 0 14px;
        }

        .wf-input:focus {
            border-color: #6366F1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
            outline: none;
        }

        .wf-chip-row {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }

        .wf-chip {
            border: 1.5px solid #E2E8F0;
            background: #F8FAFC;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 999px;
            cursor: pointer;
            transition: all .15s ease;
        }

        .wf-chip:hover {
            border-color: #6366F1;
            color: #4F46E5;
        }

        .wf-chip.active {
            background: #EEF2FF;
            border-color: #6366F1;
            color: #4F46E5;
        }

        .wf-preview {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #F0FDFA;
            border: 1px solid #CCFBF1;
            border-radius: 10px;
            padding: 10px 14px;
            margin: 18px 0 22px;
            font-size: 13px;
            color: #0D9488;
        }

        .wf-preview-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #14B8A6;
            display: inline-block;
        }

        .wf-preview strong {
            color: #0F766E;
            margin-left: auto;
            font-size: 14px;
        }

        .wf-submit {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #6366F1 0%, #4F46E5 100%);
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity .15s ease;
        }

        .wf-submit:hover {
            opacity: .92;
        }

        @media (max-width: 576px) {
            .wf-recharge-card {
                padding: 20px;
            }
        }
    </style>

    <script>
        $(document).ready(function() {
            $('#partner_id').on('change', function() {
                let partnerId = $(this).val();

                $.ajax({
                    url: '/partner-recharge/' + partnerId,
                    type: 'GET',
                    success: function(response) {
                        if (response.status) {
                            $('#wfValidDays').val(response.data.validity);
                            $('#wfAmount').val(response.data.amount);
                            $('#wfCredits').val(response.data.credits);
                        } else {
                            $('#wfValidDays').val('');
                            $('#wfAmount').val('');
                            $('#wfCredits').val('');
                        }
                    }
                });
            });
        });


        $(function() {
            function formatDate(d) {
                var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                return d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
            }

            function updatePreview() {
                var days = parseInt($('#wfValidDays').val(), 10) || 0;
                var target = new Date();
                target.setDate(target.getDate() + days);
                $('#wfValidUntil').text(formatDate(target));
            }

            function updateBalanceHint() {
                var opt = $('#wfFranchise option:selected');
                var balance = parseFloat(opt.data('balance'));
                if (!isNaN(balance)) {
                    $('#wfFranchiseBalance').text('Available: ₹' + balance.toLocaleString('en-IN'));
                }
            }

            function checkAmount() {
                var balance = parseFloat($('#wfFranchise option:selected').data('balance'));
                var amount = parseFloat($('#wfAmount').val()) || 0;
                if (!isNaN(balance) && amount > balance) {
                    $('#wfFranchiseBalance').addClass('wf-hint-warn').text('Amount exceeds available balance (₹' +
                        balance.toLocaleString('en-IN') + ')');
                } else {
                    $('#wfFranchiseBalance').removeClass('wf-hint-warn');
                    updateBalanceHint();
                }
            }

            $('#wfFranchise').on('change', function() {
                updateBalanceHint();
                checkAmount();
            });

            $('#wfAmount').on('input', checkAmount);

            $('.wf-chip').on('click', function() {
                $('.wf-chip').removeClass('active');
                $(this).addClass('active');
                $('#wfValidDays').val($(this).data('days'));
                updatePreview();
            });

            $('#wfValidDays').on('input change', updatePreview);

            updatePreview();
        });
    </script>

@endsection
