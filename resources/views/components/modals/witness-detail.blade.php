@props(['witness'])

<div x-cloak
     x-show="witnessModal"
     x-transition.opacity.duration.200ms
     x-trap.inert.noscroll="witnessModal"
     @keydown.esc.window="witnessModal = false"
     @click.self="witnessModal = false"
     class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
     role="dialog"
     aria-modal="true"
     aria-labelledby="witnessModalTitle">

    <div class="relative max-h-full w-full max-w-2xl overflow-hidden rounded-lg bg-white shadow-xl">
        <!-- Modal Header -->
        <div class="flex items-center justify-between border-b border-gray-200 p-6">
            <h3 id="witnessModalTitle"
                class="text-lg font-semibold text-gray-900">
                Witness Details
            </h3>
            <button @click="witnessModal = false"
                    type="button"
                    class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <span class="sr-only">Close</span>
                <svg class="h-6 w-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="max-h-96 overflow-y-auto p-6">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <!-- Profile Image -->
                <div class="flex justify-center md:col-span-1">
                    <div
                         class="flex h-32 w-32 items-center justify-center overflow-hidden rounded-full border-4 border-gray-200">
                        <template x-if="selectedWitness?.image?.file">
                            <img :src="selectedWitness.image.file"
                                 :alt="selectedWitness.fname + ' ' + selectedWitness.lname"
                                 class="h-full w-full object-cover">
                        </template>
                        <template x-if="!selectedWitness?.image?.file">
                            <div
                                 class="flex h-full w-full items-center justify-center bg-gray-100 text-2xl font-bold text-gray-400">
                                <span
                                      x-text="selectedWitness?.fname?.charAt(0) + (selectedWitness?.lname?.charAt(0) || '')"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Personal Information -->
                <div class="md:col-span-2">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">First Name</label>
                            <p class="mt-1 text-sm text-gray-900"
                               x-text="selectedWitness?.fname || 'N/A'"></p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Last Name</label>
                            <p class="mt-1 text-sm text-gray-900"
                               x-text="selectedWitness?.lname || 'N/A'"></p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <p class="mt-1 text-sm text-gray-900"
                               x-text="selectedWitness?.email || 'N/A'"></p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Phone</label>
                            <p class="mt-1 text-sm text-gray-900"
                               x-text="selectedWitness?.phone || 'N/A'"></p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Gender</label>
                            <p class="mt-1 text-sm text-gray-900"
                               x-text="selectedWitness?.gender || 'N/A'"></p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">State</label>
                            <p class="mt-1 text-sm text-gray-900"
                               x-text="selectedWitness?.state || 'N/A'"></p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Nationality</label>
                            <p class="mt-1 text-sm text-gray-900"
                               x-text="selectedWitness?.nationality || 'N/A'"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="border-t border-gray-200 bg-gray-50 px-6 py-3">
            <div class="flex justify-end">
                <button @click="witnessModal = false"
                        type="button"
                        class="rounded-md bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm ring-1 ring-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
