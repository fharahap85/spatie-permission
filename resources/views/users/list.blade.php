<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Users') }}
            </h2>
            @can('create users')
                <a href="{{ route('users.create') }}"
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
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-left">Roles</th>
                        <th class="px-4 py-2 text-left" width="120">Created</th>
                        <th class="px-4 py-2 text-center" width="200">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($users->isNotEmpty())
                        @foreach($users as $user)
                            <tr>
                                <td class="px-4 py-2 text-left">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 text-left"> {{$user->name}} </td>
                                <td class="px-4 py-2 text-left"> {{$user->email}} </td>
                                <td class="px-4 py-2 text-left"> {{$user->roles->pluck('name')->implode(', ')}} </td>
                                <td class="px-4 py-2 text-left">
                                    {{ \Carbon\Carbon::parse($user->created_at)->format('d M, Y')}}
                                </td>
                                <td class="px-4 py-2 text-center">
                                    @can('edit users')
                                        <a href="{{ route('users.edit', $user->id) }}"
                                            class="bg-slate-700 text-sm rounded-md text-white px-5 py-2">Edit</a>
                                    @endcan
                                    @can('delet users')
                                        <a href="javascript:void(0);" onClick="deleteUser({{$user->id}})"
                                            class="bg-red-700 text-sm rounded-md text-white px-5 py-2">Delete</a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            <div class="my-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
    <x-slot name="script">
        <script type="text/javascript">
            function deleteUser(id) {
                if (confirm("Are you sure you want to delete this permission?")) {
                    $.ajax({
                        url: '{{ url("users") }}/' + id,
                        type: 'delete',
                        data: { id: id },
                        dataType: 'JSON',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            window.location.href = '{{ route("users.index") }}';
                        }
                    });
                }
            }
        </script>
    </x-slot>
</x-app-layout>