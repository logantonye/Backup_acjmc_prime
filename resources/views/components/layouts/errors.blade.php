<div x-data="{
    show: true,
    init() {
        if (this.show && {{ $errors->any() ? 'true' : 'false' }}) {
            setTimeout(() => {
                this.show = false;
            }, 7000);
        }
    }
}" x-show="show" x-transition>
    @if ($errors->any())
    <div class="mb-4 rounded-md bg-red-100 p-4 text-red-800 text-sm">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
</div>