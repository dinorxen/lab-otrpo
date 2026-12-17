<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HistoricalFactResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isFriend = $request->user()
            ->friends()
            ->where('users.id', $this->user_id)
            ->exists();

        return [
            'id' => $this->id,
            'country_id' => $this->country_id,
            'user_id' => $this->user_id,
            'year' => $this->year,
            'text' => $this->text,
            'photo_path' => $this->photo_path,
            'is_friend' => $isFriend,
            'country' => $this->whenLoaded('country'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}