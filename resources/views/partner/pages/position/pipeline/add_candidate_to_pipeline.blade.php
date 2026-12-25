<style>
    #can_search_sec {
        --opa-surface: #ffffff;
        --opa-surface-2: #f6f7fc;
        --opa-border: #e8e9f4;
        --opa-text: #1b1d2e;
        --opa-sub: #5b5f7a;
        --opa-muted: #838aa6;
        --opa-indigo: #3F3EED;
        --opa-teal: #33B89F;
        font-family: 'Poppins', sans-serif;
    }

    html[data-theme="dark"] #can_search_sec {
        --opa-surface: #161a29;
        --opa-surface-2: #1b2130;
        --opa-border: #262b3d;
        --opa-text: #e9ebf6;
        --opa-sub: #c3c7df;
        --opa-muted: #8c92b3;
    }

    #can_search_sec .grid {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* ---- candidate card ---- */
    #can_search_sec .opa-card {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        background: var(--opa-surface);
        border: 1px solid var(--opa-border);
        border-radius: 14px;
        padding: 14px 52px 14px 16px;
        cursor: pointer;
        transition: border-color .18s, box-shadow .18s, transform .18s;
    }

    #can_search_sec .opa-card:hover {
        border-color: rgba(63, 62, 237, .4);
        box-shadow: 0 10px 24px -16px rgba(63, 62, 237, .5);
        transform: translateY(-2px);
    }

    #can_search_sec .opa-card.opa-selected {
        border-color: var(--opa-indigo);
        box-shadow: 0 0 0 3px rgba(63, 62, 237, .14);
        background: linear-gradient(180deg, rgba(63, 62, 237, .05), transparent);
    }






    /* ---- left info ---- */
    #can_search_sec .opa-info {
        display: flex;
        flex-direction: column;
        gap: 3px;
        min-width: 0;
    }

    #can_search_sec .opa-row {
        display: flex;
        gap: 8px;
        font-size: 13px;
        align-items: baseline;
    }

    #can_search_sec .opa-key {
        color: var(--opa-muted);
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
        min-width: 52px;
        flex: none;
    }

    #can_search_sec .opa-val {
        color: var(--opa-text);
        font-weight: 500;
        word-break: break-word;
    }

    #can_search_sec .opa-name {
        font-family: 'Space Grotesk', sans-serif;
        font-weight: 700;
        font-size: 14px;
    }

    /* ---- created-by chip ---- */
    #can_search_sec .opa-creator {
        display: flex;
        align-items: center;
        gap: 9px;
        flex: none;
    }

    #can_search_sec .opa-creator img {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--opa-border);
        background: var(--opa-surface-2);
    }

    #can_search_sec .opa-creator .opa-cmeta {
        line-height: 1.15;
    }

    #can_search_sec .opa-creator .opa-clbl {
        font-size: 10px;
        color: var(--opa-muted);
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    #can_search_sec .opa-creator .opa-cname {
        font-size: 12px;
        font-weight: 600;
        color: var(--opa-text);
    }

    /* ---- checkbox ---- */
    #can_search_sec .checkbox-control {
        position: absolute;
        top: 50%;
        right: 16px;
        transform: translateY(-50%);
        margin: 0;
    }

    #can_search_sec .checkbox {
        -webkit-appearance: none;
        appearance: none;
        cursor: pointer;
        margin: 0;
        flex: none;
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background: var(--opa-surface-2);
        border: 2px solid var(--opa-border);
        position: relative;
        transition: all .18s;
    }

    #can_search_sec .checkbox:after {
        content: "";
        position: absolute;
        left: 8px;
        top: 3px;
        width: 7px;
        height: 13px;
        border: solid #fff;
        border-width: 0 2.5px 2.5px 0;
        transform: rotate(45deg) scale(0);
        transition: transform .15s;
    }

    #can_search_sec .checkbox:checked {
        background: var(--opa-indigo);
        border-color: var(--opa-indigo);
    }

    #can_search_sec .checkbox:checked:after {
        transform: rotate(45deg) scale(1);
    }

    #can_search_sec .checkbox-control__target {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0 0 0 0);
    }

    /* ---- empty state ---- */
    #can_search_sec .opa-empty {
        text-align: center;
        padding: 40px 16px;
        color: var(--opa-muted);
        font-size: 13px;
        font-weight: 500;
    }

    /* ---- floating submit (assign) ---- */
    #can_search_sec .opa-submit {
        position: fixed;
        bottom: 22px;
        right: 26px;
        z-index: 999;
        cursor: pointer;
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--opa-indigo), #6a69ff);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 14px 30px -10px rgba(63, 62, 237, .7);
        transition: transform .18s, box-shadow .18s;
    }

    #can_search_sec .opa-submit:hover {
        transform: translateY(-3px) scale(1.04);
        box-shadow: 0 18px 36px -10px rgba(63, 62, 237, .85);
    }

    /* ---- close (cross) button ---- */

    #can_search_sec,
    #can_search_sec * {
        font-family: 'Poppins', sans-serif;
    }

    #can_search_sec .opa-name {
        font-family: 'Space Grotesk', sans-serif;
    }
</style>

