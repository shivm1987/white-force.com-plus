<div class="cardView">
    @foreach ($candidates as $candidate)
        <div class="managerCards">
            <div class="nameAndProfile">
                <div class="userImg">
                    <img src="https://img.freepik.com/premium-photo/memoji-happy-man-white-background-emoji_826801-6834.jpg?semt=ais_hybrid&w=740&q=80"
                        alt="">
                </div>
                <div class="UserName">
                    <h3>{{ ucwords($candidate->candidate->name) }}</h3>
                    <p> <span class='FontIcon'><i class="fa-solid fa-briefcase"></i></span>
                        {{ ucwords($candidate->stage) }}
                    </p>
                </div>
            </div>

            <div class="restData5">
                <div class="userDetail">
                    <p class='numberIcon'><span class='FontIcon'><i class="fa-solid fa-phone"></i></span>
                        {{ $candidate->candidate->mobile }}</p>
                    <p class='emailIcon'><span class='FontIcon'><i class="fa-solid fa-envelope"></i></span>
                        {{ $candidate->candidate->email }}</p>
                </div>
                <div class="createdOn">
                    <p class='createdDate'> <span><i class="fa-regular fa-clock"></i></span> Created on
                        {{ \Carbon\Carbon::parse($candidate->created_at)->format('j F, Y') }}
                    </p>
                    <div class="CreatedBy">
                        <p> <span><i class="fa-solid fa-user"></i></span> {{ ucwords($candidate->pco->name ?? 'User') }}</p>
                        <div class="imgCreater"> <img src="{{ (!empty($candidate->pco) && !empty($candidate->pco->thumb())) ? $candidate->pco->thumb() : '' }}"
                                alt="">
                        </div>
                    </div>
                </div>
            </div>

            <div class="checkSign5">

                <label class="checkbox-control">
                    <input type="checkbox" class="checkbox candidateForSearch" value="{{ $candidate->id }}"
                        name="chk" onchange="selectedCandidate(this)">
                </label>
            </div>

        </div>
    @endforeach
</div>
