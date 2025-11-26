<style>
    /* 1. Layout Structure using CSS Grid */
    /* Define 13 columns: 1 for day labels, 12 for the hours (6 AM to 6 PM) */
    .timeline-grid {
        display: grid;
        grid-template-columns: 80px repeat(12, 1fr); 
        /* Define 8 rows: 1 for time header, 7 for days */
        grid-template-rows: auto repeat(7, 1fr);
        border: 1px solid #ccc;
        font-family: sans-serif;
        position: relative; /* Needed for positioning the 'now' line */
        height: 400px; /* Adjust overall height as needed */
        overflow: auto;
    }

    /* 2. Base Cell Styling */
    .grid-cell {
        padding: 5px;
        border-right: 1px solid #eee;
        border-bottom: 1px solid #eee;
        position: relative;
    }

    /* 3. Header Row (Time Labels) */
    .time-header {
        background-color: #f4f4f4;
        text-align: center;
        font-size: 0.8em;
        grid-row: 1;
    }

    /* 4. Day Labels Column */
    .day-label {
        background-color: #f4f4f4;
        font-weight: bold;
        text-align: right;
        padding-right: 10px;
        grid-column: 1;
    }

    /* 5. The Moving Vertical Line (Current Time Indicator) */
    .time-line-now {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 2px; /* The line thickness */
        background-color: red;
        z-index: 10;
        pointer-events: none;
    }

    /* 6. Event Cards (Adjust positioning based on time within the day) */
    .event-card {
        /* Positioned absolutely within the main content grid */
        position: absolute;
        top: 0; 
        height: 100%; /* Spans the full day row */
        background: #e0f2fe; 
        border: 1px solid #0284c7; 
        padding: 5px; 
        font-size: 0.7em;
        z-index: 5;
        overflow: hidden;
    }
</style>

<div class="timeline-grid">
    <!-- Empty top-left cell -->
    <div class="grid-cell time-header"></div> 

    <!-- Time Headers (6 AM to 6 PM) -->
    @for ($hour = 6; $hour <= 18; $hour++)
        <div class="grid-cell time-header">
            {{ \Carbon\Carbon::createFromTime($hour, 0)->format('g A') }}
        </div>
    @endfor

    <!-- Day Rows and Events -->
    @foreach($days as $index => $day)
        <!-- Day Label -->
        <div class="grid-cell day-label" style="grid-row: {{ $index + 2 }};">
            {{ ucfirst($day) }}
        </div>

        <!-- Content Cells for the Day (12 cells for the hours) -->
        @for ($hour = 6; $hour < 18; $hour++)
            <div class="grid-cell" style="grid-row: {{ $index + 2 }}; grid-column: {{ $hour - 6 + 2 }};">
                {{-- Events are positioned here by JS/CSS magic --}}
            </div>
        @endfor
        
        {{-- Place events within the entire day row using absolute positioning --}}
        @if(isset($events[$day]))
            @foreach($events[$day] as $event)
                @php
                    [$hh, $mm] = explode(':', $event->time);
                    $startMinutes = ((int)$hh * 60) + (int)$mm;
                    $timelineStartMinutes = 6 * 60; // 6 AM
                    $timelineEndMinutes = 18 * 60; // 6 PM
                    $totalTimelineMinutes = $timelineEndMinutes - $timelineStartMinutes; // 720 minutes
                    
                    // Calculate Left Position (Percentage from the start of the 6am-6pm window)
                    $leftPercent = (($startMinutes - $timelineStartMinutes) / $totalTimelineMinutes) * 100;
                @endphp
                {{-- Position the card in the correct row (grid-row) and use percentage for left offset --}}
                <div class="event-card" style="grid-row: {{ $index + 2 }}; grid-column: 2 / span 12; left: {{ $leftPercent }}%;">
                    <strong>{{ $event->title }}</strong> ({{ $event->time }})
                </div>
            @endforeach
        @endif

    @endforeach

    <!-- The moving vertical line (positioned absolutely over the whole grid content) -->
    <div class="time-line-now" style="display: none;"></div>
</div>


<!-- jQuery is loaded here with a VALID CDN link -->
 <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script>

   
    
// Total minutes in the visible window (6 AM to 6 PM)
const VISIBLE_MINUTES = 720; 

function getMinutesFromMidnight(date) {
    return date.getHours() * 60 + date.getMinutes();
}

function updateLinePosition() {
    const now = new Date();
    const minutesSinceMidnight = getMinutesFromMidnight(now);
    const timelineStartMinutes = 6 * 60; // 6 AM
    const timelineEndMinutes = 18 * 60; // 6 PM
    
    // Check if the current time is within the 6 AM to 6 PM display window
    if (minutesSinceMidnight >= timelineStartMinutes && minutesSinceMidnight <= timelineEndMinutes) {
        
        // Calculate minutes elapsed since 6 AM
        const elapsedMinutes = minutesSinceMidnight - timelineStartMinutes;
        
        // Calculate the horizontal position as a percentage of the content width
        const leftPercent = (elapsedMinutes / VISIBLE_MINUTES) * 100;

        // Position the line container across the content area (from column 2 onwards)
        $('.time-line-now').css({
            'left': `calc(80px + ${leftPercent}% - 1px)`, /* 80px is the width of the day label column */
            'display': 'block'
        });

    } else {
        // Hide the line if outside viewing hours
        $('.time-line-now').hide();
    }
}

// Update the line position every second
setInterval(updateLinePosition, 1000);
updateLinePosition(); // Initial placement

</script>
