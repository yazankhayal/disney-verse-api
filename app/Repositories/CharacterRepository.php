<?php

namespace App\Repositories;

use App\DTOs\DisneyCharacterDTO;
use App\Models\Character;
use App\Repositories\Contracts\CharacterRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CharacterRepository implements CharacterRepositoryInterface
{
    public function upsert(
        DisneyCharacterDTO $dto
    ): void {
        Character::updateOrCreate(
            [
                'disney_id' => $dto->disneyId
            ],
            [
                'name' => $dto->name,
                'image_url' => $dto->imageUrl,
                'films' => $dto->films,
                'short_films' => $dto->shortFilms,
                'tv_shows' => $dto->tvShows,
                'video_games' => $dto->videoGames,
                'park_attractions' => $dto->parkAttractions,
                'allies' => $dto->allies,
                'enemies' => $dto->enemies,
            ]
        );
    }

    public function paginate(
        int $perPage,
        ?string $search
    ): LengthAwarePaginator {
        return Character::query()
            ->when(
                $search,
                fn ($query) => $query->where(
                    'name',
                    'like',
                    "%{$search}%"
                )
            )
            ->paginate($perPage);
    }

    public function details(
        int $id,
    ) {
        return Character::find($id);
    }
}
