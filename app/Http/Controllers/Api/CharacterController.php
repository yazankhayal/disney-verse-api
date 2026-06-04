<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CharacterIndexRequest;
use App\Http\Resources\CharacterDetailsResource;
use App\Http\Resources\CharacterResource;
use App\Repositories\Contracts\CharacterRepositoryInterface;

class CharacterController extends Controller
{
    public function __construct(
        private readonly CharacterRepositoryInterface $repository
    ) {}

    public function index(
        CharacterIndexRequest $request
    ) {
        $characters = $this->repository->paginate(
            perPage: (int) $request->input(
                'per_page',
                20
            ),
            search: $request->input('search')
        );

        return CharacterResource::collection(
            $characters
        );
    }

    public function details(
        int $id
    ) {
        $character = $this->repository->details($id);

        return new CharacterDetailsResource($character);
    }
}
