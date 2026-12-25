<div class="modal fade" id="prescreeningModal" tabindex="-1" role="dialog" aria-labelledby="prescreeningModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 600px;">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15); overflow: hidden;">
      
      <!-- Modal Header -->
      <div class="modal-header" style="background: linear-gradient(135deg, #27266e 0%, #4e2657 100%); color: #ffffff; padding: 20px 24px; border: none; position: relative;">
        <h5 class="modal-title" id="prescreeningModalLabel" style="font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: 18px; color: #ffffff;">
          🎉 Pre-Screening Update!
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.8; font-size: 24px; position: absolute; right: 20px; top: 18px; border: none; background: transparent; cursor: pointer;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body" style="padding: 24px; background-color: #fafbfc; max-height: 400px; overflow-y: auto;">
        <p style="margin: 0 0 16px 0; font-size: 14px; color: #666666; font-weight: 500;">
          The following candidates have recently completed their pre-screening chat:
        </p>

        <!-- Notification List -->
        <div class="prescreening-list" style="display: flex; flex-direction: column; gap: 12px;">
          @foreach($reverts as $revert)
            <div style="background-color: #ffffff; border: 1px solid #eef0f2; border-radius: 8px; padding: 16px; display: flex; align-items: flex-start; gap: 14px; box-shadow: 0 2px 6px rgba(0,0,0,0.02); transition: transform 0.2s ease;">
              <div style="background-color: rgba(37, 211, 102, 0.1); color: #25d366; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 18px; font-weight: bold;">
                ✓
              </div>
              <div style="flex-grow: 1;">
                <h6 style="margin: 0 0 4px 0; font-size: 15px; font-weight: 600; color: #333333; font-family: 'Poppins', sans-serif;">
                  {{ ucwords(strtolower($revert->candidate->name ?? 'Candidate')) }}
                </h6>
                <p style="margin: 0 0 6px 0; font-size: 13px; color: #555555;">
                  Completed pre-screening for <strong>{{ $revert->position->position_name ?? 'N/A' }}</strong>
                </p>
                <div style="display: flex; gap: 15px; font-size: 12px; color: #888888;">
                  <span><strong>Interest:</strong> {{ ucfirst($revert->is_interested) }}</span>
                  <span><strong>Notice:</strong> {{ $revert->notice_period ?? '-' }}</span>
                  <span><strong>Date:</strong> {{ date('d-m-Y', strtotime($revert->revert_date)) }}</span>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer" style="padding: 16px 24px; background-color: #ffffff; border-top: 1px solid #f0f2f5; display: flex; justify-content: flex-end;">
        <button type="button" class="btn btn-primary" data-dismiss="modal" style="background: linear-gradient(135deg, #27266e 0%, #4e2657 100%); border: none; border-radius: 6px; padding: 10px 24px; font-weight: 600; font-size: 14px; box-shadow: 0 4px 10px rgba(39, 38, 110, 0.2); color: #ffffff; cursor: pointer;">
          Acknowledged & Close
        </button>
      </div>

    </div>
  </div>
</div>
