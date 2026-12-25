@if (count($posts) === 0)
    @include('master.404')
@else
    <table id="monthly_target_table" class="{{ $admin ? 'admin' : '' }} table table-bordered table-striped"
        style="min-width: 845px" role="grid">
        <thead>
            <tr role="row">
                <th><strong>S. No.</strong></th>
                <th><strong>Name</strong></th>
                <th><strong>Contact</strong></th>
                <th><strong>Email</strong></th>
                @if ($admin)
                    <th><strong>Created By</strong></th>
                @endif
                <th><strong>Title</strong></th>
                <th><strong>Caption</strong></th>
                <th><strong>Tags</strong></th>
                <th><strong>Image</strong></th>
                <th><strong>Instagram</strong></th>
                <th><strong>Facebook</strong></th>
                <th><strong>LinkedIn</strong></th>
                @if (!$admin)
                    <th><strong>Action</strong></th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $index => $post)
                <tr role="row">
                    <td>{{ $index + 1 }}.</td>
                    <td>{{ $post->name ?? '-' }}</td>
                    <td>{{ $post->contact ?? '-' }}</td>
                    <td>{{ $post->email ?? '-' }}</td>
                    @if ($admin)
                        <td>{{ $post->createdBy->name ?? '-' }}</td>
                    @endif
                    <td>{{ $post->title ?? '-' }}</td>
                    <td>{{ substr($post->caption, 0, 75) . (strlen($post->caption) > 75 ? '...' : '') ?? '-' }}
                    </td>
                    <td>{{$post->hashtags ?? '-' }}
                    <td><img style="object-fit: cover; object-position: center" src="{{ $post->img_link }}"
                            alt="{{ $post->title }}" height="75" width="75"></td>
                    <td>
                        @if ($post->instagram === 0)
                            <button id="instagram_{{ $post->id }}" class="btn btn-primary py-1 px-3"
                                onclick="uploadToSocialMedia('{{ $post->id }}', 'instagram')">Post</button>
                        @else
                            <span class="badge badge-secondary">Posted</span>
                        @endif
                    </td>
                    <td>
                        @if ($post->facebook === 0)
                            <button id="facebook_{{ $post->id }}" class="btn btn-primary py-1 px-3"
                                onclick="uploadToSocialMedia('{{ $post->id }}', 'facebook')">Post</button>
                        @else
                            <span class="badge badge-secondary">Posted</span>
                        @endif
                    </td>
                    <td>
                        @if ($post->linkedin === 0)
                            <button id="linkedin_{{ $post->id }}" class="btn btn-primary py-1 px-3"
                                onclick="uploadToSocialMedia('{{ $post->id }}', 'linkedin')">Post</button>
                        @else
                            <span class="badge badge-secondary">Posted</span>
                        @endif
                    </td>
                    @if (!$admin)
                        <td>
                            <div style="display: flex;height:100%; gap:12px;">
                                <span onclick="(()=>{window.location.href = '{{ url('social/edit', $post->id) }}'})()"
                                    style="min-width:70px; display:flex;align-items:center;gap:12px;"
                                    class="btn btn-warning py-1 px-3"><i
                                        class="fa-regular fa-pen-to-square"></i>Edit</span>
                                <span
                                    onclick="(()=>{window.location.href = '{{ url('social/delete', $post->id) }}'})()"
                                    style="min-width:70px; display:flex;align-items:center;gap:12px;"
                                    class="btn btn-danger py-1 px-3"><i class="fa-solid fa-trash"></i>Delete</span>
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
