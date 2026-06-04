<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CharacterDetailsResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'disney_id' => $this->disney_id,
            'name' => $this->name,
            'image_url' => $this->image_url,
            'films' => $this->films,
            'tv_shows' => $this->tv_shows,
            'video_games' => $this->video_games,
            'allies' => $this->allies,
            'enemies' => $this->enemies,
        ];
    }
}
