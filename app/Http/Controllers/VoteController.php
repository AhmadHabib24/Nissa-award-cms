<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Nominee;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VoteController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->whereHas('nominees', fn ($query) => $query->where('status', 'approved'))
            ->orderBy('name')
            ->get();

        $categoryId = $request->integer('category');
        $category = $categoryId
            ? (Category::query()->find($categoryId) ?? $categories->first())
            : $categories->first();

        $nominees = $category
            ? Nominee::query()
                ->where('category_id', $category->id)
                ->where('status', 'approved')
                ->orderBy('name')
                ->get()
            : collect();

        return view('vote.index', compact('categories', 'category', 'nominees'));
    }

    public function show($id): RedirectResponse
    {
        return redirect()->route('vote.index', ['category' => $id]);
    }

    public function store(Request $request, $id)
    {
        $nominee = Nominee::findOrFail($id);

        $request->validate([
            'voter_name' => 'required|string|max:255',
            'voter_email' => 'required|email',
            'voter_phone' => 'required|string|max:20',
        ]);

        $existingVote = Vote::where('voter_email', $request->voter_email)
            ->where('category_id', $nominee->category_id)
            ->where('edition_id', $nominee->edition_id)
            ->first();

        if ($existingVote) {
            return back()->with('error', 'You have already voted in this category using this email address.');
        }

        $vote = new Vote();
        $vote->nominee_id = $nominee->id;
        $vote->category_id = $nominee->category_id;
        $vote->edition_id = $nominee->edition_id;
        $vote->voter_name = $request->voter_name;
        $vote->voter_email = $request->voter_email;
        $vote->voter_phone = $request->voter_phone;
        $vote->ip_address = $request->ip();
        $vote->save();

        return redirect()
            ->route('vote.index', ['category' => $nominee->category_id])
            ->with('success', 'Your vote for '.$nominee->name.' has been recorded successfully!');
    }
}