<?php

namespace App\Repositories\Eloquent;

use App\Models\ShortUrl;
use App\Repositories\ShortUrlRepositoryInterface;

class ShortUrlRepository implements ShortUrlRepositoryInterface
{
    protected $model;

    public function __construct(ShortUrl $model)
    {
        $this->model = $model;
    }

    public function create(array $data): ShortUrl
    {
        return $this->model->create($data);
    }

    public function findByCode(string $code): ?ShortUrl
    {
        return $this->model->where('code', $code)->first();
    }

    public function incrementClicks(ShortUrl $shortUrl): void
    {
        // Atomic increment
        $shortUrl->increment('clicks');
    }

    public function findById(int $id): ?ShortUrl
    {
        return $this->model->find($id);
    }
}
