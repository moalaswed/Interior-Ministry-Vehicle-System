<?php

namespace App\Filament\Pages;

use App\Models\Vehicle;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VehicleStatusUpdate extends Page
{
    protected static ?string $navigationLabel = 'تحديث حالة المركبة';

    protected static ?string $title = 'تحديث حالة المركبة';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowPath;

    //protected static string $view = 'filament.pages.vehicle-status-update';
    public function getView(): string
    {
        return 'filament.pages.vehicle-status-update';
    }

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Select::make('vehicle_id')
                    ->label('المركبة')
                    ->options(fn () => Vehicle::query()
                        ->get()
                        ->mapWithKeys(fn (Vehicle $vehicle) => [
                            $vehicle->id => "{$vehicle->id} - {$vehicle->vehicle_type} ({$vehicle->military_no})"
                        ])
                        ->toArray())
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn ($state) => $this->loadVehicleData($state)),
                Select::make('status')
                    ->label('الحالة الجديدة')
                    ->options([
                        'available' => 'متاحة',
                        'maintenance' => 'تحت الصيانة',
                        'assigned' => 'مكلفة/مصروفة',
                        'decommissioned' => 'مخردة',
                    ])
                    ->required()
                    ->validationAttribute('الحالة')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب اختيار الحالة الجديدة.',
                    ]),
                Textarea::make('reason')
                    ->label('السبب')
                    ->rows(3)
                    ->required()
                    ->validationAttribute('السبب')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب إدخال سبب تغيير الحالة.',
                    ]),
                TextInput::make('current_status')
                    ->label('الحالة الحالية')
                    ->disabled()
                    ->dehydrated(false),
            ]);
    }

    protected function loadVehicleData($vehicleId): void
    {
        if (!$vehicleId) {
            return;
        }

        $vehicle = Vehicle::find($vehicleId);
        if ($vehicle) {
            $currentStatus = match($vehicle->current_status) {
                'available' => 'متاحة',
                'maintenance' => 'تحت الصيانة',
                'assigned' => 'مكلفة/مصروفة',
                'decommissioned' => 'مخردة',
                default => 'غير معروف',
            };

            $this->data['current_status'] = $currentStatus;
        }
    }

    public function save(): void
    {
        $data = $this->form->getState();
        
        DB::transaction(function () use ($data) {
            $vehicle = Vehicle::find($data['vehicle_id']);
            
            if (!$vehicle) {
                Notification::make()
                    ->danger()
                    ->title('خطأ')
                    ->body('المركبة غير موجودة.')
                    ->send();
                return;
            }

            $oldStatus = $vehicle->current_status;
            $newStatus = $data['status'];

            // حفظ تاريخ تغيير الحالة
            \App\Models\VehicleStatusHistory::create([
                'vehicle_id' => $vehicle->id,
                'from_status' => $oldStatus,
                'to_status' => $newStatus,
                'reason' => $data['reason'],
                'changed_by' => Auth::id(),
                'changed_at' => now(),
            ]);

            // تحديث current_status
            $vehicle->update(['current_status' => $newStatus]);

            // إذا كانت الحالة "تحت الصيانة"، إنشاء أمر صيانة
            if ($newStatus === 'maintenance' && $oldStatus !== 'maintenance') {
                \App\Models\MaintenanceWorkOrder::create([
                    'vehicle_id' => $vehicle->id,
                    'wo_type' => 'repair',
                    'opened_at' => now(),
                    'status' => 'open',
                    'description' => $data['reason'],
                    'created_by' => Auth::id(),
                ]);
            }

            Notification::make()
                ->success()
                ->title('تم التحديث بنجاح')
                ->body('تم تحديث حالة المركبة بنجاح.')
                ->send();

            $this->form->fill([
                'vehicle_id' => $data['vehicle_id'], // Keep the selected vehicle
                'status' => null,
                'reason' => null,
                'current_status' => match($newStatus) {
                    'available' => 'متاحة',
                    'maintenance' => 'تحت الصيانة',
                    'assigned' => 'مكلفة/مصروفة',
                    'decommissioned' => 'مخردة',
                    default => 'غير معروف',
                },
            ]);
        });
    }

    public static function getNavigationGroup(): ?string
    {
        return 'المركبات';
    }
}

