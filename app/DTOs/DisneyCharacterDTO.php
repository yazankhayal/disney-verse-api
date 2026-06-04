<?php

namespace App\DTOs;

readonly class DisneyCharacterDTO
{
    public function __construct(
        public int $disneyId,
        public string $name,
        public ?string $imageUrl,
        public array $films,
        public array $shortFilms,
        public array $tvShows,
        public array $videoGames,
        public array $parkAttractions,
        public array $allies,
        public array $enemies,
    ) {}

    public static function fromApi(array $data): self
    {
        return new self(
            disneyId: $data['_id'],
            name: $data['name'],
            imageUrl: $data['imageUrl'] ?? null,
            films: $data['films'] ?? [],
            shortFilms: $data['shortFilms'] ?? [],
            tvShows: $data['tvShows'] ?? [],
            videoGames: $data['videoGames'] ?? [],
            parkAttractions: $data['parkAttractions'] ?? [],
            allies: $data['allies'] ?? [],
            enemies: $data['enemies'] ?? [],
        );
    }
}
