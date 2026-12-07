<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use App\Http\Requests\TagRequest;
use App\Models\Contact;
use App\Models\Category;
use App\Models\Tag;
use App\Http\Resources\ContactResource;
use App\Http\Resources\TagResource;
use App\Http\Resources\CategoryResource;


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

    return response()->json([
        'data' => [
        'contacts' => $contacts,
        'categories' => $categories,
        'tags' => $tags,
        ]
    ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContactRequest $request)
    {
        $validated = $request->validated();
        $contact = Contact::create($validated);
        $contact->tags()->attach($validated['tag_ids']);

        return (new ContactResource($contact))
        ->additional(['message' => 'お問い合わせを作成しました'])
        ->response()
        ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $contact = Contact::find($id);

        if (!$contact) {
        return response()->json([
            'message' => 'お問い合わせ内容が見つかりません'
        ], 404);
    }

        return new ContactResource($contact);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ContactRequest $request, string $id)
    {
        $contact = Contact::find($id);
        $validated = $request->validated();

        if (!$contact) {
        return response()->json([
            'message' => 'お問い合わせ内容が見つかりません'
        ], 404);
        }
        $contact->update($validated);

        return (new ContactResource($contact))
        ->additional(['message' => 'お問い合わせを更新しました'])
        ->response()
        ->setStatusCode(201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $contact = Contact::find($id);

        if (!$contact) {
        return response()->json([
            'message' => 'お問い合わせ内容が見つかりません'
        ], 404);
    }

    $contact->delete();

    return response()->json(null, 204);
    }
}
