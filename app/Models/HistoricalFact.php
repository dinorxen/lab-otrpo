<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

class HistoricalFact extends Model
{
    public const PHOTO_DIRECTORY = 'historical-facts';

    public const FORM_RULES = [
        'year' => 'required|integer|between:-9999,9999|not_in:0',
        'text' => 'required|string|max:5000',
        'photo' => 'bail|nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ];

    public const FORM_MESSAGES = [
        'year.*' => 'Введите целый год от −9999 до 9999, кроме нуля.',
        'text.required' => 'Введите текст исторического факта.',
        'text.max' => 'Текст должен быть не длиннее 5000 символов.',
        'photo.*' => 'Загрузите изображение JPEG, PNG или WebP размером до 2 МБ.',
    ];

    protected $fillable = [
        'country_id',
        'year',
        'text',
        'photo_path',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::creating(function (HistoricalFact $fact) {
            abort_unless(auth()->check(), 403);

            $fact->user_id = auth()->id();
        });

        static::created(function (HistoricalFact $fact) {
            Activity::create([
                'user_id' => $fact->user_id,
                'action' => 'fact_added',
                'country_id' => $fact->country_id,
                'fact_id' => $fact->id,
            ]);
        });

        static::updating(function (HistoricalFact $fact) {
            Gate::authorize('manage-fact', $fact);

            abort_if($fact->isDirty('user_id'), 403);
            abort_if($fact->isDirty('country_id'), 403);
        });

        static::deleting(function (HistoricalFact $fact) {
            Gate::authorize('manage-fact', $fact);
        });
    }
}
