<div {{ $attributes }}>
    @php
        $usages = $getRecord()->usages()->with('user', 'storage')->latest()->get();
    @endphp

    @if ($usages->isEmpty())
        <div style="display:flex; flex-direction:column; align-items:center; padding:2rem; text-align:center; color:#9ca3af;">
            <x-filament::icon icon="heroicon-o-clipboard-document-list" style="width:2.5rem; height:2.5rem; margin-bottom:0.5rem; opacity:0.5;" />
            <p style="font-size:0.875rem;">No usage log recorded for this batch.</p>
        </div>
    @else
        <ol style="position:relative; border-left:2px solid #e5e7eb; margin-left:0.75rem; padding-left:0;">
            @foreach ($usages as $usage)
                <li style="margin-bottom:2rem; margin-left:1.5rem;">

                    {{-- Dot --}}
                    <span style="
                        position:absolute;
                        left:-1rem;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        width:2rem;
                        height:2rem;
                        border-radius:9999px;
                        background-color:#eff6ff;
                        border: 3px solid #fff;
                        box-shadow: 0 0 0 2px #e5e7eb;
                    ">
                        <x-filament::icon icon="heroicon-o-beaker" style="width:1rem; height:1rem; color:#3b82f6;" />
                    </span>

                    {{-- Card --}}
                    <div style="
                        padding:1rem;
                        background:#fff;
                        border:1px solid #f3f4f6;
                        border-radius:0.5rem;
                        box-shadow:0 1px 2px rgba(0,0,0,0.05);
                    ">
                        <style>
                            @media (max-width: 640px) {
                                .timeline-user-icon { display: none; }
                            }
                        </style>

                        {{-- Header --}}
                        <div style="display:flex; flex-direction:column; gap:0.25rem; margin-bottom:0.5rem;">
                            <div style="display:flex; align-items:center; gap:0.4rem;">
                                <x-filament::icon icon="heroicon-o-user-circle" class="timeline-user-icon" style="width:1rem; height:1rem; color:#9ca3af;" />
                                <span style="font-size:0.875rem; font-weight:600; color:#1f2937;">
                                    {{ $usage->user?->name ?? 'Unknown User' }}
                                </span>
                            </div>
                            <time style="font-size:0.75rem; color:#9ca3af;" title="{{ $usage->created_at->format('d M Y, H:i') }}">
                                {{ $usage->created_at->diffForHumans() }}
                            </time>
                        </div>

                        {{-- Badges --}}
                        <div style="display:flex; flex-wrap:wrap; gap:0.4rem; margin-bottom:0.5rem;">
                            <span style="
                                display:inline-flex; align-items:center; gap:0.25rem;
                                padding:0.15rem 0.6rem;
                                border-radius:9999px;
                                font-size:0.75rem; font-weight:500;
                                background:#fee2e2; color:#b91c1c;
                            ">
                                <x-filament::icon icon="heroicon-o-minus-circle" style="width:0.75rem; height:0.75rem;" />
                                {{ $usage->qty }} {{ $getRecord()->item->unit }}
                            </span>

                            @if ($usage->storage)
                                <span style="
                                    display:inline-flex; align-items:center; gap:0.25rem;
                                    padding:0.15rem 0.6rem;
                                    border-radius:9999px;
                                    font-size:0.75rem; font-weight:500;
                                    background:#dbeafe; color:#1d4ed8;
                                ">
                                    <x-filament::icon icon="heroicon-o-map-pin" style="width:0.75rem; height:0.75rem;" />
                                    {{ $usage->storage->name }}
                                </span>
                            @endif
                        </div>

                        {{-- Purpose --}}
                        @if ($usage->purpose)
                            <p style="font-size:0.875rem; color:#6b7280; line-height:1.5;">
                                <span style="font-weight:500; color:#9ca3af;">Purpose:</span>
                                {{ $usage->purpose }}
                            </p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>

        {{-- Footer summary --}}
        <div style="margin-top:0.5rem; margin-left:0.75rem; font-size:0.75rem; color:#9ca3af;">
            {{ $usages->count() }} usage record(s) — Total used:
            <span style="font-weight:600; color:#4b5563;">
                {{ $usages->sum('qty') }} {{ $getRecord()->item->unit }}
            </span>
        </div>
    @endif
</div>