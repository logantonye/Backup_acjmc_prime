<div>
    <div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white shadow col-span-1 h-max">
                <div class="border-b-2 p-4">
                    <h3>My Info</h3>
                </div>
                <div class="p-4 flex flex-col">
                    <div
                        class="h-32 w-32 mx-auto rounded-full bg-blue-950 text-white flex justify-center items-center mb-10">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            aria-hidden="true" data-slot="icon" class="h-24">
                            <path fill-rule="evenodd"
                                d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="grid grid-cols-2 gap-4"><input type="text" placeholder="First Name" readonly=""
                            value="{{ auth()->user()->fname }}"><input type="text" placeholder="Last Name" readonly=""
                            value="{{ auth()->user()->lname }}"><input type="text" placeholder="Email" readonly=""
                            value="{{ auth()->user()->email }}"><input type="text" placeholder="Phone" readonly=""
                            value="{{ auth()->user()->phone }}">
                        {{-- <button
                            class="bg-blue-950 text-white font-semibold text-lg py-2 w-full col-span-2 md:col-span-1">Save</button>
                        --}}
                    </div>
                </div>
            </div>
            <div class="bg-white shadow flex flex-col h-max sticky top-28">
                <div class="border-b-2 p-4">
                    <h3>Official Info</h3>
                </div>
                <div class="h-full flex flex-col gap-6 p-4">
                    <div class="flex flex-col gap-2"><label for="inumber">ID Number</label><input type="text"
                            placeholder="ID Number" readonly="" class="border-2"
                            value="{{ auth()->user()->id_number }}"></div>
                    <div class="flex flex-col gap-2"><label for="role">Role</label><input type="text" placeholder="Role"
                            readonly="" class="border-2" value="{{ auth()->user()->role }}"></div>
                    <div class="flex flex-col gap-2"><label for="role">Location</label><input type="text"
                            placeholder="Office Location" readonly="" class="border-2"
                            value="{{ auth()->user()->location }}"></div>
                </div>
            </div>
        </div>
    </div>
</div>