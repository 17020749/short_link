<x-app-layout>
<div class="container mx-auto py-8">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Danh sách URL đã rút gọn</h1>
        <a href="{{ route('shorturl.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Tạo mới</a>
    </div>

    <table class="w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-3 py-2 text-left">Short URL</th>
                <th class="px-3 py-2 text-left">Original URL</th>
                <th class="px-3 py-2 text-center">Clicks</th>
                <th class="px-3 py-2 text-center">Ngày tạo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recent as $item)
                <tr class="border-b">
                    <td class="px-3 py-2">
                        <a href="{{ url('/u/'.$item->code) }}" class="text-blue-600">{{ url('/u/'.$item->code) }}</a>
                    </td>
                    <td class="px-3 py-2">
                        <a href="{{ $item->original_url }}" target="_blank" class="truncate block w-80">{{ $item->original_url }}</a>
                    </td>
                    <td class="px-3 py-2 text-center">{{ $item->clicks }}</td>
                    <td class="px-3 py-2 text-center">{{ $item->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-3 py-2 text-center">Chưa có link nào.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $recent->links() }}
    </div>
</div>
</x-app-layout>


