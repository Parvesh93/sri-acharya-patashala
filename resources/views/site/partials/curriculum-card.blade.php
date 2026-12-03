@php
    $visual = match($course->slug) {
        'vedic-education' => ['photo'=>'Home/b-1.webp','icon'=>'ॐ','tone'=>'vedic','position'=>'center 45%'],
        'agama-shastra' => ['photo'=>'Home/b-4.webp','icon'=>'','tone'=>'agama','position'=>'center 52%'],
        'divya-prabandham' => ['photo'=>'Home/b-3.webp','icon'=>'','tone'=>'divya','position'=>'center 43%'],
        'sanskrit' => ['photo'=>null,'icon'=>'अ','tone'=>'sanskrit','position'=>'center'],
        'general-education' => ['photo'=>null,'icon'=>'','tone'=>'general','position'=>'center'],
        'computer-education' => ['photo'=>null,'icon'=>'','tone'=>'computer','position'=>'center'],
        'life-skills' => ['photo'=>'Gallery/Student%20Activities/PL012004.jpg','icon'=>'','tone'=>'life','position'=>'center'],
        default => ['photo'=>null,'icon'=>'','tone'=>'general','position'=>'center'],
    };
@endphp
<article class="course-card photo-card curriculum-card" data-reveal style="--reveal-delay:{{ ($i%3)*85 }}ms">
    <div class="course-media curriculum-visual visual-{{ $visual['tone'] }} {{ $visual['photo'] ? 'has-photo' : 'has-symbol' }}">
        @if($visual['photo'])
            <img class="course-photo" src="{{ asset('images/'.$visual['photo']) }}" style="object-position:{{ $visual['position'] }}" alt="" loading="lazy" decoding="async" width="700" height="420">
        @else
            <div class="curriculum-orbit" aria-hidden="true"></div>
            <div class="curriculum-emblem" aria-hidden="true">
                @if($visual['icon'])
                    <span class="script-emblem">{{ $visual['icon'] }}</span>
                @elseif($visual['tone']==='computer')
                    <svg viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="15" y="22" width="70" height="46" rx="4"/><path d="M50 68v13M35 81h30M27 35l-7 9 7 9M73 35l7 9-7 9M55 33l-10 23"/></svg>
                @else
                    <svg viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M50 77V31Q32 18 12 25v44q20-6 38 8Q68 63 88 69V25q-20-7-38 6Z"/><path d="M23 36q13-2 19 5M23 46q13-2 19 5M58 41q8-7 19-5M58 51q8-7 19-5M50 14v8M37 17l4 6M63 17l-4 6"/></svg>
                @endif
            </div>
        @endif
        <span class="curriculum-index">{{ sprintf('%02d',$i+1) }}</span>
    </div>
    <div class="course-body curriculum-body">
        <h3>{{ $course->title }}</h3>
        <p>{{ $course->summary }}</p>
    </div>
</article>
