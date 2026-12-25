{{--  <tbody>
    @foreach($interviews as $key => $interview)
    <tr>
        <td>{{ $key + 1 }}</td>
        <td><strong>{{ (!empty($interview->position) && !empty($interview->position->findClientGet)) ? $interview->position->findClientGet->name : '' }}</strong></td>
        <td><strong>{{ !empty($interview->position) ? $interview->position->position_name : '' }}</strong></td>
       <td><a href="{{ url('position/pipeline',$interview->position->id) }}">{{ !empty($interview->candidate) ? $interview->candidate->name : '' }}</a></td>
        <td>{{ !empty($interview->candidate) ? $interview->candidate->mobile : '' }}</td>
        <td>{{ $interview->interview_date }}</td>
        <td>{{ strtoupper($interview->stage) }}</td>
        <!-- <td>0</td> -->
        <td>{{ !empty($interview->position_owner) ? $interview->position_owner->name : '' }}</td>
        <td>{{ !empty($interview->pco) ? $interview->pco->name : '' }}</td>
        <td>{{ !empty($interview->position->locations) ? $interview->position->locations : '' }}</td>
        @php
        $chats = DB::table('pipeline_remarks')->where('pipeline_id', $interview->id)->first();
        @endphp
        @if(isset($chats))
        <td><span class="badge badge-success mb-2" style="cursor: pointer;"
            onclick="openchat({{ $interview->id }})">✔ Added</span></td>
        @else
        <td><span class="badge badge-primary mb-2" style="cursor: pointer;"
            onclick="openchat({{ $interview->id }})">+Add Remark</span></td>
        @endif
    </tr>
    @endforeach
</tbody>  --}}

<tbody>
    @foreach($interviews as $key => $interview)
    <tr>
        <td>{{ $key + 1 }}</td>

        <td>
            <strong>
                {{ optional(optional($interview->position)->findClientGet)->name
                }}
            </strong>
        </td>

        <td>
            <strong>{{ optional($interview->position)->position_name }}</strong>
        </td>

        <td>
            <a
                href="{{ url('position/pipeline',$interview->position->id ?? 0) }}">
                {{ optional($interview->candidate)->name }}
            </a>
        </td>


        <td>{{ optional($interview->candidate)->mobile }}</td>
        <td>{{ optional($interview->candidate)->aadhar_card ?? '—' }}</td>
        <td>{{ $interview->interview_date }}</td>
        <td>{{ strtoupper($interview->stage) }}</td>
        <td>{{ optional($interview->position_owner)->name }}</td>
        <td>{{ optional($interview->pco)->name }}</td>
        <td>{{ optional($interview->position)->locations }}</td>

        <td>
            @if($interview->pipeline_remarks_count > 0)
            <span class="badge badge-success mb-2" style="cursor:pointer"
                onclick="openchat({{ $interview->id }})">✔ Added</span>
            @else
            <span class="badge badge-primary mb-2" style="cursor:pointer"
                onclick="openchat({{ $interview->id }})">+ Add Remark</span>
            @endif
        </td>
    </tr>
    @endforeach

</tbody>
<tr>
    <td colspan="11">
{{ $interviews->links('pagination::bootstrap-4') }}
    </td>
</tr>
<script>
    $(document).on('click', '.pagination a', function (e) {
    e.preventDefault();
    
    let url = $(this).attr('href');
    
    $.ajax({
    type: 'POST',
    url: url,
    data: {
    _token: "{{ csrf_token() }}",
    parent: $("#parent").val(),
    team: $("#team").val(),
    from_date: $("#from_date").val(),
    to_date: $("#to_date").val(),
    stage: $("#stage").val(),
    client: $("#client").val()
    },
    success: function (response) {
    $("#interview_pannel_report_table").html(response);
    }
    });
    });
</script>