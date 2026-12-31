<?php

namespace App\DTOs;

class ClientSearchResultDTO
{
    public function __construct(
        public int $clientId,
        public string $clientName,
        public int $bucketId,
        public string $bucketName,
        public string $folder,
        public string $color,

    ) {}

    public function toArray(): array
    {
        return [
            'client_id'   => $this->clientId,
            'client_name' => $this->clientName,
            'bucket_id'   => $this->bucketId,
            'bucket_name' => $this->bucketName,
            'folder' => $this->folder,
            'color' => $this->color,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            clientId: $data['client_id'],
            clientName: $data['client_name'],
            bucketId: $data['bucket_id'],
            bucketName: $data['bucket_name'],
            folder: $data['folder'],
            color: $data['color'],
        );
    }

    public function isSame(self $other): bool
    {
        return $this->clientId === $other->clientId
            && $this->bucketId === $other->bucketId;
    }
}