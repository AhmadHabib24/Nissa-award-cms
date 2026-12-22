@extends('layouts.app')

@section('title', 'Nissa Awards 2026 - Apply Now')

@section('content')

<x-hero-banner />

<x-engagement-cards />

<x-event-schedule />

<x-image-gallery :images="$galleryImages" />

<x-core-team :teamMembers="$teamMembers" />

<x-featured-nominees
    :nominees="$featuredNominees"
    :categories="$categories"
    :show-all="$showAll"
    :category-filter="$categoryFilter"
    :voting-public="$votingPublic"
    :captcha-question="$captcha['question']"
/>

<x-hall-of-fame :pastWinners="$pastWinners" />

<x-video-gallery :videos="$videoGalleries" />

<x-event-partners :partners="$partners" />

@endsection
