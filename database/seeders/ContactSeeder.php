<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = Category::pluck('id');
        $tagIds = Tag::pluck('id');

        $contacts = Contact::factory()->count(20)
        ->state(fn() => [
            'category_id' => $categoryIds->random(),
        ])
        ->create();

        foreach ($contacts as $contact) {
            $count = rand(1, min(3, $tagIds->count()));

            $randomTagIds = $tagIds->random($count);

            $contact->tags()->attach($randomTagIds);
        }
    }
}
