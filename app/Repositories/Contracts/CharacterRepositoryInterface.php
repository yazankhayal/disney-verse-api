<?php

namespace App\Repositories\Contracts;

use App\DTOs\DisneyCharacterDTO;
use App\Models\Character;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CharacterRepositoryInterface
{
    public function upsert(DisneyCharacterDTO $dto): void;

    public function paginate(
        int $perPage,
        ?string $search
    ): LengthAwarePaginator;

    public function details(
        int $id,
    );
}
