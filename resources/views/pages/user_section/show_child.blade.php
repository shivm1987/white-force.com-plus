<li>
    <div class="treeview__level" data-level="{{ levelArray($level) }}" style='--img:url("{{ $node->thumb() }}"); {{ $node->is_dummy ? "border: 1px dashed #e3caf9 !important; background: #ffe8e8;" : "" }} {{ isset($node->is_active) && $node->is_active == 0 ? "opacity: 0.7; background: #f8fafc;" : "" }}'>
        <span class="level-title">{{ ucwords($node->name) }} <small>({{ getRoleDisplay($node->role) }})</small>
            @if(isset($node->is_active) && $node->is_active == 0)
                <span class="badge bg-danger text-white ms-1" style="font-size: 10px; padding: 2px 6px;">Inactive</span>
            @else
                <span class="badge bg-success text-white ms-1" style="font-size: 10px; padding: 2px 6px;">Active</span>
            @endif
        </span>

        @if(auth()->user()->role == 'admin' || auth()->user()->role == 'business_head' || auth()->user()->role == 'general_manager')
            <a href="{{ route('login_as_user', [$node->id]) }}"> <button class="btn btn-outline-success"
                    style="margin-left:10px; padding :2px 6px; font-size: 13px;"><i data-feather="log-in"></i></button></a>
            <a href="{{ route('user.edit', [$node->id]) }}"> <button class="btn btn-outline-primary"
                    style="margin-left:5px; padding :2px 6px; "><i data-feather="edit-3"></i></button></a>
            <a href="#javascript" onclick="designation('{{ url('user-designation', [$node->id]) }}')"
                class="btn btn-outline-info" style="margin-left:5px; padding:2px 6px;">
                <i data-feather="award"></i>
            </a>
        @endif

        {{-- Active / Inactive Toggle Button --}}
        @if($node->id != auth()->id())
            @if(isset($node->is_active) && $node->is_active == 1)
                <a href="{{ route('user.toggle_status', [$node->id]) }}" onclick="return confirm('Are you sure you want to DEACTIVATE {{ ucwords($node->name) }}?')" class="btn btn-danger btn-sm text-white" style="margin-left:8px; padding:2px 8px; font-size:11px; font-weight:600; border-radius:6px;" title="Deactivate Team Member">
                    Deactivate
                </a>
            @else
                <a href="{{ route('user.toggle_status', [$node->id]) }}" onclick="return confirm('Are you sure you want to ACTIVATE {{ ucwords($node->name) }}?')" class="btn btn-success btn-sm text-white" style="margin-left:8px; padding:2px 8px; font-size:11px; font-weight:600; border-radius:6px;" title="Activate Team Member">
                    Activate
                </a>
            @endif
        @endif
    </div>
    @if ($node->descendants->isNotEmpty())
        @php
            $level++;
        @endphp
        <ul>
            @foreach ($node->descendants as $descendant)
                @include('pages.user_section.show_child', ['node' => $descendant, 'level' => $level])
            @endforeach
        </ul>
    @endif
</li>
