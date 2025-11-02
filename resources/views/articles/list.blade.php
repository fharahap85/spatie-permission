<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Articles') }}
            </h2>
            @can('create articles')
                <a href="{{ route('articles.create') }}"
                    class="bg-slate-700 text-sm rounded-md text-white px-5 py-2">Create</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-message></x-message>
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr class="border-b">
                        <th class="px-4 py-2 text-left" width="60">#</th>
                        <th class="px-4 py-2 text-left">Title</th>
                        <th class="px-4 py-2 text-left">Content</th>
                        <th class="px-4 py-2 text-left">Author</th>
                        <th class="px-4 py-2 text-left" width="120">Created</th>
                        <th class="px-4 py-2 text-center" width="200">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($articles->isNotEmpty())
                        @foreach($articles as $article)
                            <tr>
                                <td class="px-4 py-2 text-left">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 text-left"> {{$article->title}} </td>
                                <td class="px-4 py-2 text-left"> {{$article->text}} </td>
                                <td class="px-4 py-2 text-left"> {{$article->author}} </td>
                                <td class="px-4 py-2 text-left">
                                    {{ \Carbon\Carbon::parse($article->created_at)->format('d M, Y')}}
                                </td>
                                <td class="px-4 py-2 text-center">
                                    @can('edit articles')

                                        <a href="{{ route('articles.edit', $article->id) }}"
                                            class="bg-slate-700 text-sm rounded-md text-white px-5 py-2">Edit</a>
                                    @endcan
                                    @can('delete articles')
                                        <a href="javascript:void(0);" onClick="deleteArticle({{$article->id}})"
                                            class="bg-red-700 text-sm rounded-md text-white px-5 py-2">Delete</a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            <div class="my-3">
                {{ $articles->links() }}
            </div>
        </div>
    </div>
    <x-slot name="script">
        <script type="text/javascript">
            function deleteArticle(id) {
                if (confirm("Are you sure you want to delete this article?")) {
                    $.ajax({
                        url: '{{ url("articles") }}/' + id,
                        type: 'delete',
                        data: { id: id },
                        dataType: 'JSON',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            window.location.href = '{{ route("articles.index") }}';
                        }
                    });
                }
            }
        </script>
    </x-slot>
</x-app-layout>