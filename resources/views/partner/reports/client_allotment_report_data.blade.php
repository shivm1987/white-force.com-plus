<table class="table no-footer table-hover table-bordered table-striped" id="sortable">
    <thead style="overflow: auto" class="bgl-dark">
        <tr>
            <th>
                <h6 style="cursor: pointer">S.No</h6>
            </th>
            <th>
                <h6 style="cursor: pointer">Client Image</h6>
            </th>
            <th>
                <h6 style="cursor: pointer">Client Name</h6>
            </th>
            <th>
                <h6 style="cursor: pointer">Alloted By</h6>
            </th>
            <th>
                <h6 style="cursor: pointer">Alloted To</h6>
            </th>
            <th>
                <h6 style="cursor: pointer">Action</h6>
            </th>
        </tr>
    </thead>
    <tbody>
        @foreach ($alloted_client as $key => $company)
            <tr class="" role="row">
                <td class="text-black">{{ $key = $key + 1 }} .</td>
                <td class="text-center text-danger">
                    <div class="client_logoDiv mx-2 mt-1" id="client_logoDiv" style="margin-left:100px !important;">
                        <img class="" id="client_logo_img"
                            src="{{ Storage::disk('s3')->temporaryUrl('company/images/' . $company['clientName']['image'], now()->addMinutes(5)) }}"
                            alt="no image" />
                    </div>
                </td>

                <td class="text-danger" style="position: relative">
                    @if ($company['clientName']['is_imp'] == 1)
                        <i class="fa fa-star" style="color: Red; rotate: 32deg; margin-right: 5px;"></i>
                    @endif

                    <h6 style="display: inline-block; margin: 0;">{{ $company['clientName']['name'] ?? '' }}</h6>
                </td>


                <td class="text-black">{{ $company['alloted_by'] ?? '' }}</td>
                <td class="text-black">
                    {{ $company['allotedTo']['name'] ?? '' }}
                </td>
                <td class="text-black">
                    @if ($company['clientName']['is_imp'] == 1)
                        <button class="btn btn-danger btn-xs py-2"
                            onclick="impList({{ $company['clientName']['id'] }},0)">
                            Remove Important
                        </button>
                    @else
                        <button class="btn btn-success btn-xs py-2"
                            onclick="impList({{ $company['clientName']['id'] }},1)">
                            +Mark as Important
                        </button>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
