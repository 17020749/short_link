<x-app-layout>
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-4">Tạo mới URL rút gọn</h1>

    @if(session('success'))
        <div class="bg-green-100 p-3 mb-4">{{ session('success') }}</div>
    @endif

    <form action="{{ route('shorturl.store') }}" method="POST" class="mb-6">
        @csrf
        <div class="mb-2">
            <label class="block">URL gốc</label>
            <input type="text" name="original_url" value="{{ old('original_url') }}" class="w-full p-2 border rounded" placeholder="https://example.com/..." required>
            @error('original_url') <div class="text-red-600">{{ $message }}</div> @enderror
        </div>

        <div class="mb-2">
            <label class="block">Tiêu đề (tùy chọn)</label>
            <input type="text" name="title" value="{{ old('title') }}" class="w-full p-2 border rounded">
        </div>

        <div class="mb-2">
            <label class="block">Hết hạn (tùy chọn)</label>
            <input type="datetime-local" name="expires_at" class="w-full p-2 border rounded">
        </div>

        <button class="px-4 py-2 bg-blue-600 text-white rounded">Tạo</button>
        <a href="{{ route('shorturl.list') }}" class="ml-2 px-4 py-2 bg-gray-500 text-white rounded">Quay lại</a>
    </form>
</div>
</x-app-layout>

