<x-app-layout>
    <div class="container mx-auto py-8">
        <h1 class="text-2xl font-bold">Short URL</h1>

        <div class="mt-4">
            <p>Mã: <strong>{{ $short->code }}</strong></p>
            <p>Short link: <a href="{{ url('/r/'.$short->code) }}">{{ url('/r/'.$short->code) }}</a></p>
            <p>Original: <a href="{{ $short->original_url }}" target="_blank">{{ $short->original_url }}</a></p>
            <p>Clicks: {{ $short->clicks }}</p>
            <p>Created: {{ $short->created_at->toDateTimeString() }}</p>
            @if($short->expires_at)
                <p>Expires: {{ $short->expires_at->toDateTimeString() }}</p>
            @endif
        </div>

        <a href="{{ route('shorturl.list') }}" class="inline-block mt-4">Quay lại</a>
    </div>
</x-app-layout>
