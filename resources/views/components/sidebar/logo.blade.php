@props([
'logoPath' => '/assets/logo-12b37dc5.png',
'title' => 'Rivers State',
'subtitle' => 'ACJMC'
])

<div class="md:p-6 p-4">
    <div class="text-lg flex gap-3 items-center">
        <img src="{{ $logoPath }}" alt="Logo" class="h-10">
        <div class="border h-10 border-blue-950"></div>
        <p class="text-sm leading-5 text-blue-950 font-semibold">
            {{ $title }} <br> {{ $subtitle }}
        </p>
    </div>
</div>