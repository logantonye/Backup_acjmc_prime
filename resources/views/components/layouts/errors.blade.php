<div x-transition>
    @if ($errors->any())
    <div class="mb-4 rounded-md bg-red-100 p-4 text-red-800 text-sm transition mx-3">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
</div>
