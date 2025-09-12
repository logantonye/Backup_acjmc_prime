@props([
    'route' => null,
    'icon' => null,
    'label' => '',
    'isActive' => false,
    'href' => null,
    'wireNavigate' => true,
    'clickHandler' => null,
    'batch' => null,
    'routeParams' => null,
])

<li class="flex flex-col gap-2">
    <x-sidebar.nav-link :route="$route"
                        :icon="$icon"
                        :label="$label"
                        :isActive="$isActive"
                        :href="$href"
                        :wireNavigate="$wireNavigate"
                        :clickHandler="$clickHandler"
                        :batch="$batch"
                        {{ $attributes }}
                        :routeParams="$routeParams" />
</li>
