<div>
    <div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
        <!-- Header -->
        <x-dashboard.header :user="auth()->user()->profile" />

        @php
            $role = auth()->user()->roles->first()?->name;
        @endphp

        @if (auth()->user()->can('view stats'))
            <!-- Statistics Cards -->
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-6">
                @if ($role !== 'admin')
                    <!-- First Row -->
<<<<<<< HEAD
                    @if ($role === 'commissioner')
                        <x-dashboard.stat-card title="Report"
                                               :value="$statsData['commissioner_reports'] ?? 0"
                                               icon="clipboard-document-list"
                                               color="blue"
                                               :route="route('reports')" />

                        <x-dashboard.stat-card title="Central Criminal Record Registry"
                                               :value="$statsData['commissioner_ccrr'] ?? 0"
                                               icon="archive-box"
                                               color="red"
                                               :route="route('divisions', ['roleFilter' => 'App\\Models\\Profiles\\CentralCriminalRecordRegistry'])" />

                        <x-dashboard.stat-card title="DPP Cases"
                                               :value="$statsData['commissioner_dpp_cases'] ?? 0"
                                               icon="folder"
                                               color="green"
                                               :route="route('dpp-case-files', 'view')" />

                        <x-dashboard.stat-card title="Legal Advice"
                                               :value="$statsData['commissioner_legal_advices'] ?? 0"
                                               icon="light-bulb"
                                               color="yellow"
                                               :route="route('dpp-legal-advice', 'view')" />

                        <x-dashboard.stat-card title="Information Filed"
                                               :value="$statsData['commissioner_information_filed'] ?? 0"
                                               icon="archive-box"
                                               color="blue"
                                               :route="route('dpp-information-filed')" />
                    @endif

                    @if (auth()->user()->can('view complaints'))
                        <x-dashboard.stat-card title="Complaints"
                                               :value="$statsData['total_complaints']"
                                               icon="document-text"
                                               color="blue"
                                               :route="route('complaints')" />

                        <x-dashboard.stat-card title="Open Complaints"
=======
                    @if (auth()->user()->can('view complaints'))
                        <x-dashboard.stat-card title="Complaint(s)"
