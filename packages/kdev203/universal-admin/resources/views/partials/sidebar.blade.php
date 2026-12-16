@php
    $uaUser = auth(config('universal-admin.guard'))->user();
@endphp
<aside class="ua-sidebar" id="uaSidebar">
    <a href="{{ route('universal-admin.dashboard') }}" class="ua-brand">
        <span class="ua-brand-icon"><i class="bi bi-grid-1x2-fill"></i></span>
        <span class="ua-brand-text">{{ config('universal-admin.name') }}</span>
    </a>

    <nav class="ua-nav">
        @foreach (config('universal-admin.menu') as $group => $items)
            @php
                $visible = collect($items)->filter(
                    fn ($i) => empty($i['can']) || $uaUser?->can($i['can'])
                );
            @endphp
            @continue($visible->isEmpty())

            <div class="ua-nav-group">{{ $group }}</div>

            @foreach ($visible as $item)
                @php
                    $enabled = $item['route'] && Route::has($item['route']);
                    $active = $enabled && request()->routeIs($item['active'] ?? $item['route']);
                @endphp

                @if ($enabled)
                    <a href="{{ route($item['route']) }}" class="ua-nav-link {{ $active ? 'active' : '' }}">
                        <i class="bi {{ $item['icon'] }}"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @else
                    <span class="ua-nav-link disabled" title="Coming soon">
                        <i class="bi {{ $item['icon'] }}"></i>
                        <span>{{ $item['label'] }}</span>
                        <span class="badge text-bg-secondary ms-auto ua-soon">Soon</span>
                    </span>
                @endif
            @endforeach
        @endforeach
    </nav>
</aside>