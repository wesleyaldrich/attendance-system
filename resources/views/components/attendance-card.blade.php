<div class="attendance-card">
    <div class="attendance-content d-flex flex-row">
        <div class="img-container p-1">
            <img src="{{ asset('pfp.png') }}" alt="profile picture">
        </div>
        <div class="user-details d-flex flex-column">
            <h4 class="name">{{ $entry['name'] }}</h4>
            <h4 class="class-code">{{ $entry['class'] }}</h4>
            <h4 class="type">{{ $entry['clock_type'] }}</h4>
        </div>
        <div class="right p-1">
            <div class="timestamp">
                <h4>{{ $entry['clock_time']->hour }}</h4>
                <h4>{{ $entry['clock_time']->minute }}</h4>
            </div>
        </div>
    </div>
</div>
