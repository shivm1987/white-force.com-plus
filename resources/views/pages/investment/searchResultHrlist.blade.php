                    @if (count($hrs))
                        <div class="card-body">
                            <table id="example" class="table table-hover table-bordered ">
                                <thead class="bgl bgl-dark">
                                    <tr>
                                        <th scope="col">
                                            <h6>S.No</h6>
                                        </th>
                                        <th scope="col">
                                            <h6>Company Name</h6>
                                        </th>
                                        <th scope="col">
                                            <h6>Hr Name</h6>
                                        </th>
                                        <th scope="col">
                                            <h6>Contact No.</h6>
                                        </th>
                                        <th scope="col">
                                            <h6>Email</h6>
                                        </th>
                                        <!-- <th scope="col"><h6>Total Amount</h6></th> -->
                                        <th scope="col">
                                            <h6>Action</h6>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($hrs as $key => $hr)
                                        <tr class="" role="row">
                                            <td class="text-black">
                                                {{ ($hrs->currentPage() - 1) * $hrs->perPage() + $key + 1 }}. </td>
                                            <td class="text-danger">
                                                <h6>{{ ucwords($hr->hr_master->name ?? 'Na') }}</h6>
                                            </td>
                                            <td class="text-black">{{ ucwords($hr->name) }}</td>
                                            <td class="text-black">{{ $hr->mobile }}</td>
                                            <td>
                                                <h6 class="text-primary">{{ $hr->email }}</h6>
                                            </td>

                                            <td class="text-center"><a href="{{ url('gift-details', $hr->id) }}"><span
                                                        class="btn px-3 py-1 btn-info btn-xs ">Add </span></a> &nbsp;
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>

                        {{ $hrs->links() }}

                        <script>
                            function searchTask() {
                                $.ajax({
                                    type: 'POST',
                                    url: "{{ url('search-investment') }}",
                                    data: {
                                        companyName: $('#companyName').val(),
                                        hrName: $('#hrName').val(),
                                        '_token': "{{ csrf_token() }}"
                                    },
                                    success: function(response) {
                                        $('#searchResults').html(response)
                                    }
                                })
                            }
                        </script>
                    @else
                        <div class="card">
                            @include('master.404')
                        </div>
                    @endif
