<div>
    <div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
        <div class="bg-white shadow col-spn-2 h-max">
            <div class="border-b-2 p-4 flex justify-between items-center">
                <h3 class="text-xl font-semibold">Create Complaint/Petition</h3>
                <div class="flex gap-2"><button class="h-4 w-4 rounded-full bg-blue-950"
                        aria-label="Page 1"></button><button class="h-4 w-4 rounded-full bg-gray-300"
                        aria-label="Page 2"></button><button class="h-4 w-4 rounded-full bg-gray-300"
                        aria-label="Page 2"></button><button class="h-4 w-4 rounded-full bg-gray-300"
                        aria-label="Page 2"></button></div>
            </div>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 m-4 rounded" role="alert">
                <p>Assigned department is required</p>
            </div>
            <form class="p-4 md:grid flex flex-col grid-cols-2 gap-4" enctype="multipart/form-data">
                <div class="md:border-r-2 border-b-2 md:border-b-0 pb-4 md:pb-0 md:pr-4 flex gap-4 flex-col w-full">
                    <input type="text" name="cnumber" placeholder="Crime Registration Number" class="p-2 border rounded"
                        required="" value=""><input type="text" name="case_title"
                        placeholder="Title of Complaint/Petition" class="p-2 border rounded" required="" value="">
                    <div class="flex flex-col gap-2"><label for="alleged_offence">Alleged Offence(s)</label>
                        <div class="relative"><input type="text" placeholder="Search or select offences"
                                class="p-2 z-10 relative border rounded w-full" autocomplete="off" value=""></div>
                    </div>
                    <div class="flex flex-wrap gap-2 mt-2"></div>
                    <div class="flex flex-col gap-2"><label for="">Date Of Complaint/Petition</label><input type="date"
                            name="complaint_date" class="p-2 border rounded" required="" max="2025-09-01" value="">
                    </div>
                    <input type="text" name="scene_of_crime" placeholder="Scene or Location Of Crime"
                        class="p-2 border rounded" required="" value="">
                    <div class="flex flex-col gap-2"><label for="">Date Of Incident</label><input type="date"
                            name="incident_date" class="p-2 border rounded" required="" max="2025-09-01" value=""></div>
                    <textarea name="case_summary" placeholder="Complaint/Petition Summary" class="p-2 border rounded"
                        rows="4" required=""></textarea>
                </div>
                <div class="flex flex-col gap-4">
                    <div class="border-dashed border grid grid-cols-5 gap-4 p-4 text-gray-400 relative"><label
                            class="col-span-5 text-gray-700">Victim(s) / Complainant(s)</label><button type="button"
                            class="border cursor-pointer h-max aspect-square flex justify-center items-center"><svg
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true" data-slot="icon" class="h-6">
                                <path fill-rule="evenodd"
                                    d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z"
                                    clip-rule="evenodd"></path>
                            </svg></button></div>
                </div>
                <div class="col-start-2 flex flex-col gap-4 mt-auto"><button type="submit"
                        class="btn2 md:w-full relative p-4 flex items-center justify-center bg-blue-950 text-white">Next<svg
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            aria-hidden="true" data-slot="icon" class="h-8 absolute right-4 top-4">
                            <path fill-rule="evenodd"
                                d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                                clip-rule="evenodd"></path>
                        </svg></button></div>
            </form>
        </div>
    </div>
</div>
