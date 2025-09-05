<div>
    <div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
        <!-- Header -->
        <x-dashboard.header :user="auth()->user()->profile" />

        <!-- Statistics Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <!-- First Row -->
            <x-dashboard.stat-card title="Complaint(s)" :value="$openComplaints" icon="document-text" color="red"
                :route="route('complaints.opened')" />

            <x-dashboard.stat-card title="Suspect(s)" :value="$totalSuspects" icon="users" color="green"
                :route="route('suspects')" />

            <x-dashboard.stat-card title="Complaints Transferred" :value="$caseTransfers" icon="arrow-right"
                color="orange" :route="route('transferred')" />

            <x-dashboard.stat-card title="Complaints Closed" :value="$closedCases" icon="document-check" color="blue"
                :route="route('complaints.closed')" />

            <!-- Second Row -->
            <x-dashboard.stat-card title="Suspects In Detention" :value="$suspectsDetained" icon="lock-closed"
                color="red" :route="route('suspects')" />

            <x-dashboard.stat-card title="Complaints Charged To Court" :value="$chargedToCourt" icon="scale"
                color="green" :route="route('complaints.court')" />

            <x-dashboard.stat-card title="Arrest(s) Made With Warrant" :value="$arrestsWithWarrant"
                icon="exclamation-triangle" color="blue" :route="route('suspects.with-warrant')" />

            <x-dashboard.stat-card title="Arrest(s) Made Without Warrant" :value="$arrestsWithoutWarrant"
                icon="shield-check" color="green" :route="route('suspects.without-warrant')" />
        </div>

        <!-- Recent Activity -->
        <div class="flex flex-col w-full gap-4 md:gap-6">
            <!-- Recent Complaints -->
            <x-dashboard.recent-list title="Recent Complaints" :items="$recentComplaints" type="complaints"
                emptyMessage="No recent complaints" />

            <!-- Recent Suspects -->
            <x-dashboard.recent-list title="Recent Suspects" :items="$recentSuspects" type="suspects"
                emptyMessage="No suspects yet" />
        </div>
    </div>
</div>