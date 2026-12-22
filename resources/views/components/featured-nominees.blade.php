@props([
    'nominees',
    'categories' => collect(),
    'showAll' => true,
    'categoryFilter' => 'all',
    'votingPublic' => true,
    'captchaQuestion' => '0 + 0',
])
<section class="py-20 bg-nissa-light" x-data="{ votingModalOpen: false, selectedNomineeId: null, selectedNomineeName: '' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-nissa-magenta mb-8">Featured Nominees</h2>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8 text-left rounded shadow-sm" role="alert">
                <p class="font-bold">Success</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-8 text-left rounded shadow-sm" role="alert">
                <p class="font-bold">Error</p>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-8 text-left rounded shadow-sm" role="alert">
                <p class="font-bold">Validation Error</p>
                <ul class="list-disc ml-5 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(!$votingPublic)
            <p class="text-sm text-gray-600 mb-8 max-w-xl mx-auto">Vote counts and public voting are temporarily hidden. Nominees are still listed below.</p>
        @endif

        <div class="max-w-xl mx-auto mb-10 text-left">
            <label for="featured-category" class="text-xs font-bold uppercase tracking-widest text-nissa-magenta block text-center mb-2">Filter by category</label>
            <form method="GET" action="{{ route('home') }}">
                <select id="featured-category" name="nominee_category" onchange="this.form.submit()"
                    class="w-full rounded-2xl border-2 border-gray-200 bg-white px-5 py-3 text-base font-semibold text-nissa-dark shadow-sm focus:border-nissa-magenta focus:ring-2 focus:ring-nissa-magenta/30 outline-none transition">
                    <option value="all" @selected($showAll)>All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(!$showAll && (string) $categoryFilter === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </form>
            <p class="text-center text-xs text-gray-500 mt-2">{{ $nominees->total() }} nominee(s) — showing {{ $nominees->count() }} on this page</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($nominees as $nominee)
                <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col text-left">
                    <img src="{{ $nominee->profile_photo ? Storage::url($nominee->profile_photo) : 'https://ui-avatars.com/api/?name='.urlencode($nominee->name).'&background=f3f4f6&color=9D2254' }}"
                         alt="{{ $nominee->name }}" class="w-full h-64 object-cover object-top" loading="lazy" decoding="async" />
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="font-bold text-lg">{{ $nominee->name }}</h3>
                        <p class="text-nissa-sage text-sm font-medium mb-4">{{ $nominee->category->name ?? 'Nominee' }}</p>
                        <div class="mt-auto flex justify-between items-center gap-2">
                            @if($votingPublic)
                                <span class="inline-flex items-center bg-gray-100 text-gray-700 rounded-full px-3 py-1 text-xs font-bold">
                                    <i class="fa-solid fa-check-to-slot mr-1 text-nissa-magenta"></i> {{ $nominee->votes_count ?? 0 }} Votes
                                </span>
                                <button type="button"
                                    @click="votingModalOpen = true; selectedNomineeId = '{{ $nominee->id }}'; selectedNomineeName = {{ json_encode($nominee->name) }}"
                                    class="bg-nissa-magenta text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide hover:bg-nissa-pink transition shrink-0">
                                    Vote
                                </button>
                            @else
                                <span class="inline-flex items-center bg-gray-100 text-gray-400 rounded-full px-3 py-1 text-xs font-bold">
                                    <i class="fa-solid fa-lock mr-1"></i> Votes hidden
                                </span>
                                <button type="button" disabled
                                    class="bg-gray-300 text-gray-500 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide cursor-not-allowed shrink-0">
                                    Locked
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 bg-white rounded-xl shadow-sm border border-gray-100 text-center">
                    <p class="text-gray-500">No nominees in this category yet.</p>
                </div>
            @endforelse
        </div>

        @if($nominees->hasPages())
            <div class="mt-12">
                {{ $nominees->onEachSide(1)->links() }}
            </div>
        @endif
    </div>

    <x-vote-verification-modal
        :captcha-question="$captchaQuestion"
        :return-category="$showAll ? 'all' : $categoryFilter"
        return-destination="home"
        :voting-public="$votingPublic"
    />
</section>