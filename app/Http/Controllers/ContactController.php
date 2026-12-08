<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('contact.index', compact('categories', 'tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function confirm(ContactRequest $request)
    {
        $validated = $request->validated();
        $tagIds = $validated['tag_ids'] ?? [];

        $category = Category::find($validated['category_id']);
        $tags = ! empty($tagIds) ? Tag::find($tagIds) : collect();

        return view('contact.confirm', compact('validated', 'category', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContactRequest $request)
    {
        $validated = $request->validated();
        $tagIds = $validated['tag_ids'] ?? [];

        $contact = Contact::create($validated);
        $contact->tags()->attach($validated['tag_ids']);

        return redirect()->route('contact.thanks');
    }

    public function thanks()
    {
        return view('contact.thanks');
    }

    public function back(Request $request)
    {
        return redirect()->route('contact.index')->withInput($request->except('_token'));
    }
}
