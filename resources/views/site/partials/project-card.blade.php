<article class="project-card">
<a class="project-media" href="{{ route('projects.show',['project'=>$project->slug]) }}">
@if($project->cover)
<img src="{{ route('projects.image',['project'=>$project->slug,'image'=>$project->cover]) }}" alt="{{ $project->cover->alt_text ?? '' }}" loading="lazy" decoding="async">
@else
<span aria-hidden="true">✦</span>
@endif
</a><div class="project-card-body"><div class="eyebrow">{{ ucfirst($project->category) }} @if($project->event_date) · {{ $project->event_date->format('d M Y') }} @endif</div><h3><a href="{{ route('projects.show',['project'=>$project->slug]) }}">{{ $project->title }}</a></h3><p>{{ $project->summary }}</p><a class="text-link" href="{{ route('projects.show',['project'=>$project->slug]) }}">Read more ↗</a></div></article>
