@extends('layouts.app')
@section('title', 'Vote - Nissa Awards')
@section('content')
<div class="py-32 bg-nissa-light min-h-screen relative" x-data="{ votingModalOpen: false, selectedNomineeId: null, selectedNomineeName: '' }">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h1 class="text-4xl md:text-6xl font-black text-nissa-dark tracking-tight mb-4">Cast Your Vote</h1>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                Default is <strong class="text-nissa-magenta">All Categories</strong>. Pick a category to narrow the list, then click <strong class="text-nissa-magenta">Vote Now</strong> on your chosen nominee.
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8 rounded" role="alert">
                <p class="font-bold">Success</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded" role="alert">
                <p class="font-bold">Error</p>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded" role="alert">
                <p class="font-bold">Validation Error</p>
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($categories->isEmpty() && $nominees->isEmpty())
            <div class="py-16 bg-white rounded-xl shadow-sm border border-gray-100 text-center">
                <p class="text-gray-500">Voting categories will be announced soon.</p>
            </div>
        @else
            <div class="relative z-0 mb-12 max-w-3xl mx-auto">
                <p class="text-xs font-bold uppercase tracking-widest text-nissa-magenta text-center mb-3">Step 1 — Choose category</p>

                <form method="GET" action="{{ route('vote.index') }}" class="mb-2">
                    <label for="vote-category-select" class="sr-only">Category</label>
                    <select id="vote-category-select" name="category" onchange="this.form.submit()"
                        class="w-full rounded-2xl border-2 border-gray-200 bg-white px-5 py-4 text-base font-semibold text-nissa-dark shadow-sm focus:border-nissa-magenta focus:ring-2 focus:ring-nissa-magenta/30 outline-none transition">
                        <option value="all" @selected($showAll)>All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(!$showAll && $category && $category->id === $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
                <p class="text-center text-xs text-gray-500">
                    Showing {{ $nominees->total() }} nominee(s)
                    @if($showAll)
                        across all categories
                    @elseif($category)
                        in {{ $category->name }}
                    @endif
                </p>
            </div>

            <div class="relative z-0">
                <div class="text-center mb-12">
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Step 2 — Vote for a nominee</p>
                    <h2 class="text-2xl md:text-4xl font-black text-nissa-dark tracking-tight uppercase">
                        @if($showAll)
                            All Categories
                        @elseif($category)
                            {{ $category->name }}
                        @endif
                    </h2>
                    @if(!$showAll && $category?->description)
                        <p class="text-gray-600 max-w-3xl mx-auto mt-4">{{ $category->description }}</p>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @forelse($nominees as $nominee)
                        <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300 flex flex-col">
                            <img src="{{ $nominee->profile_photo ? Storage::url($nominee->profile_photo) : 'https://ui-avatars.com/api/?name='.urlencode($nominee->name).'&background=f3f4f6&color=9D2254' }}" alt="{{ $nominee->name }}" class="w-full h-72 object-cover" loading="lazy" />
                            <div class="p-6 flex-grow flex flex-col">
                                <h3 class="font-bold text-2xl text-nissa-dark">{{ $nominee->name }}</h3>
                                @if($showAll)
                                    <p class="text-nissa-magenta text-sm font-bold mb-2 uppercase tracking-wide">{{ $nominee->category->name ?? 'Nominee' }}</p>
                                @endif
                                <p class="text-nissa-sage text-sm font-medium mb-4 uppercase tracking-wide">{{ $nominee->profession ?? 'Nominee' }}</p>

                                @if($nominee->bio)
                                    <p class="text-gray-600 text-sm mb-6 line-clamp-3 flex-grow">{{ $nominee->bio }}</p>
                                @endif

                                <button type="button"
                                    @click="votingModalOpen = true; selectedNomineeId = '{{ $nominee->id }}'; selectedNomineeName = {{ json_encode($nominee->name) }}"
                                    class="mt-auto w-full bg-nissa-magenta text-white py-3 rounded-full font-bold uppercase tracking-widest hover:bg-nissa-pink transition shadow-lg">
                                    Vote Now
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-12 bg-white rounded-xl shadow-sm border border-gray-100 text-center">
                            <p class="text-gray-500">No nominees found for this selection.</p>
                        </div>
                    @endforelse
                </div>

                @if($nominees->hasPages())
                    <div class="mt-12">
                        {{ $nominees->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>

    <div x-show="votingModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto overflow-x-hidden bg-black bg-opacity-50 backdrop-blur-sm">
        <div @click.away="votingModalOpen = false" class="relative w-full max-w-md p-4 bg-white rounded-3xl shadow-2xl m-4 transform transition-all">
            <button type="button" @click="votingModalOpen = false" class="absolute top-4 right-4 text-gray-400 hover:text-nissa-dark">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>

            <div class="p-6 text-center">
                <div class="w-16 h-16 rounded-full bg-nissa-pink/20 flex items-center justify-center mx-auto mb-4 text-nissa-magenta text-2xl">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </div>
                <h3 class="mb-2 text-2xl font-bold text-nissa-dark">Verify Your Vote</h3>
                <p class="text-gray-500 text-sm mb-6">You are voting for <strong class="text-nissa-magenta" x-text="selectedNomineeName"></strong>. Please enter your name, email, and phone number to confirm.</p>

                <form :action="'/vote/' + selectedNomineeId" method="POST">
                    @csrf
                    <input type="hidden" name="return_category" value="{{ $showAll ? 'all' : ($category?->id ?? 'all') }}">
                    <div class="mb-4">
                        <input type="text" name="voter_name" required placeholder="Enter your full name" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-nissa-magenta focus:border-nissa-magenta outline-none transition">
                    </div>
                    <div class="mb-4">
                        <input type="email" name="voter_email" required placeholder="Enter your email address" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-nissa-magenta focus:border-nissa-magenta outline-none transition">
                    </div>
                    <div class="mb-4">
                        <input type="tel" name="voter_phone" required placeholder="Enter your phone number" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-nissa-magenta focus:border-nissa-magenta outline-none transition">
                    </div>
                    <button type="submit" class="w-full text-white bg-nissa-magenta hover:bg-nissa-pink font-bold rounded-xl text-lg px-5 py-3 text-center transition shadow-md">
                        Submit Vote
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection