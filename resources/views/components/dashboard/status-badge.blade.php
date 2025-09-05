@php
$colorMap = [
'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
'under investigation' => 'bg-blue-100 text-blue-800 border-blue-300',
'resolved' => 'bg-green-100 text-green-800 border-green-300',
'dismissed' => 'bg-gray-100 text-gray-800 border-gray-300',
'active' => 'bg-green-100 text-green-800 border-green-300',
'jailed' => 'bg-red-100 text-red-800 border-red-300',
'on bail' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
'bailed' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
'default' => 'bg-gray-100 text-gray-800 border-gray-300'
];

$color = strtolower($status);
$statusClasses = $colorMap[$color] ?? $colorMap['default'];
@endphp

<span class="px-2 py-1 text-xs font-medium rounded-full border {{ $statusClasses }}">
    {{ ucfirst($status) }}
</span>