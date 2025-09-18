<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreShortUrlRequest;
use App\Services\ShortUrlService;
use App\Repositories\ShortUrlRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ShortUrlController extends Controller
{
    protected $service;
    protected $repo;

    public function __construct(ShortUrlService $service, ShortUrlRepositoryInterface $repo)
    {
        $this->service = $service;
        $this->repo = $repo;
    }

    public function list(): View
    {
        $recent = \App\Models\ShortUrl::latest()->paginate(15);
        return view('shorturl.list', compact('recent'));
    }

    public function create()
    {
        return view('shorturl.create');
    }
    public function store(StoreShortUrlRequest $request)
    {
        $short = $this->service->createShortUrl(
            $request->input('original_url'),
            $request->input('title'),
            $request->input('expires_at') ? \Carbon\Carbon::parse($request->input('expires_at')) : null
        );

        return redirect()->route('shorturl.show', ['code' => $short->code])
            ->with('success', 'Short URL created.');
    }

    public function show($code)
    {
        $short = $this->repo->findByCode($code);
        if (!$short) {
            abort(404);
        }
        return view('shorturl.show', compact('short'));
    }

    // redirect route
    public function redirect($code)
    {
        $original = $this->service->resolve($code);
        if (!$original) {
            return abort(404);
        }
        return redirect()->away($original);
    }
}
