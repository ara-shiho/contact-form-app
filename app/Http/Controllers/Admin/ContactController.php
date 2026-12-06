<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Http\Requests\TagRequest;
use App\Models\Contact;
use App\Models\Category;
use App\Models\Tag;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = Contact::with(['category', 'tags']);

    if ($request->filled('keyword')) {
        $keyword = $request->input('keyword');
        $query->where(function ($q) use ($keyword) {
            $q->where('last_name', 'like', '%' . $keyword . '%')
              ->orWhere('first_name', 'like', '%' . $keyword . '%')
              ->orWhere('email', 'like', '%' . $keyword . '%');
        });
    }

    if ($request->filled('gender') && $request->input('gender') != 0) {
        $query->where('gender', $request->input('gender'));
    }

    if ($request->filled('category_id')) {
        $query->where('category_id', $request->input('category_id'));
    }

    if ($request->filled('date')) {
        $query->whereDate('created_at', $request->input('date'));
    }

    $contacts = $query->latest()
        ->paginate(7)
        ->withQueryString();

    $categories = Category::all();
    $tags = Tag::all();

    return view('admin.index', compact('contacts', 'categories', 'tags'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create(TagRequest $request)
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store()
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $contact = Contact::findOrFail($id);

        return view('admin.show', compact('contact'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Contact::findOrFail($id)->delete();

        return redirect()->route('admin.contact.index');
    }
}
