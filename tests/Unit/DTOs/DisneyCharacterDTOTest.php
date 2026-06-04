<?php

namespace Tests\Unit\DTOs;

use App\DTOs\DisneyCharacterDTO;
use PHPUnit\Framework\TestCase;

final class DisneyCharacterDTOTest extends TestCase
{
    public function test_dto_creation(): void
    {
        $dto = new DisneyCharacterDTO(
            disneyId: 112,
            name: 'Achilles',
            imageUrl: 'https://example.com/image.png',
            films: ['Hercules'],
            shortFilms: [],
            tvShows: [],
            videoGames: [],
            parkAttractions: [],
            allies: [],
            enemies: [],
        );

        $this->assertSame(112, $dto->disneyId);
        $this->assertSame('Achilles', $dto->name);
        $this->assertSame(
            'https://example.com/image.png',
            $dto->imageUrl
        );
    }
}
