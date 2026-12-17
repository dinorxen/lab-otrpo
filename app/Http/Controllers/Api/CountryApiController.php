<?php

namespace App\Http\Controllers\Api;

use Closure;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryApiController extends Controller
{
    public function index(Request $request)
    {
        $friendIds = $request->user()
            ->friends()
            ->pluck('users.id');

        $countries = Country::all();

        foreach ($countries as $country) {
            $country->is_friend = $friendIds->contains($country->user_id);
        }

        return response()->json($countries);
    }

    public function show(Request $request, Country $country)
    {
        $friendIds = $request->user()
            ->friends()
            ->pluck('users.id');

        $country->is_friend = $friendIds->contains($country->user_id);

        return response()->json($country);
    }

    public function store(Request $request)
    {
        Gate::authorize('create-country');

        $country = new Country();

        $data = $request->validate([
            'name' => [
                'bail',
                'required',
                'string',
                'max:255',
                'regex:/\A'.Country::NAME_PATTERN.'\z/u',

                function (string $attribute, string $value, Closure $fail): void {
                    $exists = Country::query()
                        ->where('name_key', Country::nameKey($value))
                        ->exists();

                    if ($exists) {
                        $fail('Страна с таким названием уже существует.');
                    }
                },
            ],

            'government_form' => [
                'required',
                'string',
                Rule::in($country->governmentFormOptions()),
            ],

            'area' => [
                'required',
                'integer',
                'min:1',
                'max:'.Country::AREA_MAX,
            ],

            'description' => [
                'required',
                'string',
                'min:'.Country::DESCRIPTION_MIN,
                'max:'.Country::DESCRIPTION_MAX,
            ],
        ]);

        $country->fill($data);
        $country->save();

        $country->is_friend = $request->user()
        ->friends()
        ->where('users.id', $country->user_id)
        ->exists();

        return response()->json($country, 201);
    }

    public function update(Request $request, Country $country)
    {
        Gate::authorize('manage-country', $country);

        $data = $request->validate([
            'name' => [
                'bail',
                'required',
                'string',
                'max:255',
                'regex:/\A'.Country::NAME_PATTERN.'\z/u',

                function (string $attribute, string $value, Closure $fail) use ($country): void {
                    $exists = Country::query()
                        ->where('name_key', Country::nameKey($value))
                        ->whereKeyNot($country->id)
                        ->exists();

                    if ($exists) {
                        $fail('Страна с таким названием уже существует.');
                    }
                },
            ],

            'government_form' => [
                'required',
                'string',
                Rule::in($country->governmentFormOptions()),
            ],

            'area' => [
                'required',
                'integer',
                'min:1',
                'max:'.Country::AREA_MAX,
            ],

            'description' => [
                'required',
                'string',
                'min:'.Country::DESCRIPTION_MIN,
                'max:'.Country::DESCRIPTION_MAX,
            ],
        ]);

        $country->fill($data);
        $country->save();

        $country->is_friend = $request->user()
        ->friends()
        ->where('users.id', $country->user_id)
        ->exists();

        return response()->json($country);
    }
}
