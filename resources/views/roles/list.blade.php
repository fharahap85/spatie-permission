<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Roles') }}
            </h2>
            @can('create roles')
                <a href="{{ route('roles.create') }}"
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
                        <th class="px-4 py-2 text-left">Permissions</th>
                        <th class="px-4 py-2 text-left" width="120">Created</th>
                        <th class="px-4 py-2 text-center" width="200">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($roles->isNotEmpty())
                        @foreach($roles as $role)
                            <tr>
                                <td class="px-4 py-2 text-left">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 text-left"> {{$role->name}} </td>
                                <td>{{$role->permissions->pluck('name')->implode(', ')}} </td>
                                <td class="px-4 py-2 text-left">
                                    {{ \Carbon\Carbon::parse($role->created_at)->format('d M, Y')}}
                                </td>
                                <td class="px-4 py-2 text-center">
                                    @can('edit roles')
                                        <a href="{{ route('roles.edit', $role->id) }}"
                                            class="bg-slate-700 text-sm rounded-md text-white px-5 py-2">Edit</a>
                                    @endcan
                                    @can('delete roles')
                                        <a href="javascript:void(0);" onClick="deleteRole({{$role->id}})"
                                            class="bg-red-700 text-sm rounded-md text-white px-5 py-2">Delete</a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            <div class="my-3">
                {{ $roles->links() }}
            </div>
        </div>
    </div>
    <x-slot name="script">
        <script type="text/javascript">
            function deleteRole(id) {
                if (confirm("Are you sure you want to delete this permission?")) {
                    $.ajax({
                        url: '{{ url("roles") }}/' + id,
                        type: 'delete',
                        data: { id: id },
                        dataType: 'JSON',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            window.location.href = '{{ route("roles.index") }}';
                        }
                    });
                }
            }
        </script>
    </x-slot>
</x-app-layout>