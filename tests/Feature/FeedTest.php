<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_feed_shows_only_friends_actions_newest_first(): void
    {
        [$viewer, $author, $other] = User::factory()->count(3)->create();
        $viewer->friends()->attach($author);
        $this->actingAs($author);
        $author->friends()->attach($other);
        $country = Country::create([
            'name' => 'Италия', 'area' => 301340,
            'government_form' => 'Республика', 'description' => 'Описание Италии.',
        ]);
        $fact = $country->historicalFacts()->create(['year' => -753, 'text' => 'Основание Рима']);
        $country->update(['area' => 301341]);
        $country->update(['area' => 301342]);
        $this->actingAs($other);
        $country->historicalFacts()->create(['year' => 2020, 'text' => 'Чужой факт']);

        $this->actingAs($viewer)->get('/feed')->assertOk()
            ->assertViewHas('activities', fn ($items) => $items->count() === 5)
            ->assertSeeTextInOrder(['отредактировал страну', 'отредактировал страну',
                'добавил исторический факт', 'Основание Рима', 'добавил страну', 'добавил в друзья', $other->name])
            ->assertSee('#fact-'.$fact->id)
            ->assertDontSee('Чужой факт');

        $this->actingAs($author);
        $country->delete();
        $this->actingAs($viewer)->get('/feed')->assertOk()->assertDontSee('Италия')->assertDontSee('Основание Рима');
        $viewer->friends()->detach($author);
        $this->get('/feed')->assertSee('Пока нет новостей');
    }
}
