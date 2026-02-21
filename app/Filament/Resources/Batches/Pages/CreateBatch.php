<?php

namespace App\Filament\Resources\Batches\Pages;

use App\Filament\Resources\Batches\BatchResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;
use App\Models\Batch;

class CreateBatch extends CreateRecord
{
    protected static string $resource = BatchResource::class;
    public ?string $generatedLot = null;

    protected function generateLot(): string
    {
        $date = now()->format('ymd');

        do {
            $random = Str::upper(Str::random(4));
            $lot = "{$date}-{$random}";
        } while (Batch::where('lot_number', $lot)->exists());

        return $lot;
    }

    public function mount(): void
    {
        parent::mount();

        $this->generatedLot = $this->generateLot();

        $this->form->fill([
            'lot_number' => $this->generatedLot,
        ]);
    }
}
