<div x-data="{ isOpen: false, openedWithKeyboard: false }" class="relative"
    x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false">
    <button x-on:click="isOpen = ! isOpen" class="flex gap-2 md:pr-4 items-center cursor-pointer" type="button"
        aria-haspopup="menu" aria-expanded="false">
        <x-icon name="ellipsis-vertical" />
    </button>
    <!-- Dropdown Menu -->
    <div x-cloak x-show="isOpen || openedWithKeyboard" x-transition x-trap="openedWithKeyboard"
        x-on:click.outside="isOpen = false, openedWithKeyboard = false" x-on:keydown.down.prevent="$focus.wrap().next()"
        x-on:keydown.up.prevent="$focus.wrap().previous()"
        class="absolute z-50 top-0 right-2 flex w-max sm:min-w-52 flex-col overflow-hidden rounded-lg border border-slate-300 bg-white py-1.5 dark:border-slate-700 dark:bg-slate-800"
        role="menu">
        {{ $slot }}
    </div>
</div>