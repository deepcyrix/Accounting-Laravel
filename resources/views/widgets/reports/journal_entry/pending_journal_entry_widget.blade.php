<div id="je-widgets" style="display: flex; flex-wrap: wrap; gap: 1rem; justify-content: center;">
    @foreach ($layouts as $item)
        <div class="widget-item mb-3" style="flex: 0 0 auto;">
            <a href="{{ $item['url'] ?? $url ?? '#' }}" class="card-link card card-sm border-0 p-0">
                <div class="card-body" style="padding-right: 2rem; padding-top: 0.5rem; padding-bottom: 0.5rem; padding-left: 0.5rem;">
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <div>
                            <span @class(['avatar avatar-xs fs-3', $item['iconbg']])>
                                <i @class(['ti', $item['icon']])></i>
                            </span>
                        </div>
                        <div style="flex: 1;">
                            <div class="subheader">{{ $item['header'] }}</div>
                            <div class="fw-bold fs-4">{{ $item['content'] }}</div>
                            <div class="text-muted fs-5">{{ $item['subheader'] }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>
