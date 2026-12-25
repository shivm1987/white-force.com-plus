<div class="modal-header custom-modal-header">

    <div class="col-sm-12">
        <h3>Enter Candidate Information</h3>
        <small>Enter Passbook, Aadhar and Pan Information</small>
    </div>


</div>
<div class="modal-body custom-modal-body" id="modal-body">
    <form action="{{ url('set-joining-details') }}" id="joiningdetailsform" method="post" class="p-5">
        @csrf
        <input type="hidden" name="pipeline" value="{{ $pipeline }}">
        <input type="hidden" name="previous_stage" value="{{ $previous_stage }}">

        @if(in_array(Auth::user()->software_category, OFFROLE_CATEGORY()))
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label">Aadhar Number <span class="text-danger">*</span></label>
            <div class="col-sm-9">
                <input type="text" class="form-control" placeholder="Enter 12 Digit Aadhar Number"
                    name="aadhar_number" id="aadhar_number" maxlength="12" minlength="12" required>
            </div>
        </div>
        @endif


<div class="mb-3 row">
    <label class="col-sm-3 col-form-label">Management Fees</label>
    <div class="col-sm-9">
        <select class="form-control" name='management_fee' required id="management_fee" onchange="change(this.value)">
            <option value="" disabled selected>Select Percentage</option>
            <option value="0" {{ $position->position->management_fee == '0' ? 'selected' : '' }}>Flat Amount
            </option>
            <option value="2" {{ $position->position->management_fee == '2' ? 'selected' : '' }}>2%</option>
            <option value="3" {{ $position->position->management_fee == '3' ? 'selected' : '' }}>3%</option>
            <option value="4" {{ $position->position->management_fee == '4' ? 'selected' : '' }}>4%</option>
            <option value="5" {{ $position->position->management_fee == '5' ? 'selected' : '' }}>5%</option>
            <option value="6" {{ $position->position->management_fee == '6' ? 'selected' : '' }}>6%</option>
            <option value="6.5" {{ $position->position->management_fee == '6.5' ? 'selected' : '' }}>6.5%</option>
            <option value="7" {{ $position->position->management_fee == '7' ? 'selected' : '' }}>7%</option>
            <option value="7.33"
                {{ $position->position->management_fee == '7.33' ? 'selected' : '' }}>7.33%
            </option>
            <option value="7.5" {{ $position->position->management_fee == '7.5' ? 'selected' : '' }}>7.5%</option>
            <option value="8" {{ $position->position->management_fee == '8' ? 'selected' : '' }}>8%</option>
            <option value="8.33" {{ $position->position->management_fee == '8.33' ? 'selected' : '' }}>8.33%</option>
        </select>
    </div>
</div>
<div class="mb-3 row" id="flat">
    <label class="col-sm-3 col-form-label">Flat Amount </label>
    <div class="col-sm-9">
        <input type="number" class="form-control" name="flat_amount" id="flat_amount"
            value="{{ $position->position->flat_amount ?? '0' }}">
    </div>
</div>
<div class="mb-3 row">
    <label class="col-sm-3 col-form-label">Offer Letter </label>
    <div class="col-sm-9">
        <input type="file" class="form-control" name="offerLetter" id="offerLetter"
            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,">
    </div>
</div>
{{-- <div class="mb-3 row">

            <label class="col-sm-3 col-form-label">UAN/ESIC No</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" placeholder="Enter UAN / ESIC Number" name="uan_esic"
                    id="uan_esic">
            </div>
        </div> --}}
{{-- <div class="mb-3 row">

            <label class="col-sm-3 col-form-label">Payroll</label>
            <div class="col-sm-9">
                <select name="is_payroll" id="is_payroll" class="form-control">
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>
            </div>
        </div>
        <div class="mb-3 row">

            <label class="col-sm-3 col-form-label">Company Type</label>
            <div class="col-sm-9">
                <select name="company_type" id="company_type" class="form-control">
                    <option value="temp">Temp</option>
                    <option value="it">IT</option>
                    <option value="onetime">One Time</option>
                </select>
            </div>
        </div> --}}
