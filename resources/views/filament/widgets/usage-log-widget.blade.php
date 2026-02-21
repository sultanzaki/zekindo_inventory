<x-filament-widgets::widget>
    @php $usages = $this->getRecentUsages(); @endphp

    <x-filament::section>
        <x-slot name="heading">
            <div style="display:flex; align-items:center; gap:0.5rem;">
                <span>Recent Usage Log</span>
            </div>
        </x-slot>

        @if ($usages->isEmpty())
            <div style="display:flex; align-items:center; gap:0.6rem; padding:0.25rem 0; color:#6b7280;">
                <x-filament::icon icon="heroicon-o-inbox" style="width:1rem; height:1rem;" />
                <span style="font-size:0.875rem;">No usage recorded yet.</span>
            </div>
        @else
            <ol style="position:relative; border-left:2px solid #f3f4f6; margin-left:0.5rem;">
                @foreach ($usages as $usage)
                    <li style="margin-bottom:1.25rem; margin-left:1.25rem; position:relative;">

                        {{-- Dot --}}
                        <span style="
                            position:absolute;
                            left:-1.65rem;
                            top:0.2rem;
                            width:1.1rem; height:1.1rem;
                            border-radius:9999px;
                            background:#eff6ff;
                            border:2px solid #bfdbfe;
                            display:flex; align-items:center; justify-content:center;
                        ">
                            <span style="width:0.35rem; height:0.35rem; border-radius:9999px; background:#3b82f6; display:block;"></span>
                        </span>

                        {{-- Content --}}
                        <div>
                            {{-- Top row --}}
                            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.25rem; margin-bottom:0.25rem;">
                                <span style="font-size:0.875rem; font-weight:600; color:#1f2937;">
                                    {{ $usage->item->name }}
                                </span>
                                <time style="font-size:0.7rem; color:#9ca3af; white-space:nowrap;">
                                    {{ $usage->created_at->diffForHumans() }}
                                </time>
                            </div>

                            {{-- Badges --}}
                            <div style="display:flex; flex-wrap:wrap; gap:0.3rem; margin-bottom:0.3rem;">
                                <span style="
                                    font-size:0.7rem; font-weight:500;
                                    padding:0.1rem 0.5rem; border-radius:9999px;
                                    background:#fee2e2; color:#dc2626;
                                ">−{{ $usage->qty }} {{ $usage->item->unit }}</span>

                                @if ($usage->batch)
                                    <span style="
                                        font-size:0.7rem; font-weight:500;
                                        padding:0.1rem 0.5rem; border-radius:9999px;
                                        background:#f3f4f6; color:#374151;
                                    ">{{ $usage->batch->lot_number }}</span>
                                @endif

                                @if ($usage->storage)
                                    <span style="
                                        font-size:0.7rem; font-weight:500;
                                        padding:0.1rem 0.5rem; border-radius:9999px;
                                        background:#dbeafe; color:#1d4ed8;
                                    ">{{ $usage->storage->name }}</span>
                                @endif
                            </div>

                            {{-- Purpose --}}
                            @if ($usage->purpose)
                                <p style="font-size:0.75rem; color:#6b7280; line-height:1.4;">
                                    {{ $usage->purpose }}
                                </p>
                            @endif

                            {{-- User --}}
                            <p style="font-size:0.7rem; color:#9ca3af; margin-top:0.2rem;">
                                by {{ $usage->user?->name ?? 'Unknown' }}
                            </p>
                        </div>
                    </li>
                @endforeach
            </ol>
            <div style="margin-top:0.75rem; margin-left:0.5rem;">
                <a href="{{ url('/usage-logs') }}" style="
                    font-size:0.75rem; font-weight:500; color:#3b82f6;
                    display:inline-flex; align-items:center; gap:0.25rem;
                    text-decoration:none;
                ">
                    See more
                    <x-filament::icon icon="heroicon-o-arrow-right" style="width:0.75rem; height:0.75rem;" />
                </a>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>