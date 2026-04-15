<?php

namespace App\Filament\Resources\DriverAssignments\Pages;

use App\Filament\Resources\DriverAssignments\DriverAssignmentResource;
use App\Models\Driver;
use App\Models\DriverAssignment;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UpdateDriverStatus extends Page
{
    protected static string $resource = DriverAssignmentResource::class;

    protected static ?string $title = 'تحديث حالة السائق';

    public ?array $data = [];

    public function getView(): string
    {
        return 'filament.resources.driver-assignments.pages.update-driver-status';
    }

    public DriverAssignment $record;

    public function mount(DriverAssignment $record): void
    {
        $this->record = $record;
        
        $initialData = [
            'driver_id' => $this->record->driver_id,
            'current_status_display' => $this->getStatusLabel($this->record->status),
        ];
        
        $this->form->fill($initialData);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Select::make('driver_id')
                    ->label('السائق')
                    ->options(function () {
                        return Driver::query()
                            ->get()
                            ->mapWithKeys(function ($driver) {
                                return [
                                    $driver->id => "{$driver->full_name} - {$driver->military_no}"
                                ];
                            });
                    })
                    ->searchable()
                    ->required()
                    ->disabled()
                    ->default(fn () => $this->record->driver_id),
                    
                TextInput::make('current_status_display')
                    ->label('الحالة الحالية')
                    ->disabled()
                    ->dehydrated(false)
                    ->default(fn () => $this->getStatusLabel($this->record->status)),
                    
                Select::make('new_status')
                    ->label('الحالة الجديدة')
                    ->options([
                        'assigned' => 'مكلف',
                        'unassigned' => 'غير مكلف',
                    ])
                    ->required(),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        
        DB::transaction(function () use ($data) {
            $oldStatus = $this->record->status;
            $newStatus = $data['new_status'];

            // تحديث حالة التكليف
            $this->record->update(['status' => $newStatus]);
        });

        Notification::make()
            ->success()
            ->title('تم التحديث بنجاح')
            ->body('تم تحديث حالة السائق بنجاح.')
            ->send();

        $this->redirect(DriverAssignmentResource::getUrl('index'));
    }

    protected function getStatusLabel(string $status): string
    {
        return match ($status) {
            'assigned' => 'مكلف',
            'unassigned' => 'غير مكلف',
            default => $status,
        };
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('حفظ')
                ->submit('save'),
        ];
    }
}

