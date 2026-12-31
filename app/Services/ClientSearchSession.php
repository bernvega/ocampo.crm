<?php

namespace App\Services;

use App\DTOs\ClientSearchResultDTO;
use Illuminate\Support\Collection;

class ClientSearchSession
{
    private string $sessionKey = 'accounts.searchs';

    /**
     * @return Collection<ClientSearchResultDTO>
     */

    public function all(): Collection
    {
        return collect(session($this->sessionKey, []))
            ->map(fn($item) => ClientSearchResultDTO::fromArray($item));
    }

    public function add(ClientSearchResultDTO $dto): void
    {
        $results = $this->all();
        $exists = $results->contains(
            fn(ClientSearchResultDTO $item) => $item->isSame($dto)
        );

        //dd($exists,$dto, $results);

        if (!$exists) {
            $results->push($dto);
            $this->store($results);
        }
    }

    public function remove(int $clientId, int $bucketId): void
    {
        $filtered = $this->all()->reject(function (ClientSearchResultDTO $item) use ($clientId, $bucketId) {
            return $item->clientId === $clientId
                && $item->bucketId === $bucketId;
        });

        $this->store($filtered);
    }

    public function clear(): void
    {
        session()->forget($this->sessionKey);
    }

    public function count(): int
    {
        return $this->all()->count();
    }

    private function store(Collection $collection): void
    {
        session([
            $this->sessionKey => $collection
                ->map(fn(ClientSearchResultDTO $dto) => $dto->toArray())
                ->values()
                ->all()
        ]);
    }
}