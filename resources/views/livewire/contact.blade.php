<div>
    <div class="flex items-center justify-center md:pb-20 md:pt-44">
        <div class="relative w-full max-w-md">
            <form wire:submit.prevent='submit'
                  class="z-4 relative flex w-full flex-col gap-6 bg-white p-4 pt-20 md:p-10 md:pt-10">
                <h2 class="relative col-span-2 mb-4">Contact Us<div
                         class="absolute -bottom-2 left-0 h-1 w-40 bg-blue-950">
                    </div>
                    <x-layouts.errors />
                </h2>
                <input placeholder="Full Name"
                       type="text"
                       wire:model='name'
                       name="fullName"
                       required=""
                       value="">
                <div class="flex flex-col gap-4 md:flex-row"><input placeholder="Email"
                           type="email"
                           wire:model="email"
                           required=""
                           value=""><input placeholder="Phone"
                           type="text"
                           wire:model="phone"
                           value=""></div>
                <textarea placeholder="Write message..."
                          wire:model="message"
                          required=""></textarea>
                <div class="w-full">
                    {{-- <div>
                        <div style="width: 304px; height: 78px;">
                            <div><iframe title="reCAPTCHA"
                                        width="304"
                                        height="78"
                                        role="presentation"
                                        name="a-ll4n20wq2his"
                                        frameborder="0"
                                        scrolling="no"
                                        sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-top-navigation allow-modals allow-popups-to-escape-sandbox allow-storage-access-by-user-activation"
                                        src="https://www.google.com/recaptcha/api2/anchor?ar=1&amp;k=6LdGCGMqAAAAAGjmbdSvnppd81SOf3Pd2wK_A25F&amp;co=aHR0cHM6Ly9yaXZlcnNzdGF0ZWFjam1jLm9yZzo0NDM.&amp;hl=en&amp;type=image&amp;v=2sJvksnKlEApLvJt2btz_q7n&amp;theme=light&amp;size=normal&amp;badge=bottomright&amp;anchor-ms=20000&amp;execute-ms=15000&amp;cb=6g98inic49o8"></iframe>
                            </div>
                            <textarea id="g-recaptcha-response-2"
                                      name="g-recaptcha-response"
                                      class="g-recaptcha-response"
                                      style="width: 250px; height: 40px; border: 1px solid rgb(193, 193, 193); margin: 10px 25px; padding: 0px; resize: none; display: none;"></textarea>
                        </div><iframe style="display: none;"></iframe>
                    </div> --}}
                </div>
                <button wire:loading.class='animate-pulse'
                        wire:target='submit'
                        type="submit"
                        class="btn2 md:w-full">
                    <span wire:loading.remove
                          wire:target='submit'>Submit</span>
                    <span wire:loading
                          wire:target='submit'>Submitting...</span>
                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         aria-hidden="true"
                         data-slot="icon"
                         class="absolute right-4 top-5 h-6">
                        <path fill-rule="evenodd"
                              d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                              clip-rule="evenodd"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>
