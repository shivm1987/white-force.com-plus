@php
    $totalCount = count($records);
    $sentCount = 0;
    $failedCount = 0;
    $pendingCount = 0;

    foreach ($records as $r) {
        $st = strtolower($r->mail_status ?? '');
        if ($st === 'sent' || $st === 'success') {
            $sentCount++;
        } elseif ($st === 'failed') {
            $failedCount++;
        } elseif ($st === 'pending') {
            $pendingCount++;
        } else {
            if (!empty($r->mail_response)) {
                $failedCount++;
            } else {
                $sentCount++;
            }
        }
    }
    
    $posName = $records->first()->position->position_name ?? 'Outbound Activity';
    $isWa = ($records->first()->is_send_whatsaap ?? 0) == 1;
@endphp

<div class="modal-dialog modal-xl" style="margin-top: 50px;">
    <div class="modal-content" style="border-radius: 14px; overflow: hidden; border: 1px solid #E8D5CC; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">

        {{-- Header --}}
        <div class="modal-header" style="background: linear-gradient(135deg, #E8673A, #C4522A); border-bottom: none; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 20px;">&#128196;</span>
                <div>
                    <h5 class="modal-title" style="color: #fff; font-size: 16px; font-weight: 700; margin: 0;">
                        {{ $posName }} - {{ $isWa ? 'WhatsApp' : 'Email' }} Outbound Log
                    </h5>
                    <div style="color: rgba(255,255,255,0.85); font-size: 12px; margin-top: 2px;">
                        Total {{ $totalCount }} candidates processed
                    </div>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" style="opacity: 0.9;"></button>
        </div>

        {{-- Body --}}
        <div class="modal-body" style="background: #FAF7F5; padding: 20px 24px;">

            {{-- Summary Cards --}}
            <div style="display: flex; gap: 14px; margin-bottom: 20px; flex-wrap: wrap;">
                <div style="background: #fff; border-radius: 10px; padding: 12px 18px; flex: 1; min-width: 130px; text-align: center; border: 1px solid #E8D5CC; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <div style="font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600;">Total Processed</div>
                    <div style="font-size: 24px; font-weight: 700; color: #2C2C2A; margin-top: 2px;">{{ $totalCount }}</div>
                </div>
                <div style="background: #EAF3DE; border-radius: 10px; padding: 12px 18px; flex: 1; min-width: 130px; text-align: center; border: 1px solid #C4DCA0;">
                    <div style="font-size: 11px; color: #3B6D11; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600;">Sent / Delivered</div>
                    <div style="font-size: 24px; font-weight: 700; color: #3B6D11; margin-top: 2px;">{{ $sentCount }}</div>
                </div>
                <div style="background: #FCEBEB; border-radius: 10px; padding: 12px 18px; flex: 1; min-width: 130px; text-align: center; border: 1px solid #F5B5B5;">
                    <div style="font-size: 11px; color: #A32D2D; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600;">Failed / Invalid</div>
                    <div style="font-size: 24px; font-weight: 700; color: #E24B4A; margin-top: 2px;">{{ $failedCount }}</div>
                </div>
                @if($pendingCount > 0)
                <div style="background: #FFF8E6; border-radius: 10px; padding: 12px 18px; flex: 1; min-width: 130px; text-align: center; border: 1px solid #F0D498;">
                    <div style="font-size: 11px; color: #B26A00; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600;">Pending</div>
                    <div style="font-size: 24px; font-weight: 700; color: #D97706; margin-top: 2px;">{{ $pendingCount }}</div>
                </div>
                @endif
            </div>

            {{-- Live Search Filter --}}
            <div style="margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center;">
                <input type="text" id="modalCandSearch" placeholder="Search candidate by name, email, or status..." 
                    style="width: 100%; max-width: 380px; padding: 8px 14px; border: 1px solid #E8D5CC; border-radius: 8px; font-size: 13px; outline: none; background: #fff;"
                    onkeyup="filterModalTable()">
            </div>

            {{-- Table --}}
            <div style="border-radius: 10px; overflow: hidden; border: 1px solid #E8D5CC; background: #fff; max-height: 480px; overflow-y: auto;">
                <table class="table" style="margin: 0; font-size: 13px; border-collapse: collapse; width: 100%;">
                    <thead>
                        <tr style="background: #E8673A; position: sticky; top: 0; z-index: 10;">
                            <th style="color:#fff; font-weight:600; font-size:11px; text-transform:uppercase; letter-spacing:0.06em; padding:12px 14px; border:none; width:50px;">#</th>
                            <th style="color:#fff; font-weight:600; font-size:11px; text-transform:uppercase; letter-spacing:0.06em; padding:12px 14px; border:none;">Candidate Name</th>
                            <th style="color:#fff; font-weight:600; font-size:11px; text-transform:uppercase; letter-spacing:0.06em; padding:12px 14px; border:none;">{{ $isWa ? 'Mobile' : 'Email Address' }}</th>
                            <th style="color:#fff; font-weight:600; font-size:11px; text-transform:uppercase; letter-spacing:0.06em; padding:12px 14px; border:none; width:90px; text-align:center;">Match %</th>
                            <th style="color:#fff; font-weight:600; font-size:11px; text-transform:uppercase; letter-spacing:0.06em; padding:12px 14px; border:none;">Status & Reason</th>
                            <th style="color:#fff; font-weight:600; font-size:11px; text-transform:uppercase; letter-spacing:0.06em; padding:12px 14px; border:none; width:130px;">Date & Time</th>
                        </tr>
                    </thead>
                    <tbody id="modalTableBody">
                        @forelse ($records as $record)
                        @php
                            $status = strtolower($record->mail_status ?? '');
                            $reason = null;
                            $respData = null;

                            if (!empty($record->mail_response)) {
                                $respData = json_decode($record->mail_response, true);
                                if (is_array($respData)) {
                                    if (isset($respData['error'])) {
                                        $reason = $respData['error'];
                                    } elseif (isset($respData['validation']['reason'])) {
                                        $reason = $respData['validation']['reason'];
                                    } elseif (isset($respData['message'])) {
                                        $reason = $respData['message'];
                                    }
                                }
                            }
                        @endphp
                        <tr class="modal-row-item" style="border-bottom: 1px solid #F0E6E0;" onmouseover="this.style.background='#FDF3EE'" onmouseout="this.style.background=''">
                            <td style="padding:10px 14px; color:#888; font-size:12px; border:none;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="padding:10px 14px; font-weight:600; color:#2C2C2A; border:none;">
                                {{ $record->candidate->name ?? '-' }}
                            </td>

                            <td style="padding:10px 14px; color:#555; font-size:12.5px; border:none;">
                                @if($isWa)
                                    <span>{{ $record->candidate->mobile ?? '-' }}</span>
                                @else
                                    <span>{{ $record->candidate->email ?? '-' }}</span>
                                @endif
                            </td>

                            <td style="padding:10px 14px; text-align:center; border:none;">
                                <span style="background: #F5EDE8; color: #C4522A; font-weight: 700; padding: 2px 8px; border-radius: 6px; font-size: 11.5px;">
                                    {{ $record->percentage ?? '0' }}%
                                </span>
                            </td>

                            <td style="padding:10px 14px; border:none;">
                                @if($status === 'sent' || $status === 'success')
                                    <span style="background:#EAF3DE; color:#3B6D11; border-radius:20px; padding:4px 10px; font-size:11.5px; font-weight:600; display:inline-flex; align-items:center; gap:4px;">
                                        &#10003; Sent
                                    </span>
                                @elseif($status === 'failed')
                                    <span style="background:#FCEBEB; color:#A32D2D; border-radius:20px; padding:4px 10px; font-size:11.5px; font-weight:600; display:inline-flex; align-items:center; gap:4px;">
                                        &#10005; Failed
                                    </span>
                                    @if(!empty($reason))
                                        <div style="font-size: 11px; color: #A32D2D; margin-top: 3px; max-width: 320px; line-height: 1.3;">
                                            <i class="fa fa-info-circle"></i> {{ $reason }}
                                        </div>
                                    @endif
                                @elseif($status === 'pending')
                                    <span style="background:#FAEEDA; color:#854F0B; border-radius:20px; padding:4px 10px; font-size:11.5px; font-weight:600; display:inline-flex; align-items:center; gap:4px;">
                                        &#9679; Pending
                                    </span>
                                @else
                                    <span style="color:#888;">{{ ucfirst($status ?: '-') }}</span>
                                @endif
                            </td>

                            <td style="padding:10px 14px; color:#666; font-size:12px; border:none; white-space:nowrap;">
                                {{ $record->created_at ? $record->created_at->format('d M, Y h:i A') : '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:36px 16px; color:#E24B4A; font-size:14px; border:none;">
                                No outbound records found for this selection.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- Footer --}}
        <div class="modal-footer" style="border-top: 1px solid #F0E6E0; padding: 12px 24px; background: #fff; display: flex; justify-content: space-between; align-items: center;">
            <span style="font-size: 12px; color: #888;">
                Showing {{ count($records) }} records
            </span>
            <button type="button" data-bs-dismiss="modal"
                style="background: #E8673A; color: #fff; border: none; border-radius: 8px; padding: 8px 22px; font-size: 13px; font-weight: 600; cursor: pointer; transition: background 0.2s;"
                onmouseover="this.style.background='#C4522A'"
                onmouseout="this.style.background='#E8673A'">
                Close
            </button>
        </div>
    </div>
</div>

<script>
    function filterModalTable() {
        var input = document.getElementById("modalCandSearch");
        var filter = input.value.toLowerCase();
        var rows = document.querySelectorAll("#modalTableBody .modal-row-item");

        rows.forEach(function(row) {
            var text = row.innerText.toLowerCase();
            if (text.indexOf(filter) > -1) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    }
</script>