>>>>>>> main
                                               :value="$statsData['open_complaints']"
                                               icon="document-text"
                                               color="red"
                                               :route="route('complaints', ['filter' => 'open'])" />
                    @endif

                    @if (auth()->user()->can('view convicts'))
                        <x-dashboard.stat-card title="Convict(s)"
                                               :value="$statsData['convicts']"
                                               icon="users"
                                               color="red"
                                               :route="route('convicts', ['selectedCategory' => 'Convict'])" />

                        <x-dashboard.stat-card title="Sex Offender(s)"
                                               :value="$statsData['sex_offenders']"
                                               icon="users"
                                               color="green"
                                               :route="route('convicts', ['selectedCategory' => 'Sex Offender'])" />
                        <x-dashboard.stat-card title="Juvenile(s)"
                                               :value="$statsData['juveniles']"
                                               icon="users"
                                               color="blue"
                                               :route="route('convicts', ['selectedCategory' => 'Juvenile'])" />
                    @endif

                    @if (auth()->user()->can('view suspects'))
                        <x-dashboard.stat-card title="Suspect(s)"
                                               :value="$statsData['total_suspects']"
                                               icon="users"
                                               color="green"
                                               :route="route('suspects')" />
                    @endif

                    @if (auth()->user()->can('view transferred complaints'))
                        <x-dashboard.stat-card title="Transferred Complaints"
                                               :value="$statsData['transferred_complaints']"
                                               icon="arrow-right"
                                               color="orange"
                                               :route="route('transferred')" />
                    @endif

                    @if (auth()->user()->can('view complaints'))
                        <x-dashboard.stat-card title="Closed Complaints"
                                               :value="$statsData['closed_complaints']"
                                               icon="document-check"
                                               color="blue"
                                               :route="route('complaints', ['filter' => 'closed'])" />
                    @endif

                    <!-- Second Row -->
                    @if (auth()->user()->can('view suspects'))
                        <x-dashboard.stat-card title="Suspects In Detention"
                                               :value="$statsData['suspects_detained']"
                                               icon="lock-closed"
                                               color="red"
                                               :route="route('suspects.detention')" />
                    @endif

                    @if (auth()->user()->can('view complaints'))
                        <x-dashboard.stat-card title="Complaints Charged To Court"
                                               :value="$statsData['charged_to_court']"
                                               icon="scale"
                                               color="green"
                                               :route="route('complaints', ['filter' => 'charged_to_court'])" />
                    @endif

                    @if (auth()->user()->can('view suspects'))
                        <x-dashboard.stat-card title="Search Warrant"
                                               :value="$statsData['arrests_with_warrant']"
                                               icon="exclamation-triangle"
                                               color="blue"
                                               :route="route('suspects.with-warrant')" />
                    @endif

                    @if (auth()->user()->can('view suspects'))
                        <x-dashboard.stat-card title="Arrest(s) Made Without Warrant"
                                               :value="$statsData['arrests_without_warrant']"
                                               icon="shield-check"
                                               color="green"
                                               :route="route('suspects.without-warrant')" />
                    @endif

                    @if (auth()->user()->can('view cases'))
                        <x-dashboard.stat-card title="Criminal Cases"
                                               :value="$statsData['criminal_cases']"
                                               icon="briefcase"
                                               color="blue"
                                               :route="route('cases')" />

                        <x-dashboard.stat-card title="Private Complaints"
                                               :value="$statsData['private_complaints']"
                                               icon="clipboard-document-list"
                                               color="orange"
                                               :route="route('cases')" />

                        <x-dashboard.stat-card title="Remand Applications"
                                               :value="$statsData['remand_applications']"
                                               icon="document-duplicate"
                                               color="green"
                                               :route="route('cases')" />

                        <x-dashboard.stat-card title="Old DPP Cases"
                                               :value="$statsData['old_dpp_cases']"
                                               icon="archive-box"
                                               color="red"
                                               :route="route('cases')" />
                    @endif

                    @if (auth()->user()->can('view court cases'))
                        <x-dashboard.stat-card title="Criminal Cases"
                                               :value="$statsData['criminal_cases']"
                                               icon="briefcase"
                                               color="blue"
                                               :route="route('cases.court')" />

                        <x-dashboard.stat-card title="Bail Applications"
                                               :value="$statsData['bail_applications']"
                                               icon="document-duplicate"
                                               color="green"
                                               :route="route('cases.court')" />

                        <x-dashboard.stat-card title="Appeals"
                                               :value="$statsData['appeals']"
                                               icon="archive-box"
                                               color="red"
                                               :route="route('cases.court')" />
                    @endif

                    @if (auth()->user()->can('view inmates'))
                        <x-dashboard.stat-card title="Remand Applications"
                                               :value="$statsData['inmates_remand_applications']"
                                               icon="users"
                                               color="blue"
                                               :route="route('inmates')" />

                        <x-dashboard.stat-card title="Inmates Awaiting Trial"
                                               :value="$statsData['inmates_awaiting_trial']"
                                               icon="exclamation-circle"
                                               color="green"
                                               :route="route('inmates')" />

                        <x-dashboard.stat-card title="Inmates Convicted"
                                               :value="$statsData['inmates_convicted']"
                                               icon="archive-box"
                                               color="red"
                                               :route="route('inmates')" />

                        <x-dashboard.stat-card title="Lifers"
                                               :value="0"
                                               icon="archive-box"
                                               color="yellow"
                                               :route="route('inmates')" />

                        <x-dashboard.stat-card title="Short Term"
                                               :value="0"
                                               icon="archive-box"
                                               color="orange"
                                               :route="route('inmates')" />

                        <x-dashboard.stat-card title="Death Row"
                                               :value="0"
                                               icon="archive-box"
                                               color="blue"
                                               :route="route('inmates')" />

                        <x-dashboard.stat-card title="Long Term"
                                               :value="0"
                                               icon="archive-box"
                                               color="green"
                                               :route="route('inmates')" />
                    @endif

                    @if (auth()->user()->can('view non custodial convicts'))
                        <x-dashboard.stat-card title="Community Service"
                                               :value="$statsData['non_custodial_convicts_community_service']"
                                               icon="users"
                                               color="blue"
                                               :route="route('non-custodial-convicts')" />

                        <x-dashboard.stat-card title="Parole"
                                               :value="$statsData['non_custodial_convicts_parole']"
                                               icon="flag"
                                               color="green"
                                               :route="route('non-custodial-convicts')" />

                        <x-dashboard.stat-card title="Probation"
                                               :value="$statsData['non_custodial_convicts_probation']"
                                               icon="chart-bar"
                                               color="red"
                                               :route="route('non-custodial-convicts')" />

                        <x-dashboard.stat-card title="Restorative Justice"
                                               :value="$statsData['non_custodial_convicts_restorative_justice']"
                                               icon="hand-thumb-up"
                                               color="purple"
                                               :route="route('non-custodial-convicts')" />

                        <x-dashboard.stat-card title="Convicts Converted Sentence"
                                               :value="$statsData['non_custodial_convicts_converted_sentence']"
                                               icon="archive-box"
                                               color="yellow"
                                               :route="route('non-custodial-convicts')" />
                    @endif

                    @if (auth()->user()->can('send case file'))
                        <x-dashboard.stat-card title="Sent DPP Case Files"
                                               :value="$statsData['dpp_case_files']"
                                               icon="archive-box"
                                               color="red"
                                               :route="route('case-files', 'sent')" />
                    @endif

                    @if (auth()->user()->can('forward case file'))
                        <x-dashboard.stat-card title="Forwarded DPP Case Files"
                                               :value="$statsData['dpp_case_files']"
                                               icon="archive-box"
                                               color="red"
                                               :route="route('case-files', 'forwarded')" />
                    @endif

                    @if (auth()->user()->can('receive case file'))
                        <x-dashboard.stat-card title="Received DPP Case Files"
                                               :value="$statsData['dpp_case_files']"
                                               icon="archive-box"
                                               color="red"
                                               :route="route('case-files', 'received')" />
                    @endif

                    @if (auth()->user()->can('view case file'))
                        <x-dashboard.stat-card title="Received DPP Case Files"
                                               :value="$statsData['dpp_case_files']"
                                               icon="archive-box"
                                               color="yellow"
                                               :route="route('case-files', 'view')" />
                    @endif

