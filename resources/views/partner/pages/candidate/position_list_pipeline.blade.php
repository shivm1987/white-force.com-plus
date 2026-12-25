<style>
    .pp-item {
        list-style: none;
        background: var(--cl-card, #ffffff);
        border: 1px solid var(--cl-border, #E8E8FA);
        border-radius: 14px;
        box-shadow: var(--cl-shadow, 0 12px 34px -26px rgba(8, 58, 94, .55));
        padding: 16px 18px;
        margin-bottom: 14px;
        transition: .25s;
        position: relative;
        overflow: hidden;
    }
    .pp-item::before {
        content: "";
        position: absolute;
        left: 0; top: 0; bottom: 0;
        width: 4px;
        background: linear-gradient(180deg, var(--op-primary, #3F3EED), var(--op-primary-2, #6b6bff));
    }
    .pp-item:hover {
        transform: translateY(-3px);
        box-shadow: var(--cl-shadow-lg, 0 24px 50px -28px rgba(8, 58, 94, .55));
        border-color: var(--op-primary, #3F3EED);
    }

    .pp-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .pp-left { flex: 1; min-width: 220px; }
    .pp-grid {
        display: flex;
    flex-wrap: wrap;
        gap: 14px;
    }
    .pp-field {     display: flex;
    align-items: center;
    gap: 10px;
    width: 45%; }
    .pp-field .ic {
        width: 34px; height: 34px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 13px; flex-shrink: 0;
    }
    .pp-ic-name   { background: linear-gradient(135deg, #3F3EED, #6b6bff); }
    .pp-ic-open   { background: linear-gradient(135deg, #F6A609, #ffc24c); }
    .pp-ic-loc    { background: linear-gradient(135deg, #33B89F, #3fd6b9); }
    .pp-field .lbl { font-size: 10px; text-transform: uppercase; letter-spacing: .4px; color: var(--cl-body, #5A6574); font-weight: 600; display: block; margin-bottom: 2px; }
    .pp-field .val { margin: 0; font-size: 13.5px; color: var(--cl-text, #33304b); font-weight: 500; word-break: break-word; }
.pp-created-text p{
    margin-bottom:0;
    color:black;
}
    .pp-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
        flex-shrink: 0;
    }
    .pp-checkbox {
        -webkit-appearance: none; -moz-appearance: none; appearance: none; cursor: pointer;
        background: var(--cl-card-2, #F7F7FF);
        border: 1px solid var(--cl-border, #E8E8FA);
        border-radius: 50%;
        height: 26px; width: 26px;
        position: relative;
        transition: .2s;
        outline: none;
        flex: none;
    }
    .pp-checkbox:after {
        content: "";
        display: block;
        position: absolute;
        left: 8px; top: 4px;
        width: 6px; height: 11px;
        border: 2px solid #fff;
        border-top: 0; border-left: 0;
        transform: rotate(45deg);
        opacity: 0;
    }
    .pp-checkbox:checked { background: var(--op-success, #3EB75E); border-color: var(--op-success, #3EB75E); }
    .pp-checkbox:checked:after { opacity: 1; }
    .pp-checkbox:focus { box-shadow: 0 0 0 3px rgba(62,183,94,.25); }

    .pp-created {
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--cl-card-2, #F7F7FF);
        border: 1px solid var(--cl-border, #E8E8FA);
        border-radius: 30px;
        padding: 4px 12px 4px 4px;
    }
    .pp-created img {
        width: 26px; height: 26px; border-radius: 50%;
        object-fit: cover; flex-shrink: 0;
    }
    .pp-created .pp-created-text { display: flex; flex-direction: column; line-height: 1.2; }
    .pp-created .pp-created-text span {
        font-size: 9.5px; text-transform: uppercase; letter-spacing: .4px;
        color: var(--cl-body, #5A6574); font-weight: 600;
    }
    .pp-created .pp-created-text b {
        font-size: 12px; color: var(--cl-text, #33304b); font-weight: 600;
    }

    .pp-empty {
        list-style: none;
        text-align: center;
        padding: 40px 20px;
        color: var(--cl-body, #5A6574);
        background: var(--cl-card-2, #F7F7FF);
        border: 1px dashed var(--cl-border, #E8E8FA);
        border-radius: 14px;
    }
    .pp-empty i {
        font-size: 30px;
        color: var(--op-primary, #3F3EED);
        opacity: .5;
        display: block;
        margin-bottom: 10px;
    }
    .pp-empty p { margin: 0; font-size: 13.5px; font-weight: 500; }

    @media (max-width: 575px) {
        .pp-grid { grid-template-columns: 1fr; }
        .pp-right { align-items: flex-start; width: 100%; flex-direction: row; justify-content: space-between; }
    }
    .checkbox-control{
     position: absolute;
    top: 5% !important;
    right: 2%;
    }
</style>

@forelse($Positions as $position)
    <li class="pp-item">
        <div class="pp-row">
            <div class="pp-left">
                <div class="pp-grid">
                    <div class="pp-field">
                        <div class="ic pp-ic-name"><i class="fa-solid fa-briefcase"></i></div>
                        <div>
                            <span class="lbl">Position Name</span>
                            <p class="val">{{ $position->position_name ?? '' }}</p>
                        </div>
                    </div>
                    <div class="pp-field">
                        <div class="ic pp-ic-open"><i class="fa-solid fa-layer-group"></i></div>
                        <div>
                            <span class="lbl">Openings</span>
                            <p class="val">{{ $position->openings ?? '' }}</p>
                        </div>
                    </div>
                    <div class="pp-field">
                        <div class="ic pp-ic-loc"><i class="fa-solid fa-location-dot"></i></div>
                        <div>
                            <span class="lbl">Job Location</span>
                            <p class="val">{{ $position->city ?? '' }}</p>
                        </div>
                    </div>
                    <div class="pp-right">
                <label class="checkbox-control">
                    <input type="checkbox" class="pp-checkbox candidateForSearch positionId"
                        value="{{ $position->id }}">
                </label>

                <div class="pp-created">
                    <img src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_960_720.png" alt="">
                    <div class="pp-created-text">
                        <span>Created By</span>
                        <p>{{ \App\Models\User::where('id', $position->created_by)->value('name') }}</p>
                    </div>
                </div>
            </div>
                </div>
                  
            </div>

          
        </div>
    </li>
@empty
    <li class="pp-empty">
        <i class="fa-solid fa-folder-open"></i>
        <p>No Position Found</p>
    </li>
@endforelse