<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\HistoricalFactResource;
use App\Http\Controllers\Controller;
use App\Models\HistoricalFact;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

class HistoricalFactApiController extends Controller
{
    public function index()
    {
        $facts = HistoricalFact::with('country')->get();

        return HistoricalFactResource::collection($facts);
    }

    public function show(HistoricalFact $historicalFact)
    {
        $historicalFact->load('country');

        return new HistoricalFactResource($historicalFact);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'country_id' => [
                'required',
                'integer',
                Rule::exists('countries', 'id')->whereNull('deleted_at'),
            ],

            'year' => HistoricalFact::FORM_RULES['year'],

            'text' => HistoricalFact::FORM_RULES['text'],
        ]);

        $fact = HistoricalFact::create($data);

        $fact->load('country');

        return (new HistoricalFactResource($fact))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, HistoricalFact $historicalFact)
    {
        Gate::authorize('manage-fact', $historicalFact);

        $data = $request->validate([
            'year' => HistoricalFact::FORM_RULES['year'],

            'text' => HistoricalFact::FORM_RULES['text'],
        ]);

        $historicalFact->fill($data);
        $historicalFact->save();

        $historicalFact->load('country');

        return new HistoricalFactResource($historicalFact);
    }
}