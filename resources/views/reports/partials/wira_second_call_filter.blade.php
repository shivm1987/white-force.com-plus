{{-- "2nd Call Result" filter in the WIRA report filter form --}}
<div class="col-xl-2 col-md-6">
    <label class="rc-field-lbl">2nd Call Result</label>
    <select name="second_call" class="rc-input">
        <option value="">All</option>
        @foreach (\App\Services\WiraInterviewConfirmationService::REPORT_FILTERS as $value => $text)
            <option value="{{ $value }}" {{ request('second_call') === $value ? 'selected' : '' }}>{{ $text }}</option>
        @endforeach
    </select>
</div>
