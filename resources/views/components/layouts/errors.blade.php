<div x-data="{
    show: false,
    initialize(){
        this.show = true;
        setTimeout(() => {
            this.show = false;
        }, 7000);
    }
}" x-cloak x-show="show" x-transition>
    @if ($errors->any())
    <div class="mb-4 rounded-md bg-red-100 p-4 text-red-800 text-sm" x-init="initialize()">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
</div>