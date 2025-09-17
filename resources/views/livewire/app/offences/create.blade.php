<div class="flex w-full flex-col space-y-2">
    <div class="grid grid-cols-2 gap-3">
        <x-input placeholder="Name of Offence"
                 wire:model='name' />
        <x-input wire:model='section'
                 placeholder="Section e.g: 361 CC" />
    </div>
    <x-button wire:click='submit'
              primary
              spinner
              full
              label="create" />
</div>
