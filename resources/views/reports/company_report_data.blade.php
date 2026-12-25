@if(count($companies))
<table class="table no-footer table-bordered table-hover" id="sortable">
    <thead style="overflow: auto" class="bgl-dark">
        <tr>
            <th>
                <h6 style="cursor: pointer" onclick="sortBy(0)">S.No↑</h6>
            </th>
            <th colspan="2">
                <h6 style="cursor: pointer" onclick="sortBy(1)">
                    Client Name & Type↑
                </h6>
            </th>
          
            <th colspan="1">
                <h6 style="cursor: pointer" onclick="sortBy(1)">
                   Locations
                </h6>
            </th>
            <th>
                <h6 style="cursor: pointer" onclick="sortBy(6)">Status↑</h6>
            </th>
            <th>
                <h6 style="cursor: pointer" onclick="sortBy(4)">Rate Card %↑</h6>
            </th>
            <th>
                <h6 style="cursor: pointer" onclick="sortBy(5)">Aggrement</h6>
            </th>
            <th>
                <h6 style="cursor: pointer" onclick="sortBy(6)">
                    Last Requirement↑
                </h6>
            </th>
         
          <th>
            <h6 style="cursor: pointer" onclick="sortBy(5)">Alloted Date</h6>
        </th>
            <th>
                <h6 style="cursor: pointer">Add Remark</h6>
            </th>

        </tr>
    </thead>
    <tbody>
        @foreach($companies as $key=> $company)

        <tr role="row" class="odd">
            <td class="sorting_1">
                <h6>{{ $key + 1 }}.</h6>
            </td>
            <td class="sorting_1" colspan="2" style="position: relative">

                <h6> @if($company->is_imp == 1)
                    <i class="fa fa-star" style="color: Red; rotate: 32deg; margin-right: 5px;"></i>
                    @endif{{ ucwords($company->name) }}</h6>
                <small>{{ ucwords($company->type) }}</small>
            </td>
            <td class="sorting_1" style="width: 185px !important;">
                @if($company->positions->count())
                @foreach($company->positions->pluck('states')->unique() as $location)
                <span class="badge badge-secondary mb-1 d-inline-block">
                    {{ ucwords($location) }}
                </span>
                @endforeach
                @else
                <small>-</small>
                @endif
            </td>
            @if($company->status=='hot')
            <td class="sorting_1">
                <h6>
                    <span class="badge badge-success">{{
                        ucwords($company->status)
                        }}</span>
                </h6>
            </td>
            @elseif($company->status=='cold')
            <td class="sorting_1">
                <h6>
                    <span class="badge badge-info">{{ ucwords($company->status) }}</span>
                </h6>
            </td>
            @else
            <td class="sorting_1">
                <h6>
                    <span class="badge badge-danger">{{
                        ucwords($company->status)
                        }}</span>
                </h6>
            </td>
            @endif
            <!-- <td class="sorting_1" style="position: relative">
                <i
                    class="fas fa-star"
                    style="
                        position: absolute;
                        left: 0px;
                        top: 0px;
                        color: blueviolet;
                    "
                ></i>
                <h6>{{ ucwords($company->name) }}</h6>
            </td> -->
            {{--  @php
                $user = DB::table('users')->find($company->alloted_to);
                if(isset($user)){
                    $name = $user->name;
                }
            @endphp
            <td class="sorting_1">
                <h6>{{ ucwords( $name ?? "-") }}</h6>
            </td>  --}}

            <td class="sorting_1">
                <h6>{{ str_replace("%","",$company->percentage ?? '-')}}</h6>
            </td>

            <td class="sorting_1">
                @php $path = base64_encode('company/agreements/' .
                $company->aggrement); @endphp @if($company->aggrement)
                <a href="{{ url('download').'/'.$path }}" target="_blank"
                    ><span class="badge badge-primary"
                        ><span class="fa fa-download"></span> &nbsp;&nbsp;
                        Download</span
                    ></a
                >
                @else
                <small><a href="javascript:void(0)"> No Aggrement</a></small>
                @endif
            </td>
            <td class="sorting_1">
                <h6>{{ $company->last_position_formatted ?? $company->lastPosition() }}</h6>
            </td>
            {{--  <td>
                {{ $company->created_at->diffInMonths(now()) }} months ago
            </td>  --}}
            <td>
                {{ $company->alloted_date ? Carbon\Carbon::parse($company->alloted_date)->format('Md, Y') : '-' }}
            </td>
             {{--  @php $marked = DB::table('clients')->find($company->id);
            $is_marked = $marked->is_imp; @endphp
            <td class="sorting_1">
                @if( $is_marked == 0)
                <h6 class="marked-opt">
                    <span
                        class="badge badge-info"
                        onclick="impList({{ $company?->id }},1)"
                        style="cursor: pointer"
                        >Mark
                    </span>
                </h6>
                @else
                <h6>
                    <span
                        class="badge badge-danger"
                        onclick="impList({{ $company?->id }},0)"
                        style="cursor: pointer"
                        >Remove
                    </span>
                </h6>
                @endif
            </td>  --}}
            <td>
                <span
                class="badge badge-success"
                onclick="openchat({{ $company?->id }})"
                style="cursor: pointer"
                id="{{ $company?->id }}"
                >Remark
            </span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
 @include('master.404')
@endif