<div class="col-sm-12 p-4">
    <form action="#" method="GET">
        <input type="hidden" name="position_id" value="{{ $position_id }}">
        <input type="hidden" name="moreCandidate" value="" id="moreCandidate">

        {{-- ✅ can_search_sec se BAHAR rakho --}}
        <div id="sel-can-section" style="margin-bottom: 10px; display: flex; flex-wrap: wrap; gap: 6px;">
        </div>

        <div id="can_search_sec">
            <ul class="grid">
                @if (count($candidateList))
                    @foreach ($candidateList as $key => $candidate)
                        <li class="opa-card listmai" data-id="{{ $candidate->id }}"
                            data-name="{{ ucwords($candidate->name) }}" data-email="{{ $candidate->email }}">

                            <div class="opa-info">
                                <div class="opa-row"><span class="opa-key">Name</span><span
                                        class="opa-val opa-name">{{ ucwords($candidate->name) }}</span></div>
                                <div class="opa-row"><span class="opa-key">Email</span><span
                                        class="opa-val">{{ $candidate->email }}</span></div>
                                <div class="opa-row"><span class="opa-key">Mobile</span><span
                                        class="opa-val">{{ $candidate->mobile }}</span></div>
                            </div>

                            <div class="opa-creator">
                                <img src="{{ !empty($candidate->createdBy) ? $candidate->createdBy->thumb() : '' }}"
                                    alt=""
                                    onerror="this.onerror=null;this.src='https://static.vecteezy.com/system/resources/thumbnails/005/346/410/small_2x/close-up-portrait-of-smiling-handsome-young-caucasian-man-face-looking-at-camera-on-isolated-light-gray-studio-background-photo.jpg';">
                                <div class="opa-cmeta">
                                    <div class="opa-clbl">Created By</div>
                                    <div class="opa-cname">
                                        {{ !empty($candidate->createdBy) ? $candidate->createdBy->name : '-' }}
                                    </div>
                                </div>
                            </div>

                            <label class="checkbox-control">
                                <input type="checkbox" class="checkbox candidateForSearch" value="{{ $candidate->id }}">
                                <span class="checkbox-control__target">Select</span>
                            </label>
                        </li>
                    @endforeach
                @else
                    <li class="opa-empty">No candidates found. Try a different search.</li>
                @endif
            </ul>

            <button style="display:none;" id="assign_id" type="submit">Submit</button>
            <div class="opa-submit" onclick="clickSubmit();" title="Assign selected">
                <i class="fa-solid fa-check"></i>
            </div>
        </div>
    </form>
</div>

<script>
    $(document).ready(function() {
        $(document).on('click', '.listmai', function(e) {
            if ($(e.target).is('input[type="checkbox"]')) return; // double toggle guard
            var checkbox = $(this).find('input[type="checkbox"]');
            checkbox.prop('checked', !checkbox.prop('checked'));
            $(this).toggleClass('opa-selected', checkbox.prop('checked'));

            var id = $(this).attr("data-id");
            var name = $(this).attr("data-name");
            var email = $(this).attr("data-email");

            var selected = [];
            $(".show-can").each(function() {
                selected.push($(this).attr("data-candidate"));
            });

            if (checkbox.prop('checked')) {
                if (selected.includes(id)) return false;
                var section = `
                <button data-candidate="` + id + `" id="usersec-` + id + `" class="btn btn-primary btn-sm show-can">` +
                    name + ` <span onclick="deleteSelected(` + id + `);" class="fa fa-times-circle-o cross"></span></button>
                `;
                $('#sel-can-section').append(section);
            } else {
                deleteSelected(id);
            }
        });
    });

    function deleteSelected(id) {
        $('#usersec-' + id).remove();
        $("input[value='" + id + "']").prop('checked', false);
        $(".listmai[data-id='" + id + "']").removeClass('opa-selected');
    }

    var checkedInterviewCount = 0;
    var selectedCandidatesArray = [];

    function clickSubmit() {
        var position_id = "{{ $position_id }}";
        var selected = [];

        $(".candidateForSearch:checked").each(function() {
            selected.push($(this).val());
        });

        console.log('selected from checkboxes:', selected);

        if (selected.length === 0) {
            alert('Atleast one candidate should be selected');
            return;
        }

        $('#moreCandidate').val(selected);

        $.get("{{ url('assign_to_pipeline') }}", {
            selectedCandidate: selected,
            position_id: position_id
        }, function(result) {
            if (result == 1) {
                $('#rightModal').modal('hide');
                getCandidateAccordingStage('sourcing');
            } else {
                errorMsg('Server error');
                $('#rightModal').modal('hide');
                getCandidateAccordingStage('sourcing');
            }
        });
    }

    function getCandidateBySearch() {
        var selected = [];
        $(".show-can").each(function() {
            selected.push($(this).attr("data-candidate"));
        });

        var status = $("#created_by_me").prop('checked');
        var checked = status ? 1 : 0;

        var queryString = $('#searchQuery').val();
        var position_id = "{{ $position_id }}";
        $.get("{{ url('get-candidate-by-query') }}", {
            queryString: queryString,
            position_id: position_id,
            checked: checked
        }, function(response) {
            $('#can_search_sec').html(response);
            $.each(selected, function(i, val) {
                $("input[value='" + val + "']").prop('checked', true);
                $(".listmai[data-id='" + val + "']").addClass('opa-selected');
            });
        });
    }

    $(document).on('click', '#closePopup', function() {

        // Bootstrap 5
        if (typeof bootstrap !== 'undefined') {
            var modalEl = document.getElementById('rightModal');
            var modal = bootstrap.Modal.getInstance(modalEl);

            if (!modal) {
                modal = new bootstrap.Modal(modalEl);
            }

            modal.hide();
            return;
        }

        // Bootstrap 4
        if ($('#rightModal').length) {
            $('#rightModal').modal('hide');
        }
    });
</script>
