<div>
    <div class="flex items-center justify-center md:pb-20 md:pt-44">
        <div class="mw relative w-full">
            <form wire:submit.prevent='submit'
                  class="z-4 relative w-full bg-white pt-20 md:p-4 md:pt-14">
                <h2 class="relative col-span-2 mb-6 ml-4 md:my-8 md:ml-10">Report incident<div
                         class="absolute -bottom-2 left-0 h-1 w-40 bg-blue-950"></div>
                </h2>
                <x-layouts.errors />
                <div class="flex flex-col gap-4 md:flex-row">
                    <div class="grid w-full gap-4 bg-white p-4 md:grid-cols-2 md:gap-6 md:p-10">
                        <h3 class="md:col-span-2">Personal Info</h3>
                        <input name="firstName"
                               wire:model='first_name'
                               placeholder="First Name"
                               required
                               type="text">
                        <input name="lastName"
                               wire:model='last_name'
                               required
                               placeholder="Last Name"
                               type="text">
                        <input name="email"
                               required
                               wire:model='email'
                               placeholder="Email Address"
                               type="email">
                        <input name="phone"
                               required
                               wire:model='phone'
                               placeholder="Phone Number"
                               type="tel">
                        <textarea name="additionalInfo"
                                  wire:model='other'
                                  placeholder="Any other personal info"
                                  class="md:col-span-2"></textarea>
                    </div>
                    <div class="border-2 border-blue-950"></div>
                    <div class="flex w-full flex-col gap-4 bg-white p-4 md:gap-6 md:p-10">
                        <h3 class="col-span-2">Incident Details</h3>
                        <textarea name="incidentDescription"
                                  required
                                  wire:model='description'
                                  placeholder="Describe the incident, include important details such as time of incident or names of perpetuators, victims or witnesses if necessary."
                                  class="col-span-2"></textarea>
                        <div class="flex flex-col gap-4 md:flex-row">
                            <input name="incidentLocation"
                                   required
                                   wire:model='location'
                                   placeholder="Location of Incident"
                                   type="text">
                            <input type="datetime-local"
                                   wire:model='time'
                                   required
                                   placeholder="Time of Incident">
                        </div>

                        <div class="flex flex-col gap-4">
                            <x-forms.raw-files-input name="files"
                                                     label="Upload any relevant files or images relating to the case" />
                            {{-- <div
                                 class="file relative flex flex-col items-center justify-center gap-4 border-dashed text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 24 24"
                                     fill="currentColor"
                                     aria-hidden="true"
                                     data-slot="icon"
                                     class="h-10">
                                    <path fill-rule="evenodd"
                                          d="M12 2.25a.75.75 0 0 1 .75.75v11.69l3.22-3.22a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 1 1 1.06-1.06l3.22 3.22V3a.75.75 0 0 1 .75-.75Zm-9 13.5a.75.75 0 0 1 .75.75v2.25a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V16.5a.75.75 0 0 1 1.5 0v2.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V16.5a.75.75 0 0 1 .75-.75Z"
                                          clip-rule="evenodd"></path>
                                </svg>
                                <p class="text-center text-sm">Upload any relevant files or images relating to the case
                                </p>
                                <input type="file"
                                       wire:model='files'
                                       class="absolute h-full w-full opacity-0"
                                       multiple=""
                                       accept="image/*">
                            </div> --}}
                        </div>
                        <div class="w-full">
                            {{-- <div>
                                <div style="width: 304px; height: 78px;">
                                    <div><iframe title="reCAPTCHA"
                                                width="304"
                                                height="78"
                                                role="presentation"
                                                name="a-dpblabv2dgy1"
                                                frameborder="0"
                                                scrolling="no"
                                                sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-top-navigation allow-modals allow-popups-to-escape-sandbox allow-storage-access-by-user-activation"
                                                src="https://www.google.com/recaptcha/api2/anchor?ar=1&amp;k=6LdGCGMqAAAAAGjmbdSvnppd81SOf3Pd2wK_A25F&amp;co=aHR0cHM6Ly9yaXZlcnNzdGF0ZWFjam1jLm9yZzo0NDM.&amp;hl=en&amp;type=image&amp;v=2sJvksnKlEApLvJt2btz_q7n&amp;theme=light&amp;size=normal&amp;badge=bottomright&amp;anchor-ms=20000&amp;execute-ms=15000&amp;cb=gnytvoptfnvd"></iframe>
                                    </div>
                                    <textarea id="g-recaptcha-response"
                                              name="g-recaptcha-response"
                                              class="g-recaptcha-response"
                                              style="width: 250px; height: 40px; border: 1px solid rgb(193, 193, 193); margin: 10px 25px; padding: 0px; resize: none; display: none;"></textarea>
                                </div><iframe style="display: none;"></iframe>
                            </div> --}}
                        </div>
                        <button type="submit"
                                wire:loading.class='animate-submit'
                                wire:target='submit'
                                class="btn2 md:w-full">
                            <span wire:loading.remove
                                  wire:target='submit'>File Report</span>
                            <span wire:loading
                                  wire:target='submit'>Filling...</span>
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.5"
                                 stroke="currentColor"
                                 aria-hidden="true"
                                 data-slot="icon"
                                 class="absolute right-4 top-5 h-6">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="m8.25 4.5 7.5 7.5-7.5 7.5">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
