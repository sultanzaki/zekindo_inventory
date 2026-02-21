<x-filament-widgets::widget>
    @php
        $expired = $this->getExpiredBatches();
        $nearExpiry = $this->getNearExpiryBatches();
    @endphp

    <x-filament::section>
        <x-slot name="heading">
            <div style="display:flex; align-items:center; gap:0.5rem;">
                <span>Expiry Alerts</span>
            </div>
        </x-slot>

        @if ($expired->isEmpty() && $nearExpiry->isEmpty())
            <div style="display:flex; align-items:center; gap:0.6rem; padding:0.25rem 0; color:#6b7280;">
                <x-filament::icon icon="heroicon-o-check-circle" style="width:1rem; height:1rem; color:#10b981;" />
                <span style="font-size:0.875rem;">No expiry issues found.</span>
            </div>
        @else
            <div style="display:flex; flex-direction:column; gap:0.4rem;">

                @if ($expired->isNotEmpty())
                    <p style="font-size:0.7rem; font-weight:600; color:#9ca3af; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.2rem;">
                        Expired
                    </p>
                    @foreach ($expired as $batch)
                        <div style="
                            display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.5rem;
                            padding:0.6rem 0.75rem;
                            background:#fff5f5;
                            border-left:3px solid #dc2626;
                            border-radius:0.375rem;
                        ">
                            <div>
                                <span style="font-size:0.875rem; font-weight:600; color:#1f2937;">{{ $batch->item->name }}</span>
                                <span style="font-size:0.75rem; color:#9ca3af; margin-left:0.4rem;">{{ $batch->lot_number }}</span>
                                @if ($batch->storage)
                                    <span style="font-size:0.75rem; color:#9ca3af;"> · {{ $batch->storage->name }}</span>
                                @endif
                            </div>
                            <div style="display:flex; align-items:center; gap:0.5rem;">
                                <span style="font-size:0.75rem; color:#6b7280;">{{ $batch->remaining_qty }} {{ $batch->item->unit }}</span>
                                <span style="
                                    font-size:0.7rem; font-weight:600; color:#dc2626;
                                    background:#fee2e2; padding:0.15rem 0.5rem; border-radius:9999px;
                                    white-space:nowrap;
                                ">{{ $batch->expiry_date->diffForHumans() }}</span>
                            </div>
                        </div>
                    @endforeach
                @endif

                @if ($nearExpiry->isNotEmpty())
                    <p style="font-size:0.7rem; font-weight:600; color:#9ca3af; text-transform:uppercase; letter-spacing:0.05em; margin-top:0.6rem; margin-bottom:0.2rem;">
                        Expiring Soon
                    </p>
                    @foreach ($nearExpiry as $batch)
                    @php $daysLeft = (int) ceil(now()->floatDiffInDays($batch->expiry_date)); @endphp
                        <div style="
                            display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.5rem;
                            padding:0.6rem 0.75rem;
                            background:#fffbeb;
                            border-left:3px solid #d97706;
                            border-radius:0.375rem;
                        ">
                            <div>
                                <span style="font-size:0.875rem; font-weight:600; color:#1f2937;">{{ $batch->item->name }}</span>
                                <span style="font-size:0.75rem; color:#9ca3af; margin-left:0.4rem;">{{ $batch->lot_number }}</span>
                                @if ($batch->storage)
                                    <span style="font-size:0.75rem; color:#9ca3af;"> · {{ $batch->storage->name }}</span>
                                @endif
                            </div>
                            <div style="display:flex; align-items:center; gap:0.5rem;">
                                <span style="font-size:0.75rem; color:#6b7280;">{{ $batch->remaining_qty }} {{ $batch->item->unit }}</span>
                                <span style="
                                    font-size:0.7rem; font-weight:600; color:#d97706;
                                    background:#fef3c7; padding:0.15rem 0.5rem; border-radius:9999px;
                                    white-space:nowrap;
                                ">{{ $daysLeft === 0 ? 'Today' : $daysLeft . 'd left' }}</span>
                            </div>
                        </div>
                    @endforeach
                @endif

            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>