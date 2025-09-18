<?php

namespace App\Repositories;

use App\Models\ShortUrl;

interface ShortUrlRepositoryInterface
{
    public function create(array $data): ShortUrl;
    public function findByCode(string $code): ?ShortUrl;
    public function incrementClicks(ShortUrl $shortUrl): void;
    public function findById(int $id): ?ShortUrl;
}
