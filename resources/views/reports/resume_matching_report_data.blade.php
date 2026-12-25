<thead>
    <tr>
        <th><h6>Managers</h6></th>
        @foreach($dates as $date)
            @php
            $dateTime = new DateTime($date);
            $formattedDate = $dateTime->format('M d');
            @endphp
            <th><h6>{{ $formattedDate }}</h6></th>
        @endforeach
        <th><h6>Total (Reqs / Resumes)</h6></th>
    </tr>
</thead>
<tbody>
    @php
    $dateTotals = [];
    foreach($dates as $date) {
        $dateTotals[$date] = ['requests' => 0, 'resumes' => 0];
    }
    $grandTotalRequests = 0;
    $grandTotalResumes = 0;
    @endphp

    @foreach ($counts as $count)
        @php
        $userTotalRequests = 0;
        $userTotalResumes = 0;
        @endphp
        <tr>
            <td style="text-align: left; padding-left: 15px;">
                <h6>{{ $count['user'] }}</h6>
            </td>
            @foreach($dates as $index => $date)
                @php
                $val = $count[$index];
                $userTotalRequests += $val['requests'];
                $userTotalResumes += $val['resumes'];
                $dateTotals[$date]['requests'] += $val['requests'];
                $dateTotals[$date]['resumes'] += $val['resumes'];
                $url = url('multiple_resume_matching_list').'?user_id='.$count['user_id'].'&date='.$date;
                @endphp
                <td>
                    @if($val['requests'] > 0)
                        <a target="_blank" href="{{ $url }}">
                            <span class="badge badge-primary text-white" style="cursor:pointer; font-size: 11px;" title="Click to view details">
                                {{ $val['requests'] }} Req ({{ $val['resumes'] }} Res)
                            </span>
                        </a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
            @endforeach
            @php
            $grandTotalRequests += $userTotalRequests;
            $grandTotalResumes += $userTotalResumes;
            @endphp
            <td>
                <h6>
                    <span class="badge badge-success text-white" style="font-size: 11px;">{{ $userTotalRequests }} Req</span>
                    <span class="badge badge-info text-white" style="font-size: 11px;">{{ $userTotalResumes }} Res</span>
                </h6>
            </td>
        </tr>
    @endforeach
</tbody>
<tfoot>
    <tr style="background-color: #f2f2f2; font-weight: bold;">
        <td style="text-align: left; padding-left: 15px;">
            <h6>Total / Summary</h6>
        </td>
        @foreach($dates as $date)
            <td>
                @if($dateTotals[$date]['requests'] > 0)
                    <h6>
                        <span class="badge badge-success text-white" style="font-size: 10px;">{{ $dateTotals[$date]['requests'] }} Req</span>
                        <br>
                        <span class="badge badge-info text-white" style="font-size: 10px; margin-top: 2px;">{{ $dateTotals[$date]['resumes'] }} Res</span>
                    </h6>
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>
        @endforeach
        <td>
            <h6>
                <span class="badge badge-success text-white" style="font-size: 11px;">{{ $grandTotalRequests }} Req</span>
                <br>
                <span class="badge badge-info text-white" style="font-size: 11px; margin-top: 2px;">{{ $grandTotalResumes }} Res</span>
            </h6>
        </td>
    </tr>
</tfoot>
