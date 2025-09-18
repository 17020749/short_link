<?php

namespace App\Services;

use App\Repositories\ShortUrlRepositoryInterface;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ShortUrlService
{
    protected $repo;
    protected $codeLength = 6;

    public function __construct(ShortUrlRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function generateUniqueCode(): string
    {
        do {
            $code = $this->randomCode($this->codeLength);
        } while ($this->repo->findByCode($code) !== null);

        return $code;
    }

    protected function randomCode($length)
    {
        // a URL-safe short code
        return substr(str_replace(['/', '+', '='], '', base64_encode(random_bytes(6))), 0, $length);
    }

    public function createShortUrl(string $originalUrl, ?string $title = null, ?Carbon $expiresAt = null)
    {
        $code = $this->generateUniqueCode();

        $data = [
            'code' => $code,
            'original_url' => $originalUrl,
            'title' => $title,
            'expires_at' => $expiresAt,
        ];

        return $this->repo->create($data);
    }

    public function resolve(string $code)
    {
        $short = $this->repo->findByCode($code);
        if (!$short) {
            return null;
        }
        if ($short->expires_at && $short->expires_at->isPast()) {
            return null;
        }
        $this->repo->incrementClicks($short);
        return $short->original_url;
    }
}
