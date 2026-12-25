<table class="dl-lineup-table" role="grid">
    <thead>
        <tr>
            <th><h6 class="parentClass" style="margin:0;">Parent</h6></th>
            @foreach($dates as $date)
                <th><h6 class="parentClass" style="margin:0;">{{ \Carbon\Carbon::parse($date)->format('j M') }}</h6></th>
            @endforeach
            <th><h6 class="parentClass" style="margin:0;">Total Count / Rejected</h6></th>
        </tr>
    </thead>
    <tbody>
        @forelse($combine as $key => $data)
        <tr>
            <td style="text-align:left;">
                <span class="dl-name">{{ $data["name"] }}</span>
                @if($key > 0)
                    <br>
                    <span class="dl-show-data" onclick='showChild("{{ $data["id"] }}")'>
                        <i class="fa-solid fa-arrow-turn-down"></i> Show Data
                    </span>
                @endif
            </td>
            @foreach($data["counts"] as $ckey => $count)
                @php
                    $date = $dates[$ckey].' '.date('Y');
                    $date = \Carbon\Carbon::parse($date)->format('Y-m-d');
                @endphp
                <td>
                    <div class="dl-metric-cell">
                        <a href="javascript:void(0)" class="dl-badge count" data-toggle="modal" data-target="#candidates"
                            onclick='showByDate("{{ $data["id"] }}",  "{{ $date }}")'>{{ $count }}</a>
                        <hr class="dl-detail-divider">
                        <a href="javascript:void(0)" class="dl-badge rejected" data-toggle="modal" data-target="#candidates"
                            onclick='showByDate("{{ $data["id"] }}",  "{{ $date }}")'>{{ $data['countsR'][$ckey] }}</a>
                    </div>
                </td>
            @endforeach
            <td class="dl-total-cell">
                {{ $data["total"] }} / {{ $data["totalR"] }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="{{ 2 + count($dates) }}">
                <div style="padding:60px 20px; text-align:center; color:var(--dl-body);">
                    <i class="fa-solid fa-clipboard-list" style="font-size:34px; color:var(--op-primary); opacity:.4; display:block; margin-bottom:12px;"></i>
                    <p style="margin:0; font-weight:500;">No lineup data found for the selected filters.</p>
                </div>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<script>
    function showChild(id) {
        $('#parent_id').val(id);
        getReport();
    }

    function showByDate(id, date) {
        console.log(id, date)
        $.ajax({
            type: 'POST',
            url: "{{ url('reports/get-lineup-report') }}",
            data: {
                _token: "{{ csrf_token() }}",
                user_id: id,
                date: date,
            },
            success: function (response) {
                $('#modal-section').html(response);
                $('#rightModal').modal('show');
            }
        })
    }
</script>