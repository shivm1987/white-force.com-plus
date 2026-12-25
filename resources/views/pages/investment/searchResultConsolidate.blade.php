@if (count($company))
    <div class="card-body">
        <table id="example" class="table table-hover table-bordered">
            @foreach ($company as $key => $invest)
                <thead>
                    <tr class="bgl bgl-light">
                        <th colspan="7" class="text-center">
                            <h5 style="display:inline;">Company Name : {{ $key ?? 'Not Found' }}</h5>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invest as $name => $info)
                        <tr>
                            <th colspan="7">
                                <h6>HR Name : {{ ucwords($name ?? 'NOT FOUND') }}</h6>
                            </th>

                        </tr>
                        <tr class="bgl bgl-danger">
                            <th>
                                <h6>S No.</h6>
                            </th>
                            <th>
                                <h6>Date</h6>
                            </th>
                            <th>
                                <h6>Gift</h6>
                            </th>
                            <th>
                                <h6>Occasion</h6>
                            </th>
                            <th>
                                <h6>Docket Number</h6>
                            </th>
                            <th>
                                <h6>Status</h6>
                            </th>
                            <th>
                                <h6>Price</h6>
                            </th>
                        </tr>
                        @php
                            $total = 0;
                        @endphp
                        @foreach ($info as $count => $item)
                            <tr class="">
                                <td>
                                    <h6>{{ ++$count }}.</h6>
                                </td>
                                <td>
                                    <h6>{{ substr($item['created_at'] ?? '-', 0, 10) }}</h6>
                                </td>
                                <td>
                                    <h6>{{ ucwords($item['gift'] ?? '') }}</h6>
                                </td>
                                <td>
                                    <h6>{{ ucwords($item['occasion'] ?? '') }}</h6>
                                </td>
                                <td>
                                    <h6>{{ $item['docketnumber'] ?? '' }}</h6>
                                </td>
                                <td>
                                    <h6>{{ $item['delivery'] ?? '' }}</h6>
                                </td>
                                <td>
                                    <h6>{{ $item['price'] ?? '' }}</h6>
                                </td>
                            </tr>
                            @if (isset($item['price']))
                                @php
                                    $total += $item['price'];
                                @endphp
                            @endif
                        @endforeach
                        <tr class="bgl bgl-success">
                            <td colspan="6" class="text-center ">
                                <h6>Total Investment :-</h6>
                            </td>
                            <td class="">
                                <h6>{{ $total ?? 0 }}</h6>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            @endforeach
        </table>
    </div>
    {{ $filteredHrList->links() }}


    <script>
        function searchTaskConsolidate() {
            $.ajax({
                type: 'POST',
                url: "{{ url('search-consolidate') }}",
                data: {
                    companyName: $('#companyName').val(),
                    hrName: $('#hrName').val(),
                    '_token': "{{ csrf_token() }}"
                },
                success: function(response) {
                    $('#searchResultsConsolidate').html(response)
                }
            })
        }
    </script>
@else
    <div class="card">
        @include('master.404')
    </div>
@endif