</form>
</div>

<div class="modal-footer">
    <button class="btn btn-primary w-100" onclick="saveJoinedDetails()">Save Offerd Details</button>
</div>

<script src="{{ url('assets') }}/vendor/jquery-validation/jquery.validate.min.js"></script>
<script>
    $(document).ready(function() {
        $.validator.addMethod("verhoeffAadhaar", function(value, element) {
            if (this.optional(element)) {
                return true;
            }
            var d = [
                [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                [1, 2, 3, 4, 0, 6, 7, 8, 9, 5],
                [2, 3, 4, 0, 1, 7, 8, 9, 5, 6],
                [3, 4, 0, 1, 2, 8, 9, 5, 6, 7],
                [4, 0, 1, 2, 3, 9, 5, 6, 7, 8],
                [5, 9, 8, 7, 6, 0, 4, 3, 2, 1],
                [6, 5, 9, 8, 7, 1, 0, 4, 3, 2],
                [7, 6, 5, 9, 8, 2, 1, 0, 4, 3],
                [8, 7, 6, 5, 9, 3, 2, 1, 0, 4],
                [9, 8, 7, 6, 5, 4, 3, 2, 1, 0]
            ];
            var p = [
                [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                [1, 5, 7, 6, 2, 8, 3, 0, 9, 4],
                [5, 8, 0, 3, 7, 9, 6, 1, 4, 2],
                [8, 9, 1, 6, 0, 4, 3, 5, 2, 7],
                [9, 4, 5, 3, 1, 2, 6, 8, 7, 0],
                [4, 2, 8, 6, 5, 7, 3, 9, 0, 1],
                [2, 7, 9, 3, 8, 0, 6, 4, 1, 5],
                [7, 0, 4, 6, 9, 1, 3, 2, 5, 8]
            ];

            var aadhaar = value.replace(/\s+/g, "");
            if (!/^[2-9]{1}[0-9]{11}$/.test(aadhaar)) {
                return false;
            }

            var c = 0;
            var invertedArray = aadhaar.split("").reverse().map(Number);
            for (var i = 0; i < invertedArray.length; i++) {
                c = d[c][p[i % 8][invertedArray[i]]];
            }
            return c === 0;
        }, "Please enter a valid 12-digit Aadhaar number.");

        $("#joiningdetailsform").validate({
            rules: {
                management_fee: "required",
                offerLetter: "required",
                flat_amount: "required",
                @if(in_array(Auth::user()->software_category, OFFROLE_CATEGORY()))
                aadhar_number: {
                    required: true,
                    digits: true,
                    minlength: 12,
                    maxlength: 12,
                    verhoeffAadhaar: true,
                    remote: {
                        url: "{{ url('validate-aadhar') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            aadhar_number: function() {
                                return $("#aadhar_number").val();
                            }
                        }
                    }
                }
                @endif
            },
            messages: {
                management_fee: "Please Select Management Fee.",
                offerLetter: "Please Update Offer Letter.",
                flat_amount: "Please Enter Flat Amount.",
                @if(in_array(Auth::user()->software_category, OFFROLE_CATEGORY()))
                aadhar_number: {
                    required: "Aadhaar number is mandatory.",
                    digits: "Aadhaar number must contain digits only.",
                    minlength: "Aadhaar number must be exactly 12 digits.",
                    maxlength: "Aadhaar number must be exactly 12 digits.",
                    remote: "Invalid Aadhaar number (Verhoeff checksum failed)."
                }
                @endif
            }
        });

    });

    var management_fee = document.querySelector('#management_fee');
    var flat_amount = document.querySelector('#flat_amount');
    var flat = document.querySelector('#flat');

    function enable() {
        if (management_fee.value != 0) {
            flat.classList.add('collapse');
        }
    }
    enable();

    function change(e) {
        if (e == 0) {
            flat.classList.remove('collapse');
        } else {
            flat_amount.value = 0;
            flat.classList.add('collapse');

        }
    }
</script>
