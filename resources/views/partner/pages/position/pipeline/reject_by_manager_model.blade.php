<div class="modal-header custom-modal-header">
    <div class="col-sm-12">
        <h3>Reject Candidate</h3>
        <small>You can reject candidate by filling this form</small>
    </div>
</div>
<div class="modal-body custom-modal-body" id="modal-body">
    <form action="{{ url('reject-candidate-by-manager') }}" method="post" class="p-5">
        @csrf
        <input type="hidden" name="pipeline_id" value="{{ $pipelineId }}">
       
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label">Candidate<small style="color:red">*</small></label>
            <div class="col-sm-9">
                <input type="text" class="form-control" 
                     value="{{ $pipelineData->candidate->name }}"
                    readonly>
            </div>
        </div>
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label">Rejection Reason <small style="color:red">*</small></label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="rejected_reason"
                    placeholder="Enter Reason" value=""
                    required>
            </div>
        </div>
        
        <div class="modal-footer">
            <button class="btn btn-primary w-100" type="submit">Submit</button>
        </div>
        {{-- <button style="display:none" id="scheduleInterviewBtn"
            type="submit"></button> --}}
    </form>
</div>



<script
    src="{{ url('assets') }}/vendor/jquery-validation/jquery.validate.min.js">
</script>
