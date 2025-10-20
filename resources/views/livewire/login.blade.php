<div>
    <div class="flex items-center justify-center md:pb-20 md:pt-44">
        <div class="relative w-full max-w-md">
            <div class="absolute -left-4 -top-4 z-0 hidden h-10 w-10 bg-blue-950 md:block"></div>
            <div class="absolute -right-4 -top-4 z-0 hidden h-10 w-10 bg-blue-950 md:block"></div>
            <div class="absolute -bottom-4 -right-4 z-0 hidden h-10 w-10 bg-blue-950 md:block"></div>
            <div class="absolute -bottom-4 -left-4 z-0 hidden h-10 w-10 bg-blue-950 md:block"></div>
            <form wire:submit.prevent='login'
                  class="z-4 relative flex w-full flex-col gap-4 bg-white p-4 pt-20 md:gap-6 md:p-10">
                <x-layouts.errors />
                <p class="rounded bg-blue-50 p-4 text-sm font-medium text-blue-900"><svg
                         xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         aria-hidden="true"
                         data-slot="icon"
                         class="inline h-4">
                        <path fill-rule="evenodd"
                              d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003ZM12 8.25a.75.75 0 0 1 .75.75v3.75a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Zm0 8.25a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z"
                              clip-rule="evenodd"></path>
                    </svg> This page is only for official members of staff</p><img
                     src="{{ asset('assets/logo-12b37dc5.png') }}"
                     class="mx-auto h-32 w-32 rounded-full bg-blue-50 p-4"
                     alt="Logo">
                <input wire:model='email'
                       required=""
                       placeholder="Email"
                       type="text"
                       value="">
                <input wire:model='password'
                       required=""
                       placeholder="Password"
                       type="password"
                       value="">
                {{-- <div class="w-full">
                    <div>
                        <div style="width: 304px; height: 78px;">
                            <div><iframe title="reCAPTCHA" width="304" height="78" role="presentation"
                                    name="a-6hhv6cpi9z7h" frameborder="0" scrolling="no"
                                    sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-top-navigation allow-modals allow-popups-to-escape-sandbox allow-storage-access-by-user-activation"
                                    src="https://www.google.com/recaptcha/api2/anchor?ar=1&amp;k=6LdGCGMqAAAAAGjmbdSvnppd81SOf3Pd2wK_A25F&amp;co=aHR0cHM6Ly9yaXZlcnNzdGF0ZWFjam1jLm9yZzo0NDM.&amp;hl=en&amp;type=image&amp;v=2sJvksnKlEApLvJt2btz_q7n&amp;theme=light&amp;size=normal&amp;badge=bottomright&amp;anchor-ms=20000&amp;execute-ms=15000&amp;cb=v2ndxjy9dp36"></iframe>
                            </div><textarea id="g-recaptcha-response-1" name="g-recaptcha-response"
                                class="g-recaptcha-response"
                                style="width: 250px; height: 40px; border: 1px solid rgb(193, 193, 193); margin: 10px 25px; padding: 0px; resize: none; display: none;"></textarea>
                        </div><iframe style="display: none;"></iframe>
                    </div>
                </div> --}}
                <button wire:loading.attr='disabled'
                        class="btn2 md:w-full">
                    <span wire:loading.remove>Sign in</span>
                    <span wire:loading>Processing...</span>
                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         aria-hidden="true"
                         data-slot="icon"
                         class="absolute right-4 top-5 h-6">
                        <path fill-rule="evenodd"
                              d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                              clip-rule="evenodd"></path>
                    </svg></button>
            </form>
        </div>
    </div>
</div>
