@once
    <style>
        /* ============================================================
                   TEAM HIERARCHY TREE — op- design system (light + dark)
                   Self-contained on purpose: this partial includes itself
                   recursively (pages.user_section.show_child), so its CSS/JS
                   is wrapped in a Blade "print once" block and lives right
                   here rather than only in list.blade.php. That way every
                   level of the hierarchy —
                   not just the root node rendered first — is guaranteed to
                   be styled even if this file ends up included from anywhere
                   else, or list.blade.php's own copy of these rules ever
                   drifts out of sync.
                ============================================================ */
        :root {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #33B89F;
            --op-amber: #F6A609;
            --op-danger: #FF4C61;
            --op-navy: #083A5E;
            --op-body: #5A6574;
            --op-border: #E8E8FA;
            --op-soft: #F7F7FF;
            --op-line: #cfd0f7;
            --op-bg: #fbfbff;
            --op-card: #ffffff;
            --op-card-2: #F7F7FF;
            --op-radius: 14px;
            --op-shadow: 0 12px 34px -26px rgba(8, 58, 94, .55);
            --op-shadow-lg: 0 22px 50px -26px rgba(8, 58, 94, .6);
        }

        html[data-theme="dark"] {
            --op-navy: #e8edf7;
            --op-body: #9aa6bb;
            --op-border: #262c3c;
            --op-soft: #1b2230;
            --op-line: #333a4d;
            --op-bg: #0c0f17;
            --op-card: #151A24;
            --op-card-2: #1b2230;
        }

        /* ======================================================
                   TREEVIEW — no connector lines at all. Each generation sits
                   inside a soft "pocket" container (tinted rounded box),
                   hierarchy communicated purely through nesting + shadow, not
                   literal lines. Avatars get a glowing colour-ring instead of
                   a plain border, and every action icon is a custom hover-fill
                   chip instead of a bootstrap outline button.
                   .treeview / .js-treeview / .treeview__level / .level-title /
                   the --img avatar var, data-level, and the admin action links
                   are all still present for anything else that may depend on
                   them — only the *visual* system around them changed.
                ====================================================== */
        ul.b {
            list-style-type: square !important;
        }

        .project-info {
            background: var(--op-soft);
            border: 1px dashed var(--op-line);
        }

        .treeview .btn-default {
            border-color: var(--op-border);
            border-radius: 8px;
        }

        .treeview .btn-default:hover {
            background-color: var(--op-soft);
            color: var(--op-primary);
        }

        .treeview>ul {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }

        .treeview ul {
            list-style: none;
            margin: 0;
        }

        .treeview ul li {
            position: relative;
        }

        /* depth palette — cycles every 4 levels */
        .op-node-item[data-depth="1"] {
            --rail: #3F3EED;
            --rail-2: #6b6bff;
        }

        .op-node-item[data-depth="2"] {
            --rail: #33B89F;
            --rail-2: #5fd3ba;
        }

        .op-node-item[data-depth="3"] {
            --rail: #F6A609;
            --rail-2: #ffc24c;
        }

        .op-node-item[data-depth="4"] {
            --rail: #FF4C61;
            --rail-2: #ff8695;
        }

        .op-node-item[data-depth="5"] {
            --rail: #7c5cff;
            --rail-2: #a78bfa;
        }

        /* soft nested "pocket" holding a generation of children — no lines */
        .op-node-children {
            margin: 12px 0 0 26px;
            padding: 16px 14px 6px 20px;
            background: color-mix(in srgb, var(--rail, var(--op-primary)) 4%, var(--op-card-2));
            border-radius: 18px;
            overflow: hidden;
            transition: max-height .32s cubic-bezier(.4, 0, .2, 1), opacity .25s ease;
        }

        .op-node-item+.op-node-item {
            margin-top: 12px;
        }

        .op-node-children>.op-node-item {
            margin-bottom: 12px;
        }

        .op-node-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* collapse/expand toggle — filled pill, colour-matched to depth.
                   Rotating the whole button (not just the <i> inside it) — fewer
                   nesting levels for a browser/theme reset to fight with, and
                   !important guards against any global "button svg/i { transform:
                   none }" reset rule the admin theme's base CSS might carry. */
        .op-node-toggle {
            width: 28px;
            height: 28px;
            border-radius: 10px;
            border: none;
            background: var(--op-card);
            box-shadow: 0 2px 5px rgba(8, 58, 94, .1), 0 8px 18px -12px rgba(8, 58, 94, .3);
            color: var(--rail, var(--op-primary));
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            cursor: pointer;
            transition: transform .25s ease, background .2s, color .2s, box-shadow .2s;
            transform: rotate(0deg) !important;
        }

        .op-node-toggle:hover {
            background: linear-gradient(135deg, var(--rail, var(--op-primary)), var(--rail-2, var(--op-primary)));
            color: #fff;
            box-shadow: 0 10px 20px -10px var(--rail, rgba(63, 62, 237, .6));
        }

        .op-node-toggle.op-collapsed {
            transform: rotate(-90deg) !important;
        }

        .op-node-toggle i {
            font-size: 11px;
            display: inline-block;
        }

        .op-node-toggle--leaf {
            visibility: hidden;
        }

        .op-child-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 800;
            background: color-mix(in srgb, var(--rail, var(--op-primary)) 16%, var(--op-card));
            color: var(--rail, var(--op-primary));
            margin-left: -2px;
            flex-shrink: 0;
        }

        /* the node "card" — shadow-only elevation, no boxy border */
        .treeview__level {
            display: flex;
            align-items: center;
            gap: 13px;
            flex: 1;
            min-width: 0;
            padding: 9px 16px 9px 9px;
            border-radius: 16px;
            font-weight: 700;
            border: 1px solid transparent;
            background: var(--op-card);
            color: var(--op-navy);
            box-shadow: 0 2px 6px rgba(8, 58, 94, .05), 0 14px 30px -22px rgba(8, 58, 94, .4);
            transition: transform .22s, box-shadow .22s, border-color .22s;
            animation: opPop .5s cubic-bezier(.2, .7, .3, 1) both;
        }

        .treeview__level:hover {
            transform: translateY(-3px);
            border-color: color-mix(in srgb, var(--rail, var(--op-primary)) 40%, transparent);
            box-shadow: 0 4px 10px rgba(63, 62, 237, .08), 0 22px 44px -22px var(--rail, rgba(63, 62, 237, .5));
        }

        /* dummy-node styling (was inline style="" before — themed class now) */
        .treeview__level.op-dummy-node {
            border: 1px dashed #e3a9d9 !important;
            background: color-mix(in srgb, #ff8a8a 12%, var(--op-card)) !important;
        }

        /* avatar with a glowing colour-ring (box-shadow layers) instead of a
                   plain border — no line ever touches it */
        .op-node-avatar {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            flex-shrink: 0;
            position: relative;
            background: var(--img);
            background-size: cover;
            background-position: center;
            box-shadow:
                0 0 0 3px var(--op-card),
                0 0 0 5px color-mix(in srgb, var(--rail, var(--op-primary)) 55%, transparent),
                0 10px 20px -8px var(--rail, rgba(63, 62, 237, .55));
        }

        .op-node-item[data-depth="1"]>.op-node-row .treeview__level .op-node-avatar {
            width: 52px;
            height: 52px;
            border-radius: 16px;
        }

        .op-node-item[data-depth="1"]>.op-node-row .treeview__level {
            padding: 11px 18px 11px 11px;
        }

        .op-node-info {
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .treeview .level-title {
            cursor: pointer;
            user-select: none;
            text-decoration: none !important;
            color: var(--op-navy);
            font-size: 14px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .treeview .level-title:hover {
            text-decoration: underline;
            color: var(--rail, var(--op-primary));
        }

        .op-node-info small {
            font-weight: 600;
            color: var(--rail, var(--op-body));
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        @keyframes opPop {
            from {
                opacity: 0;
                transform: translateY(10px) scale(.97);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        /* action icons — custom hover-fill chips, not bootstrap outline buttons */
        .op-node-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-left: auto;
            flex-shrink: 0;
        }

        .op-icon-btn {
            width: 30px;
            height: 30px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--op-card-2);
            color: var(--op-body);
            border: none;
            text-decoration: none;
            flex-shrink: 0;
            transition: transform .2s, background .2s, color .2s, box-shadow .2s;
        }

        .op-icon-btn:hover {
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 18px -8px rgba(63, 62, 237, .55);
        }

        .op-icon-btn svg {
            width: 14px;
            height: 14px;
        }

        /* per-node requirement/closure mini stat pills */
        .op-node-stats {
            display: inline-flex;
            gap: 6px;
            flex-shrink: 0;
            margin-left: 6px;
        }

        .op-node-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 10.5px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .op-node-pill--req {
            background: rgba(63, 62, 237, .1);
            color: var(--op-primary);
        }

        .op-node-pill--close {
            background: rgba(51, 184, 159, .12);
            color: var(--op-teal);
        }
    </style>

    <script>
        /* ── collapse/expand a node's children ────── */
        function opToggleNode(btn) {
            var li = btn.closest('.op-node-item');
            var childUl = li.querySelector(':scope > .op-node-children');
            if (!childUl) return;

            var isCollapsed = li.classList.contains('op-collapsed');

            if (isCollapsed) {
                childUl.style.maxHeight = childUl.scrollHeight + 'px';
                li.classList.remove('op-collapsed');
                btn.classList.remove('op-collapsed');
                btn.style.setProperty('transform', 'rotate(0deg)', 'important');
                setTimeout(function() {
                    if (!li.classList.contains('op-collapsed')) {
                        childUl.style.maxHeight = 'none';
                    }
                }, 320);
            } else {
                childUl.style.maxHeight = childUl.scrollHeight + 'px';
                requestAnimationFrame(function() {
                    requestAnimationFrame(function() {
                        childUl.style.maxHeight = '0px';
                    });
                });
                li.classList.add('op-collapsed');
                btn.classList.add('op-collapsed');
                btn.style.setProperty('transform', 'rotate(-90deg)', 'important');
            }
        }
    </script>
@endonce

<li class="op-node-item" data-depth="{{ $level }}">
    <div class="op-node-row">
        @if ($node->descendants->isNotEmpty())
            <button type="button" class="op-node-toggle" onclick="opToggleNode(this)" title="Expand / collapse">
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <span class="op-child-count">{{ $node->descendants->count() }}</span>
        @else
            <span class="op-node-toggle op-node-toggle--leaf"></span>
        @endif

        <div class="treeview__level {{ $node->is_dummy ? 'op-dummy-node' : '' }}" data-level="{{ levelArray($level) }}">
            <span class="op-node-avatar" style="--img:url('{{ $node->thumb() }}');"></span>

            <div class="op-node-info">
                <span class="level-title">{{ ucwords($node->name) }}</span>
                <small>{{ getRoleDisplay($node->role) }}</small>
            </div>

            {{-- Requirements received / closures achieved for this node.
                 Backend: $node->requirements_count and $node->closures_count
                 (integers) — same shape as $topPerformers in list.blade.php. --}}
            @if (isset($node->requirements_count) || isset($node->closures_count))
                <span class="op-node-stats">
                    <span class="op-node-pill op-node-pill--req"><i class="fa-solid fa-clipboard-list"></i>
                        {{ $node->requirements_count ?? 0 }}</span>
                    <span class="op-node-pill op-node-pill--close"><i class="fa-solid fa-circle-check"></i>
                        {{ $node->closures_count ?? 0 }}</span>
                </span>
            @endif

            @if (auth()->user()->role == 'admin' ||
                    auth()->user()->role == 'business_head' ||
                    auth()->user()->role == 'general_manager' ||
                    auth()->user()->role == 'senior_manager' ||
                    auth()->user()->role == 'manager')
                <span class="op-node-actions">
                    <a href="{{ route('login_as_user', [$node->id]) }}" class="op-icon-btn" title="Login as user"><i
                            data-feather="log-in"></i></a>
                    <a href="{{ route('user.edit', [$node->id]) }}" class="op-icon-btn" title="Edit"><i
                            data-feather="edit-3"></i></a>
                    <a href="#javascript" onclick="designation('{{ url('user-designation', [$node->id]) }}')"
                        class="op-icon-btn" title="Designation"><i data-feather="award"></i></a>
                </span>
            @endif
        </div>
    </div>

    @if ($node->descendants->isNotEmpty())
        @php
            $level++;
        @endphp
        <ul class="op-node-children">
            @foreach ($node->descendants as $descendant)
                @include('partner.pages.user_section.show_child', [
                    'node' => $descendant,
                    'level' => $level,
                ])
            @endforeach
        </ul>
    @endif
</li>
