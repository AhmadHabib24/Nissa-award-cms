<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Nominee;
use App\Models\Vote;
use App\Support\VoteCaptcha;
use App\Support\VotePhone;
use App\Support\VotingSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VoteController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->whereHas('nominees', fn ($query) => $query->where('status', 'approved'))
            ->orderBy('name')
            ->get();

        $categoryFilter = $request->input('category');
        $showAll = blank($categoryFilter) || $categoryFilter === 'all';

        $nomineesQuery = Nominee::query()
            ->with('category:id,name')
            ->withCount(['votes as votes_count' => fn ($query) => $query->where('status', 'valid')])
            ->where('status', 'approved')
            ->orderBy('name');

        $category = null;

        if (! $showAll) {
            $categoryId = (int) $categoryFilter;
            $category = Category::query()->find($categoryId) ?? $categories->first();
            if ($category) {
                $nomineesQuery->where('category_id', $category->id);
            }
        }

        $nominees = $nomineesQuery->paginate(12)->withQueryString();

        $captcha = VoteCaptcha::refresh();
        $votingPublic = VotingSettings::isPublicVisible();

        return view('vote.index', compact(
            'categories',
            'category',
            'nominees',
            'showAll',
            'categoryFilter',
            'captcha',
            'votingPublic',
        ));
    }

    public function show($id): RedirectResponse
    {
        return redirect()->route('vote.index', ['category' => $id]);
    }

    public function store(Request $request, $id): RedirectResponse
    {
        if (! VotingSettings::isPublicVisible()) {
            return back()->with('error', 'Public voting is currently closed.');
        }

        $nominee = Nominee::findOrFail($id);

        $request->validate([
            'voter_name' => 'required|string|max:255',
            'voter_email' => 'required|email|max:255',
            'voter_phone' => 'required|string|max:20',
            'captcha_answer' => 'required|numeric',
            'return_category' => 'nullable|string',
            'return_destination' => 'nullable|in:home,vote',
            'company' => 'nullable|string|max:255',
        ]);

        if (! VoteCaptcha::validate($request->input('captcha_answer'))) {
            VoteCaptcha::refresh();

            return back()
                ->withInput()
                ->with('error', 'Incorrect security check. Please solve the math question and try again.');
        }

        VoteCaptcha::forget();

        $email = strtolower(trim($request->voter_email));

        $existingVote = Vote::query()
            ->where('edition_id', $nominee->edition_id)
            ->where('source', 'user')
            ->whereRaw('LOWER(voter_email) = ?', [$email])
            ->first();

        if ($existingVote) {
            return back()
                ->withInput()
                ->with('error', 'This email has already been used to vote. Only one vote is allowed per email address.');
        }

        $phoneNormalized = VotePhone::normalize($request->voter_phone);

        if ($phoneNormalized === null || strlen($phoneNormalized) < 10) {
            return back()
                ->withInput()
                ->with('error', 'Please enter a valid phone number.');
        }

        $existingPhoneVote = Vote::query()
            ->where('edition_id', $nominee->edition_id)
            ->where('source', 'user')
            ->where('voter_phone_normalized', $phoneNormalized)
            ->exists();

        if ($existingPhoneVote) {
            return back()
                ->withInput()
                ->with('error', 'This phone number has already been used to vote. Only one vote is allowed per phone number.');
        }

        [$status, $reason] = $this->assessVoteRisk($request);

        $vote = new Vote();
        $vote->nominee_id = $nominee->id;
        $vote->category_id = $nominee->category_id;
        $vote->edition_id = $nominee->edition_id;
        $vote->voter_name = $request->voter_name;
        $vote->voter_email = $email;
        $vote->voter_phone = $request->voter_phone;
        $vote->voter_phone_normalized = $phoneNormalized;
        $vote->ip_address = $request->ip();
        $vote->source = 'user';
        $vote->status = $status;
        $vote->reason = $reason;
        $vote->verified_at = now();
        $vote->save();

        Cache::forget('home.static_data');

        $message = 'Your vote for '.$nominee->name.' has been recorded successfully!';
        if ($status === 'suspicious') {
            $message .= ' Our team may review this submission.';
        }

        $returnCategory = $request->input('return_category');
        $destination = $request->input('return_destination', 'vote');

        if ($destination === 'home') {
            $homeParams = [];
            if ($returnCategory && $returnCategory !== '' && $returnCategory !== 'all') {
                $homeParams['nominee_category'] = $returnCategory;
            }

            return redirect()
                ->route('home', $homeParams)
                ->with('success', $message);
        }

        $params = ($returnCategory && $returnCategory !== '' && $returnCategory !== 'all')
            ? ['category' => $returnCategory]
            : [];

        return redirect()
            ->route('vote.index', $params)
            ->with('success', $message);
    }

    /**
     * @return array{0: string, 1: string|null}
     */
    private function assessVoteRisk(Request $request): array
    {
        $warnings = [];

        if ($request->filled('company')) {
            $warnings[] = 'Honeypot field filled (possible bot)';
        }

        $phoneDigits = preg_replace('/\D/', '', (string) $request->voter_phone);
        if (strlen($phoneDigits) < 10) {
            $warnings[] = 'Phone number looks too short';
        }

        $name = trim((string) $request->voter_name);
        if (mb_strlen($name) < 3) {
            $warnings[] = 'Name looks incomplete';
        }

        $email = strtolower((string) $request->voter_email);
        if (preg_match('/^(test|fake|bot|spam)@/i', $email)) {
            $warnings[] = 'Suspicious email pattern';
        }

        if ($warnings === []) {
            return ['valid', null];
        }

        return ['suspicious', implode('; ', $warnings)];
    }
}