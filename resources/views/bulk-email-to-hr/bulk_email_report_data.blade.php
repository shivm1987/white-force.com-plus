<thead>
    <tr>
        <th scope="col">
            <h6>S.No</h6>
        </th>
        <th scope="col">
            <h6>User Name</h6>
        </th>
        <th scope="col">
            <h6>Client Name</h6>
        </th>
        <th scope="col">
            <h6>Position Name</h6>
        </th>
        <th scope="col">
            <h6>from Email</h6>
        </th>
        <th scope="col">
            <h6>Email to</h6>
        </th>
        <th scope="col">
            <h6>Sent Date</h6>
        </th>
        <th scope="col">
            <h6>Count</h6>
        </th>

    </tr>
</thead>
<tbody>
    @forelse ($bulkEmails as $i => $bulk_email)
        <tr class="" role="row">
            <td class="text-black">{{ ++$i }}. </td>
            <td class="text-danger">
                <h6>{{ $bulk_email->GetUser->name ?? '-' }}</h6>
            </td>
            <td class="text-danger">
                <h6>{{ $bulk_email->client_names }}</h6>
            </td>
            <td class="text-danger">
                <h6>{{ $bulk_email->position_names }}</h6>
            </td>
            <td class="text-black">{{ $bulk_email->from_email ?? '-' }}</td>
            <td>
                <h6 class="text-primary">{{ $bulk_email->to_email ?? '-' }}</h6>
            </td>
            <td class="text-center">{{ $bulk_email->created_at->format('d M, Y') }}
            </td>
            <td class="text-center">
                <a href="javascript:void(0);"
                    onclick="showCandidate('{{ url('reports/show-pipeline-candidate?id=' . $bulk_email->id) }}')">
                    <span class="badge badge-primary">{{ $bulk_email->pipeline_ids ? count(array_filter(explode(',', trim($bulk_email->pipeline_ids)))) : 0 }}</span>
                </a>
            </td>
        </tr>
    @endforeach
</tbody>