@extends('layouts.dashboard')
@section('title',$project->exists?'Edit Project':'Add Project')
@section('content')
<a class="mini-link" href="{{ route('admin.projects') }}">← Projects &amp; activities</a>
<h1 class="dash-title">{{ $project->exists?'Manage initiative':'Add initiative' }}</h1>
<form class="form-card" method="post" action="{{ $project->exists?route('admin.projects.update',$project):route('admin.projects.store') }}">
@csrf
@if($project->exists)
@method('PUT')
@endif
<label>Title<input name="title" required maxlength="160" value="{{ old('title',$project->title) }}"></label>
<div class="form-pair"><label>Category<select name="category"><option value="project" @selected(old('category',$project->category)==='project')>Project</option><option value="activity" @selected(old('category',$project->category)==='activity')>Activity / event</option></select></label><label>Event / project date (optional)<input type="date" name="event_date" value="{{ old('event_date',$project->event_date?->format('Y-m-d')) }}"></label></div>
<label>Location<input name="location" maxlength="160" value="{{ old('location',$project->location) }}"></label>
<label>Short summary<textarea name="summary" rows="3" required maxlength="500">{{ old('summary',$project->summary) }}</textarea></label>
<label>Full description (plain text)<textarea name="description" rows="10" required maxlength="30000">{{ old('description',$project->description) }}</textarea></label>
<div class="form-pair"><label>Publication status<select name="status">
@foreach(['draft','published','archived'] as $status)
<option value="{{ $status }}" @selected(old('status',$project->status)===$status)>{{ ucfirst($status) }}</option>
@endforeach
</select></label><label>Feature on home page<select name="featured"><option value="0" @selected(!old('featured',$project->featured))>No</option><option value="1" @selected(old('featured',$project->featured))>Yes</option></select></label></div>
<label class="subject-choice"><input type="checkbox" name="publish_confirmed" value="1"> I confirm that information is accurate and public images have appropriate permissions (required to publish).</label>
<button class="btn btn-maroon">Save initiative</button>
@if($project->exists && $project->isPublished())
<a class="mini-link" href="{{ route('projects.show',['project'=>$project->slug]) }}">View public page ↗</a>
@endif
</form>
@if($project->exists)
<section class="panel" style="margin-top:24px"><h3>Image gallery</h3><p class="muted">Up to 30 images per initiative. Upload JPG, PNG or WebP, maximum 4 MB each. Select a cover image and provide descriptive alt text.</p>
<form class="form-card" method="post" enctype="multipart/form-data" action="{{ route('admin.projects.images.store',$project) }}">
@csrf
<label>Choose images<input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" required></label>
<label class="subject-choice"><input type="checkbox" name="permission" value="1" required> I confirm appropriate permission to publish these photos, including guardian permission where minors are identifiable.</label>
<button class="btn btn-maroon">Upload images</button>
</form>
<div class="project-admin-gallery">
@foreach($project->images as $image)
<article class="panel"><img src="{{ route('admin.projects.images.show',[$project,$image]) }}" alt="{{ $image->alt_text ?? '' }}" loading="lazy">
<form method="post" class="form-card" action="{{ route('admin.projects.images.update',[$project,$image]) }}">
@csrf
@method('PUT')
<label>Alt text<input name="alt_text" maxlength="200" value="{{ $image->alt_text }}"></label><label>Display order<input type="number" name="sort_order" min="0" max="9999" required value="{{ $image->sort_order }}"></label>
<label class="subject-choice"><input type="checkbox" name="is_cover" value="1" @checked($image->is_cover)> Cover image</label><button class="btn btn-outline">Save image</button></form>
<form method="post" action="{{ route('admin.projects.images.delete',[$project,$image]) }}" onsubmit="return confirm('Remove this image?')">
@csrf
@method('DELETE')
<button class="mini-link" type="submit">Remove image</button></form></article>
@endforeach
</div></section>
@endif
@endsection
