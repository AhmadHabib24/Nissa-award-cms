@props([
    'captchaQuestion',
    'returnCategory',
    'returnDestination' => 'vote',
    'votingPublic' => true,
])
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
            <p class="text-gray-500 text-sm mb-6">You are voting for <strong class="text-nissa-magenta" x-text="selectedNomineeName"></strong>. Please enter your details to confirm.</p>

            @if($votingPublic)
                <form :action="'/vote/' + selectedNomineeId" method="POST" class="text-left">
                    @csrf
                    <input type="hidden" name="return_category" value="{{ $returnCategory }}">
                    <input type="hidden" name="return_destination" value="{{ $returnDestination }}">
                    <div class="absolute -left-[9999px] opacity-0 h-0 w-0 overflow-hidden" aria-hidden="true">
                        <label for="vote-company">Company</label>
                        <input type="text" name="company" id="vote-company" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="mb-4">
                        <input type="text" name="voter_name" required placeholder="Enter your full name" value="{{ old('voter_name') }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-nissa-magenta focus:border-nissa-magenta outline-none transition">
                    </div>
                    <div class="mb-4">
                        <input type="email" name="voter_email" required placeholder="Enter your email address" value="{{ old('voter_email') }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-nissa-magenta focus:border-nissa-magenta outline-none transition">
                    </div>
                    <div class="mb-4">
                        <input type="tel" name="voter_phone" required placeholder="Enter your phone number" value="{{ old('voter_phone') }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-nissa-magenta focus:border-nissa-magenta outline-none transition">
                    </div>
                    <div class="mb-4">
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Security check</label>
                        <p class="text-sm text-nissa-dark font-semibold mb-2">{{ $captchaQuestion }} = ?</p>
                        <input type="number" name="captcha_answer" required inputmode="numeric" placeholder="Your answer" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-nissa-magenta focus:border-nissa-magenta outline-none transition">
                    </div>
                    <button type="submit" class="w-full text-white bg-nissa-magenta hover:bg-nissa-pink font-bold rounded-xl text-lg px-5 py-3 text-center transition shadow-md">
                        Submit Vote
                    </button>
                </form>
            @else
                <p class="text-gray-600 text-sm mb-4">Public voting is temporarily closed. Please check back later.</p>
                <button type="button" @click="votingModalOpen = false" class="w-full text-nissa-dark bg-gray-100 font-bold rounded-xl text-lg px-5 py-3">
                    Close
                </button>
            @endif
        </div>
    </div>
</div>