<<<<<<< HEAD
                    @if (auth()->user()->can('send legal advice') && $role !== 'commissioner')
=======
                    @if (auth()->user()->can('send legal advice'))
>>>>>>> main
                        <x-dashboard.stat-card title="Legal Advice"
                                               :value="$statsData['legal_advice']"
                                               icon="archive-box"
                                               color="green"
                                               :route="route('legal-advice', 'sent')" />

                        <x-dashboard.stat-card title="Information Filed"
                                               :value="$statsData['information_filed']"
                                               icon="archive-box"
                                               color="blue"
                                               :route="route('information-filed')" />
                    @endif

<<<<<<< HEAD
                    @if (auth()->user()->can('view legal advice') && $role !== 'commissioner')
=======
                    @if (auth()->user()->can('view legal advice'))
>>>>>>> main
                        <x-dashboard.stat-card title="Legal Advice"
                                               :value="$statsData['legal_advice']"
                                               icon="archive-box"
                                               color="blue"
                                               :route="route('legal-advice', 'view')" />

                        <x-dashboard.stat-card title="Information Filed"
                                               :value="$statsData['information_filed']"
                                               icon="archive-box"
                                               color="green"
                                               :route="route('information-filed')" />
                    @endif

                    @if (auth()->user()->can('create old case file') || auth()->user()->can('view old case files'))
                        <x-dashboard.stat-card title="Old DPP Cases"
                                               :value="$statsData['old_cases']"
                                               icon="archive-box"
                                               color="yellow"
                                               :route="route('old-cases')" />
                    @endif

                    @if (auth()->user()->can('manage blog'))
                        <x-dashboard.stat-card title="Total Blog Posts"
                                               :value="$statsData['total_blog_posts']"
                                               icon="newspaper"
                                               color="blue"
                                               :route="route('app.blog.posts')" />

                        <x-dashboard.stat-card title="Published Posts"
                                               :value="$statsData['published_blog_posts']"
                                               icon="check-circle"
                                               color="green"
                                               :route="route('app.blog.posts', ['statusFilter' => 'published'])" />

                        <x-dashboard.stat-card title="Draft Posts"
                                               :value="$statsData['draft_blog_posts']"
                                               icon="pencil"
                                               color="yellow"
                                               :route="route('app.blog.posts', ['statusFilter' => 'draft'])" />
                    @endif
                @endif

                @if (auth()->user()->can('view divisions'))
                    @foreach ($statsData['divisions_data'] as $division)
                        <x-dashboard.stat-card :title="$division['title']"
                                               :value="$division['value']"
                                               icon="building-office-2"
                                               :color="$division['color']"
                                               :route="route('divisions', ['roleFilter' => $division['model']])" />
                    @endforeach
                @endif
            </div>
        @endif

        <!-- Recent Activity -->
        <div class="flex w-full flex-col gap-4 md:gap-6">
            <!-- Recent Complaints -->
            @if (auth()->user()->can('file complaints') || auth()->user()->can('view complaints'))
                <x-dashboard.recent-list title="Recent Complaints"
                                         :items="$this->complaints"
                                         type="complaints"
                                         emptyMessage="No recent complaints"
                                         route="{{ route('complaints') }}" />
            @endif

            @if (auth()->user()->can('create report'))
                <x-dashboard.recent-list title="Recent Reports"
                                         :items="$this->reports"
                                         type="reports"
                                         emptyMessage="No recent reports"
                                         route="{{ route('reports') }}" />
            @endif

            @if (auth()->user()->can('create return'))
                <x-dashboard.recent-list title="Recent Returns"
                                         :items="$this->returns"
                                         type="returns"
                                         emptyMessage="No recent returns"
                                         route="{{ route('returns') }}" />
            @endif

            <!-- Recent Suspects -->
            @if (auth()->user()->can('create suspect') || auth()->user()->can('view suspects'))
                <x-dashboard.recent-list title="Recent Suspects"
                                         :items="$this->suspects"
                                         type="suspects"
                                         emptyMessage="No recent suspects"
                                         route="{{ route('suspects') }}" />
            @endif

            @if (auth()->user()->can('create inmate'))
                <x-dashboard.recent-list title="Recent Inmates"
                                         :items="$this->inmates"
                                         type="inmates"
                                         emptyMessage="No recent inmates"
                                         route="{{ route('inmates') }}" />
            @endif

            @if (auth()->user()->can('create non custodial convict'))
                <x-dashboard.recent-list title="Recent Convicts"
                                         :items="$this->non_custodial_convicts"
                                         type="non_custodial_convicts"
                                         emptyMessage="No recent Convicts"
                                         route="{{ route('non-custodial-convicts') }}" />
            @endif

            @if (auth()->user()->can('create convict') || auth()->user()->can('view convicts'))
                <x-dashboard.recent-list title="Recent Convicts"
                                         :items="$this->convicts"
                                         type="convicts"
                                         emptyMessage="No recent Convicts"
                                         route="{{ route('convicts') }}" />
            @endif

            @if (auth()->user()->can('view case file') ||
                    auth()->user()->can('send case file') ||
                    auth()->user()->can('forward case file') ||
                    auth()->user()->can('receive case file'))
                <x-dashboard.message-card />
            @endif
        </div>
    </div>
</div>
