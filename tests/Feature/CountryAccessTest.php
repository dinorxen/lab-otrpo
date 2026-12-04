<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class CountryAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_view_the_catalog_but_cannot_manage_countries(): void
    {
        $this->get('/countries')->assertOk()->assertDontSee(route('countries.create'), false);
        $this->get('/countries/create')->assertRedirect('/login');
        $this->post('/countries')->assertRedirect('/login');
        $this->get('/users')->assertRedirect('/login');
    }

    public function test_the_user_list_links_by_username_and_each_country_list_has_only_the_selected_owner(): void
    {
        $owner = User::factory()->create(['username' => 'country-owner']);
        $viewer = User::factory()->create();
        $this->actingAs($owner)->post('/countries', $this->countryData('Австрия') + [
            'description' => str_repeat('а', Country::DESCRIPTION_MIN),
            'user_id' => $viewer->id,
        ])->assertRedirect('/countries')->assertSessionHasNoErrors();
        $country = Country::query()->sole();
        $this->assertSame($owner->id, $country->user_id);
        $this->get('/countries')->assertSee(route('countries.edit', $country), false);

        $this->actingAs($viewer->fresh());
        Country::create($this->countryData('Франция'));

        $this->get('/users')->assertOk()->assertSee('/users/country-owner/countries');
        foreach (['/users/country-owner/countries', '/users/id/'.$owner->id.'/countries'] as $path) {
            $this->get($path)->assertOk()->assertSee('Австрия')->assertDontSee('Франция')
                ->assertDontSee(route('countries.edit', $country), false)
                ->assertDontSee(route('countries.destroy', $country).'" method="POST"', false);
        }
        $this->get(route('countries.edit', $country))->assertForbidden();
        $this->put(route('countries.update', $country), $this->countryData('Австрия'))->assertForbidden();
        $this->delete(route('countries.destroy', $country))->assertForbidden();
    }

    public function test_owner_can_soft_delete_and_admin_can_manage_any_countrys_trash(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($owner);
        $country = Country::create($this->countryData('Франция'));
        $fact = $country->historicalFacts()->create(['year' => 1889, 'text' => 'Открытие Эйфелевой башни']);

        $this->delete(route('countries.destroy', $country))->assertRedirect('/countries');
        $this->assertSoftDeleted($country);
        $this->get(route('users.countries', $owner))->assertOk()->assertDontSee('Франция');
        $this->get('/countries/trashed')->assertForbidden();
        $this->patch(route('countries.restore', $country))->assertForbidden();
        $this->delete(route('countries.force-delete', $country))->assertForbidden();

        $this->actingAs($admin);
        $this->get(route('users.countries', $owner))->assertOk()->assertSee('Франция')->assertSee('Восстановить');
        $this->get('/countries/trashed')->assertOk()->assertSee('Франция');
        $this->patch(route('countries.restore', $country))->assertRedirect('/countries/trashed');
        $this->assertNotSoftDeleted($country);
        $this->assertModelExists($fact);
        $this->get(route('countries.edit', $country))->assertOk();
        $this->put(route('countries.update', $country), ['area' => 200] + $this->countryData('Франция'))
            ->assertRedirect('/countries')->assertSessionHasNoErrors();
        $this->assertSame(200, $country->fresh()->area);
        $this->delete(route('countries.force-delete', $country))->assertNotFound();

        $this->delete(route('countries.destroy', $country))->assertRedirect('/countries');
        $this->delete(route('countries.force-delete', $country))->assertRedirect('/countries/trashed');
        $this->assertModelMissing($country);
        $this->assertModelMissing($fact);
    }

    public function test_restore_keeps_the_deleted_country_when_the_name_is_already_in_use(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $original = Country::create($this->countryData('Франция'));
        $original->delete();
        $replacement = Country::create($this->countryData('Франция'));

        $this->from('/countries/trashed')->patch(route('countries.restore', $original))
            ->assertRedirect('/countries/trashed')->assertSessionHasErrors('name');
        $this->assertSoftDeleted($original);
        $this->assertNotSoftDeleted($replacement);
    }

    public function test_model_events_reject_direct_changes_that_the_user_cannot_make(): void
    {
        $this->assertThrows(fn () => Country::create($this->countryData('Франция')), AuthorizationException::class);

        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($owner);
        $country = Country::create($this->countryData('Франция'));
        $fact = $country->historicalFacts()->create(['year' => 1889, 'text' => 'Открытие Эйфелевой башни']);

        $this->actingAs($other);
        $this->assertThrows(fn () => $country->fresh()->update(['area' => 200]), AuthorizationException::class);
        $this->assertThrows(fn () => $country->fresh()->delete(), AuthorizationException::class);
        $this->assertThrows(fn () => $fact->update(['year' => 1890]), AuthorizationException::class);
        $this->assertThrows(fn () => $country->fresh()->forceFill(['user_id' => $other->id])->save(), HttpException::class);

        $this->actingAs($owner);
        $country->delete();
        $this->assertThrows(fn () => $country->restore(), AuthorizationException::class);
        $this->assertThrows(fn () => $country->forceDelete(), AuthorizationException::class);
        $this->assertThrows(fn () => $country->fresh()->forceFill(['deleted_at' => null])->save(), HttpException::class);
        $this->assertSoftDeleted($country);
    }

    private function countryData(string $name): array
    {
        return ['name' => $name, 'government_form' => 'Республика', 'area' => 100];
    }
}
