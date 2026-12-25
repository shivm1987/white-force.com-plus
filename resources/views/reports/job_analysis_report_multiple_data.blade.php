
<table class="table table-bordered table-striped" style="min-width: 845px" role="grid">
    <thead style="overflow: auto;">
        <tr>
            <th>
                <h6>Parent</h6>
            </th>
            @foreach($dates as $date)
                @php
                $dateTime = new DateTime($date);
                $formattedDate = $dateTime->format('M d');
                @endphp
            <th>
                <h6>{{ $formattedDate }}</h6>
            </th>
            @endforeach
            <th>
                <h6>Count</h6>
            </th>
        </tr>
    </thead>
    <tbody>
        @foreach($combine as $key => $data)
        <tr>
            <td>
                <h6>{{ $data["name"] }} @if($key > 0) <br> <small style="font-size: 10px; color:blue; cursor: pointer;"
                        onclick='showChild("{{ $data["id"] }}")'>Show Data</small>@endif </h6>
            </td>
            @foreach($data["counts"] as $ckey => $count)
            @php
            $date = $dates[$ckey].' '.date('Y');
            $date = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $url = url('multiple_resume_matching_list').'?user_id='.$data['id'].'&date='.$date;
            @endphp
            <td>
                <h6>
                    <a target="_blank" href="{{ $url }}">
                    <span class="badge badge-primary" style="cursor:pointer;" >{{ $count }}</span>
                    </a>       
                </h6>
            </td>
            @endforeach
            <td>
                <h6>{{ $data['total'] }}</h6>
            </td>
        </tr>
        
        @endforeach
    </tbody>
</table>
 

<script>
    function showChild(id) {
        $('#parent_id').val(id);
        getReport();
    }

   

</script>
