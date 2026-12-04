<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ask which calendar'],
            [
                'title' => 'Ask which calendar',
                'happened_on' => 'Before you send a greeting',
                'place' => 'A mixed city',
                'summary' => 'A colleague may keep Diwali, Eid, Christmas, or none. The office party is not their feast.',
                'practice' => 'Ask. Then write the date they gave you.',
                'source' => 'Workplace custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Food you do not push'],
            [
                'title' => 'Food you do not push',
                'happened_on' => 'A shared table',
                'place' => 'Anywhere',
                'summary' => 'Pork, beef, alcohol, onion, and fasting days remove foods for reasons you may not see.',
                'practice' => 'Label the dish. Do not insist.',
                'source' => 'Table custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Photographs of prayer'],
            [
                'title' => 'Photographs of prayer',
                'happened_on' => 'A guest\'s camera',
                'place' => 'Anywhere',
                'summary' => 'A bowed head is not content.',
                'practice' => 'Put the camera down unless someone asked you to record.',
                'source' => 'Visitor ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Learn the name'],
            [
                'title' => 'Learn the name',
                'happened_on' => 'One dance',
                'place' => 'Global',
                'summary' => 'If you cannot name the people and the occasion, it is not ready for the desk.',
                'practice' => 'One card.',
                'source' => 'Dance ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Exchange, not extraction'],
            [
                'title' => 'Exchange, not extraction',
                'happened_on' => 'A tandem',
                'place' => 'Two speakers',
                'summary' => 'Each person brings their language. Neither is the content for the other to sell.',
                'practice' => 'Credit the speaker.',
                'source' => 'Language-exchange custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The same moon, three new years'],
            [
                'title' => 'The same moon, three new years',
                'happened_on' => '17 February 2026',
                'place' => 'China, Korea, Vietnam',
                'summary' => 'Spring Festival, Seollal, and Tết can fall on the same moon and still be different meals, clothes, and greetings.',
                'practice' => 'Write three cards or write none.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice; Seoul Metropolitan Government, holidays and events for 2026',
            ]
        );
    }
}
