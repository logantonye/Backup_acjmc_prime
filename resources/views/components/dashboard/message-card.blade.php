@if (auth()->user()->can('message'))
    <div class="mt-6 h-max bg-white shadow">
        <div class="flex items-center justify-between border-b-2 border-gray-300 p-4">
            <h3 class="text-xl font-semibold">View Messages</h3>
            <a class="flex items-center gap-2 rounded-full bg-blue-950 px-4 py-2 text-white"
               wire:navigate
               href="{{ route('messages') }}"><svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-6">
                    <path fill-rule="evenodd"
                          d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z"
                          clip-rule="evenodd"></path>
                </svg>Messages
            </a>
        </div>
        <div class="p-4">
            <p class="text-gray-400">You have new messages related to your role. Click the button above
                to view them. Stay updated with important legal notifications, case updates, and official communications
                from other government bodies or legal entities.</p>
        </div>
    </div>
@endif
