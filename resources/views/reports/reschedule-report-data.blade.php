<tbody>
    @forelse ($reschedules as $key => $reschedule)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>
                {{ $reschedule->created_at ? \Carbon\Carbon::parse($reschedule->created_at)->format('d-m-Y h:i A') : '-' }}
            </td>
            <td>
                <strong>{{ $reschedule->changeBy->name ?? 'System / Unknown' }}</strong>
                <br>
                <small class="text-muted">{{ $reschedule->changeBy->email ?? '' }}</small>
            </td>
            <td>
                <strong>{{ $reschedule->candidate->name ?? 'N/A' }}</strong>
                @if(!empty($reschedule->candidate->mobile))
                    <br><small class="text-muted"><i class="fa fa-phone mr-1"></i>{{ $reschedule->candidate->mobile }}</small>
                @endif
            </td>
            <td>
                {{ $reschedule->position->position_name ?? 'N/A' }}
            </td>
            <td>
                @if($reschedule->stage === 'not_attend')
                    <span class="badge badge-xs light badge-danger">Not Attend</span>
                @elseif($reschedule->stage === 'sourcing')
                    <span class="badge badge-xs light badge-info">Sourcing</span>
                @else
                    <span class="badge badge-xs light badge-secondary">{{ ucfirst(str_replace('_', ' ', $reschedule->stage)) }}</span>
                @endif
            </td>
            <td>
                @if(!empty($reschedule->interview_date))
                    <span class="text-primary font-weight-bold">
                        {{ \Carbon\Carbon::parse($reschedule->interview_date)->format('d-m-Y') }}
                    </span>
                    @if(!empty($reschedule->interview_time_from))
                        <br>
                        <small class="text-muted">
                            <i class="fa fa-clock-o mr-1"></i>{{ $reschedule->interview_time_from }} - {{ $reschedule->interview_time_to ?? '' }}
                        </small>
                    @endif
                @else
                    -
                @endif
            </td>
            <td>
                <div style="max-width: 250px; overflow-wrap: break-word; white-space: normal; text-align: left; margin: auto;">
                    {{ $reschedule->interview_venue ?? '-' }}
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="text-center text-danger py-4">
                <i class="fa fa-info-circle mr-2"></i>No rescheduling records found for the selected filters.
            </td>
        </tr>
    @endforelse
</tbody>
