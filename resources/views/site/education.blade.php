@extends('layouts.site')
@section('title','Education')
@section('content')
<section class="inner-hero"><div class="container"><div class="eyebrow light">OUR EDUCATION</div><h1>Education for the mind.<br><em>Values for life.</em></h1><p>Traditional learning, modern understanding and practical life skills in one integrated approach.</p></div></section>
<section class="section"><div class="container text-layout"><div><div class="eyebrow">THE GURUKULA APPROACH</div><h2>Learning shaped by<br><em>closeness and care.</em></h2></div><div class="reading"><p>At Sri Acharya Patashala, the Gurukula tradition places teacher–student learning, discipline and individual guidance at the centre of education.</p><p>The institution describes its residential programme as including boarding, food, clothes, learning materials and care for students' general wellbeing.</p></div></div></section>
<section class="section alt"><div class="container"><div class="eyebrow">SUBJECTS OF STUDY</div><h2>Explore our <em>curriculum.</em></h2><div class="course-grid">@foreach($courses as $i=>$course)<article class="course-card"><span class="course-num">{{ sprintf('%02d',$i+1) }}</span><span class="course-icon">✺</span><h3>{{ $course->title }}</h3><p>{{ $course->summary }}</p></article>@endforeach</div></div></section>
<section class="section"><div class="container notice"><div><h2>Already a student?</h2><p>Sign in to access course reading material shared by the institution.</p></div><a class="btn btn-maroon" href="{{ route('login') }}">Go to student portal ↗</a></div></section>
@endsection
