@if (Session::has('success'))
    <div class="bg-green-500 p-4 rounded-lg text-white mb-4">
        {{ Session::get('success') }}
    </div>
@endif
@if (Session::has('error'))
    <div class="bg-red-500 p-4 rounded-lg text-white mb-4">
        {{ Session::get('error') }}
    </div>
@endif