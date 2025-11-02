<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Permissions') }}
            </h2>
            @can('create permissions')
                <a href="{{ route('permissions.create') }}"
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
                        <th class="px-4 py-2 text-left">Name</th>
                        <th class="px-4 py-2 text-left" width="120">Created</th>
                        <th class="px-4 py-2 text-center" width="200">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($permissions->isNotEmpty())
                        @foreach($permissions as $permission)
                            <tr>
                                <td class="px-4 py-2 text-left">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 text-left"> {{$permission->name}} </td>
                                <td class="px-4 py-2 text-left">
                                    {{ \Carbon\Carbon::parse($permission->created_at)->format('d M, Y')}}
                                </td>
                                <td class="px-4 py-2 text-center">
                                    @can('delete permissions')
                                        <a href="{{ route('permissions.edit', $permission->id) }}"
                                            class="bg-slate-700 text-sm rounded-md text-white px-5 py-2">Edit</a>
                                    @endcan
                                    @can('delete permissions')
                                        <a href="javascript:void(0);" onClick="deletePermission({{$permission->id}})"
                                            class="bg-red-700 text-sm rounded-md text-white px-5 py-2">Delete</a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            <div class="my-3">
                {{ $permissions->links() }}
            </div>
        </div>
    </div>
    <x-slot name="script">
        <script type="text/javascript">
            function deletePermission(id) {
                if (confirm("Are you sure you want to delete this permission?")) {
                    $.ajax({
                        url: '{{ url("permissions") }}/' + id,
                        type: 'delete',
                        data: { id: id },
                        dataType: 'JSON',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            window.location.href = '{{ route("permissions.index") }}';
                        }
                    });
                }
            }
        </script>
    </x-slot>
</x-app-layout>