@if ($chats->count() != 0)
    @foreach ($chats as $chat)
        @if ($chat->created_by == Auth::user()->id)
            <div class="d-flex justify-content-end mb-4 chat-start">
                <div class="msg_cotainer_send text-black" style="background: #e4e3e8c2 !important;width:40%;">
                    <div style=" position: absolute; right: 3px;top: -8px; cursor: pointer;" data-bs-toggle="dropdown">...
                    </div>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" onclick ="deleteChat({{ $chat->id }},this)">Delete</a>
                    </div><span> {{ $chat->chat ?? '' }} </span>

                    @if ($chat->image_path != null)
                        <div>
                            <a href="{{ url('pipeline_chats', $chat->image_path) }}" target="_blank">
                                <img src="{{ url('pipeline_chats', $chat->image_path) }}" width="100%" alt="not found"
                                    style="border-radius: 5px;margin-top:6px;">
                            </a>
                        </div>
                    @else
                    @endif
                    <span class="msg_time_send"> {{ substr($chat->created_at ?? '', 0, 11) }} | <span
                            class="text-primary">&nbsp;{{ Auth::user()->name }}</span></span>
                </div>

                <div class="img_cont_msg">
                    <img src="{{ Auth::user()->thumb() }}" class="rounded-circle user_img_msg" alt="not found">
                </div>
            </div>
        @else
            @php
                $user = \App\Models\User::find($chat->created_by);
                $image = $user->profile_image;
                if (file_exists($image)) {
                    $path = str_replace('user-image/', 'user-image/thumb/', $image);
                }
            @endphp
            <div class="d-flex justify-content-start mb-4 chat-start">
                <div class="img_cont_msg ">
                    <div class="img_cont_msg">
                        <img src="{{ url($path) }}" class="rounded-circle user_img_msg" alt="">
                    </div>
                </div>
                <div class="msg_cotainer">
                    <div style=" position: absolute; right: 3px;top: -8px; cursor: pointer;" data-bs-toggle="dropdown">
                        ...</div>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" onclick ="deleteChat({{ $chat->id }},this)">Delete</a>
                    </div>
                    {{ $chat->chat ?? '' }}
                    &nbsp;
                    @if ($chat->image_path != null)
                        <div>
                            <a href="{{ url('pipeline_chats', $chat->image_path) }}" target="_blank">
                                <img src="{{ url('pipeline_chats', $chat->image_path) }}" width="60%" alt="not found"
                                    style="border-radius: 5px;">
                            </a>
                        </div>
                    @else
                    @endif
                    <span class="msg_time">{{ substr($chat->created_at ?? '', 0, 11) }} | <span
                            class="text-white">&nbsp;{{ $user->name }}</span> </span>
                </div>
            </div>
        @endif
    @endforeach
@else
    <div class="text-center" id="start_conversation">
        <div class="m-auto" style="margin-top:75px !important;">
            <span class="fas fa-comments" style="font-size:50px;"></span>
            <br>
            <h2 class="text-dark">Start Conversation</h2>
        </div>
    </div>
@endif
