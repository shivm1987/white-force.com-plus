
<table class="table table-striped" id="myTable">
    <thead>
        <tr align="center">
            <th>Order No</th>
            <th>Name</th>
            <th>Role</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($directors as $i => $director)
            <tr align="center">
                <td>
                    <input type="text" name="order[]" value="{{ $director->sno }}" class="form-control" onkeyup="checkExist(this.value)">
                    <div id="serialnoCheck"></div>
                </td>
                <td>{{ $director->name }}</td>
                <td>{{ $director->role }}</td>
                <td><img src="{{ url('member_images/' . $director->image) }}" alt="" height="50" style="border-radius:10px;"></td>
                <td><input name="personId[]" value="{{ $director->id }}" type="hidden">
                    <a href="{{ url('candidate-master/edit-profile', ['id' => $director->id, 'page' => $page ?? '1']) }}"><i
                            class="fa fa-pencil-square-o" style="font-size:20px;color:green"></i></a>
                    <a href="{{ url('candidate-master/profile-delete', $director->id) }}"><i class="fa fa-trash-o"
                            style="font-size:20px;color:red"></i></a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<script>
    function checkExist(serialNo) {
        $.ajax({
            type: 'GET',
            url: '{{ url("serialno-check") }}',
            data: {
                serialNo: serialNo,
                category: $('#category').val()
            },
            success: function(response) {
                if (response.exists) {
                    alert('This serial number already exists.');
                } else {
                    alert('This serial number does not exist.');
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }
</script>
