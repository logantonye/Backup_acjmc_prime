<div>
    <div class="md:pb-20 md:pt-44 flex justify-center items-center">
        <div class="relative max-w-md w-full">
            <div class="absolute md:block hidden h-10 w-10 bg-blue-950 z-0 -top-4 -left-4"></div>
            <div class="absolute md:block hidden h-10 w-10 bg-blue-950 z-0 -top-4 -right-4"></div>
            <div class="absolute md:block hidden h-10 w-10 bg-blue-950 z-0 -bottom-4 -right-4"></div>
            <div class="absolute md:block hidden h-10 w-10 bg-blue-950 z-0 -bottom-4 -left-4"></div>
            <form wire:submit.prevent='login'
                class="w-full flex flex-col md:gap-6 gap-4 p-4 md:p-10 bg-white relative z-10 pt-20">
                <x-layouts.errors />
                <p class="text-sm p-4 rounded bg-blue-50 text-blue-900 font-medium"><svg
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                        data-slot="icon" class="h-4 inline">
                        <path fill-rule="evenodd"
                            d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003ZM12 8.25a.75.75 0 0 1 .75.75v3.75a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Zm0 8.25a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z"
                            clip-rule="evenodd"></path>
                    </svg> This page is only for official members of staff</p><img src="/assets/logo-12b37dc5.png"
                    class="h-32 w-32 mx-auto rounded-full p-4 bg-blue-50" alt="Logo">
                {{-- <div><label for="agency" class="block text-sm font-medium text-gray-700">Select Agency</label>
                    <select wire:model='agency' id="agency" name="agency"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-900 focus:border-blue-900 sm:text-sm"
                        required="">
                        <option value="" disabled="">Select Agency</option>
                        <optgroup label="Nigerian Police">
                            <option value="police">Police</option>
                            <option value="Police">Tactical Division</option>
                            <option value="commissioner">Commissioner</option>
                        </optgroup>
                        <option value="" disabled=""></option>
                        <optgroup label="Police Inspection And Other Places of Detention">
                            <option value="pod">Places of Detention</option>
                        </optgroup>
                        <option value="" disabled=""></option>
                        <optgroup label="Other Law Enforcement Agencies">
                            <option value="dss">DSS</option>
                            <option value="efcc">EFCC</option>
                            <option value="ndlea">NDLEA</option>
                            <option value="naptip">NAPTIP</option>
                            <option value="civil">Civil Defence</option>
                        </optgroup>
                        <option value="" disabled=""></option>
                        <optgroup label="Rivers State Ministry of Justice">
                            <option value="ministry">Attorney General</option>
                            <option value="dpp">DPP</option>
                        </optgroup>
                        <option value="" disabled=""></option>
                        <optgroup label="Rivers State Judiciary">
                            <option value="chief-judge">Chief Judge</option>
                            <option value="chief-registrar">Chief Registrar</option>
                        </optgroup>
                        <option value="" disabled=""></option>
                        <optgroup label="Courts">
                            <option value="high-court">High Court</option>
                            <option value="high-court-division">High Court Division (Family Court)</option>
                            <option value="magistrate-court">Magistrate Court</option>
                            <option value="magistrate-court-division">Magistrate Court Division (Family Court)</option>
                        </optgroup>
                        <option value="" disabled=""></option>
                        <optgroup label="Nigerian Correctional Service">
                            <option value="custodial">Custodial</option>
                            <option value="non-custodial">Non-Custodial</option>
                        </optgroup>
                        <option value="" disabled=""></option>
                        <optgroup label="Administration Of Criminal Justice Monitoring Council">
                            <option value="admin">ACJMC</option>
                        </optgroup>
                        <option value="" disabled=""></option>
                        <optgroup label="Other Agencies">
                            <option value="ccrr">Central Criminal Record Registry</option>
                        </optgroup>
                    </select>
                </div> --}}
                <input wire:model='email' required="" placeholder="Email" type="text" value="">
                <input wire:model='password' required="" placeholder="Password" type="password" value="">
                <div class="w-full">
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
                </div><button wire:loading.attr='disabled' class="btn2 md:w-full">
                    <span wire:loading.remove>Sign in</span>
                    <span wire:loading>Processing...</span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                        data-slot="icon" class="h-6 absolute right-4 top-5">
                        <path fill-rule="evenodd"
                            d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                            clip-rule="evenodd"></path>
                    </svg></button>
            </form>
        </div>
    </div>
</div>
