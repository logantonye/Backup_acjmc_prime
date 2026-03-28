<div x-data="{
    modalIsOpen: false,
    complaint: null,
    setComplaint(value) {
        this.complaint = value;
    },
    getComplaint() {
        return this.complaint;
    }
}">
    <div x-on:transfer_initiated.window="modalIsOpen = true, setComplaint($event.detail.id)"
         x-on:complaint_transferred.window="modalIsOpen = false"
         x-cloak
         x-show="modalIsOpen"
         x-transition.opacity.duration.200ms
         x-trap.inert.noscroll="modalIsOpen"
         x-on:keydown.esc.window="modalIsOpen = false"
         x-on:click.self="modalIsOpen = false"
         class="z-5 fixed inset-0 flex items-end justify-center bg-black/20 p-4 pb-8 backdrop-blur-md sm:items-center lg:p-8"
         role="dialog"
         aria-modal="true"
         aria-labelledby="defaultModalTitle">
        <!-- Modal Dialog -->
        <x-card class="min-w-sm sm:min-w-lg">
            <x-slot name="title"
<<<<<<< HEAD
                    class="font-bold!">
=======
                    class="!font-bold">
>>>>>>> main
                <h3>Transfer Complaint</h3>
            </x-slot>
            <x-select wire:model='recipient'
                      label="Select the division to assign the case to"
                      placeholder="Select Division"
                      :options="$this->users"
                      option-label="name"
                      option-value="id" />
            <x-slot name="footer"
                    class="flex items-center justify-between">
                <x-button x-on:click="modalIsOpen = false"
                          label="Cancel"
                          flat />

<<<<<<< HEAD
                <x-button x-on:click="$wireui.confirmDialog({
                            title: 'Are you sure?',
                            description: 'This will transfer the complaint to the selected division. This action cannot be undone.',
                            accept: {
                                label: 'Yes, Transfer',
                                execute: () => $wire.call('transfer', getComplaint())
                            },
                        })"
=======
                <x-button x-on:confirm="{
                            title: 'Are you sure?',
                            description: 'This will transfer the complaint to the selected division. This action cannot be undone.',
                            icon: 'question',
                            accept: {
                                label: 'Yes, Transfer',
                                execute: () => $wire.transfer(getComplaint())
                            },
                            reject: {
                                label: 'Cancel'
                            }
                        }"
>>>>>>> main
                          label="Transfer"
                          primary
                          spinner />
            </x-slot>
        </x-card>
    </div>
</div>
