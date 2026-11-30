@props(['nominees' => collect(), 'categories' => collect()])
@php
    $nomineesForJs = $nominees->map(function ($nominee) {
        return [
            'id' => $nominee->id,
            'name' => $nominee->name,
            'category_id' => (string) $nominee->category_id,
            'category_name' => $nominee->category?->name ?? 'Nominee',
            'votes_count' => $nominee->votes_count ?? 0,
            'photo' => $nominee->profile_photo
                ? \Illuminate\Support\Facades\Storage::url($nominee->profile_photo)
                : 'https://ui-avatars.com/api/?name='.urlencode($nominee->name).'&background=f3f4f6&color=9D2254',
        ];
    })->values();
@endphp
<section class="py-20 bg-nissa-light"
    x-data="featuredNominees({ nominees: @js($nomineesForJs), perPage: 12 })">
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

        <div class="max-w-xl mx-auto mb-10 text-left">
            <label for="featured-category" class="text-xs font-bold uppercase tracking-widest text-nissa-magenta block text-center mb-2">Filter by category</label>
            <select id="featured-category" x-model="selectedCategory" @change="page = 1"
                class="w-full rounded-2xl border-2 border-gray-200 bg-white px-5 py-3 text-base font-semibold text-nissa-dark shadow-sm focus:border-nissa-magenta focus:ring-2 focus:ring-nissa-magenta/30 outline-none transition">
                <option value="all">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <template x-if="paginatedNominees.length === 0">
                <div class="col-span-full py-12 bg-white rounded-xl shadow-sm border border-gray-100 text-center">
                    <p class="text-gray-500">No nominees in this category yet.</p>
                </div>
            </template>
            <template x-for="nominee in paginatedNominees" :key="nominee.id">
                <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col text-left">
                    <img :src="nominee.photo" :alt="nominee.name" class="w-full h-64 object-cover object-top" loading="lazy" />
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="font-bold text-lg" x-text="nominee.name"></h3>
                        <p class="text-nissa-sage text-sm font-medium mb-4" x-text="nominee.category_name"></p>
                        <div class="mt-auto flex justify-between items-center gap-2">
                            <span class="inline-flex items-center bg-gray-100 text-gray-700 rounded-full px-3 py-1 text-xs font-bold">
                                <i class="fa-solid fa-check-to-slot mr-1 text-nissa-magenta"></i>
                                <span x-text="nominee.votes_count + ' Votes'"></span>
                            </span>
                            <button type="button"
                                @click="openVoteModal(nominee)"
                                class="bg-nissa-magenta text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide hover:bg-nissa-pink transition shrink-0">
                                Vote
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <p class="inline-flex items-center bg-gray-100 text-gray-700 rounded-full px-4 py-2 text-xs font-bold mb-5 mt-10"
            x-show="filteredNominees.length > perPage">
            Showing <span x-text="((page - 1) * perPage) + 1"></span>–<span x-text="Math.min(page * perPage, filteredNominees.length)"></span>
            of <span x-text="filteredNominees.length"></span> nominees
        </p>

        <div x-show="totalPages > 1" class="flex flex-wrap justify-center items-center gap-3 mt-4">
            <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page === 1"
                class="px-5 py-2 rounded-full font-bold text-sm border border-gray-200 bg-white disabled:opacity-40 hover:border-nissa-magenta transition">
                Previous
            </button>
            <span class="text-sm font-semibold text-gray-600" x-text="'Page ' + page + ' of ' + totalPages"></span>
            <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages"
                class="px-5 py-2 rounded-full font-bold text-sm border border-gray-200 bg-white disabled:opacity-40 hover:border-nissa-magenta transition">
                Next
            </button>
        </div>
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
                    <input type="hidden" name="return_category" :value="selectedCategory">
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
</section>

@once
    @push('head')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('featuredNominees', (config) => ({
                    nominees: config.nominees || [],
                    perPage: config.perPage || 12,
                    selectedCategory: 'all',
                    page: 1,
                    votingModalOpen: false,
                    selectedNomineeId: null,
                    selectedNomineeName: '',
                    get filteredNominees() {
                        if (this.selectedCategory === 'all') {
                            return this.nominees;
                        }
                        return this.nominees.filter((n) => n.category_id === String(this.selectedCategory));
                    },
                    get totalPages() {
                        return Math.max(1, Math.ceil(this.filteredNominees.length / this.perPage));
                    },
                    get paginatedNominees() {
                        const start = (this.page - 1) * this.perPage;
                        return this.filteredNominees.slice(start, start + this.perPage);
                    },
                    openVoteModal(nominee) {
                        this.selectedNomineeId = nominee.id;
                        this.selectedNomineeName = nominee.name;
                        this.votingModalOpen = true;
                    },
                }));
            });
        </script>
    @endpush
@endonce