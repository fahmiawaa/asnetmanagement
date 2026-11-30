<li>
    <div class="{{ $node['is_active'] ? '' : 'opacity-60' }}">
        <button type="button" class="flex min-h-[44px] w-full items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-left transition-colors duration-150 hover:bg-slate-50" data-node-id="{{ $node['id'] }}">
            <span class="rounded border border-slate-200 bg-slate-50 px-1.5 py-0.5 font-mono text-[10px] font-semibold uppercase tabular-nums text-slate-600">{{ strtoupper(str_replace('_', ' ', $node['type'])) }}</span>
            <span class="min-w-0 flex-1 truncate text-xs font-semibold text-slate-900">{{ $node['name'] }}@if ($node['code']) <small class="font-mono text-[10px] tabular-nums text-slate-400">({{ $node['code'] }})</small>@endif</span>
            @if ($node['ont'])
                <span class="h-2.5 w-2.5 shrink-0 rounded-sm {{ $node['ont']['quality'] === 'good' ? 'bg-emerald-600' : ($node['ont']['quality'] === 'warning' ? 'bg-amber-600' : 'bg-red-600') }}" title="Kualitas RX: {{ $node['ont']['quality'] }}"></span>
                <span class="inline-flex shrink-0 items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $node['ont']['status'] === 'online' ? 'bg-emerald-600' : ($node['ont']['status'] === 'warning' ? 'bg-amber-600' : 'bg-red-600') }}">{{ ucfirst($node['ont']['status']) }}</span>
            @elseif ($node['summary']['ont_total'] > 0)
                <small class="shrink-0 font-mono text-[10px] tabular-nums text-slate-400">{{ $node['summary']['online'] }}/{{ $node['summary']['ont_total'] }} ONT online</small>
            @endif
        </button>
    </div>
    @if (! empty($node['children']))
        <ul class="ml-4 mt-1 space-y-1 border-l border-slate-200 pl-3">
            @foreach ($node['children'] as $child)
                @include('network.partials.tree-node', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
