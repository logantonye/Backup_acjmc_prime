<div x-data="{ isOpen: false, openedWithKeyboard: false }"
     class="relative"
     x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false">
    <button x-on:click="isOpen = ! isOpen"
            class="flex cursor-pointer items-center gap-2 md:pr-4"
            type="button"
            aria-haspopup="menu"
            aria-expanded="false">
        <x-icon name="ellipsis-vertical" />
    </button>
    <!-- Dropdown Menu -->
    <div x-cloak
         x-show="isOpen || openedWithKeyboard"
         x-transition
         x-trap="openedWithKeyboard"
         x-on:click.outside="isOpen = false, openedWithKeyboard = false"
         x-on:keydown.down.prevent="$focus.wrap().next()"
         x-on:keydown.up.prevent="$focus.wrap().previous()"
         class="z-50 absolute right-0 mt-2 flex w-max flex-col overflow-hidden rounded-lg border border-slate-300 bg-white py-1.5 shadow-lg sm:min-w-52 dark:border-slate-700 dark:bg-slate-800"
         role="menu">
        {{ $slot }}
    </div>
</div>
