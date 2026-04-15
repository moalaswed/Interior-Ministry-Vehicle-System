<?php

namespace App\Filament\Resources\VehicleStatusUpdates\Pages;

use App\Filament\Resources\VehicleStatusUpdates\VehicleStatusUpdateResource;
use App\Models\Vehicle;
use App\Models\VehicleStatusHistory;
use App\Models\MaintenanceWorkOrder;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CreateVehicleStatusUpdate extends Page
{
    protected static string $resource = VehicleStatusUpdateResource::class;

    protected static ?string $title = 'إضافة تحديث حالة';

    public ?array $data = [];

    public function getView(): string
    {
        return 'filament.resources.vehicle-status-updates.pages.create-vehicle-status-update';
    }

    public function mount(): void
    {
        $vehicleId = request()->get('vehicle_id');
        
        $initialData = [];
        
        if ($vehicleId) {
            $vehicle = Vehicle::find($vehicleId);
            if ($vehicle) {
                $initialData['vehicle_id'] = $vehicleId;
                $initialData['current_status_display'] = $this->getStatusLabel($vehicle->current_status);
            }
        }
        
        $this->form->fill($initialData);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Select::make('vehicle_id')
                    ->label('المركبة')
                    ->options(function () {
                        return Vehicle::query()
                            ->get()
                            ->mapWithKeys(function ($vehicle) {
                                $status = $this->getStatusLabel($vehicle->current_status);
                                return [
                                    $vehicle->id => "رقم عسكري: {$vehicle->military_no} - رقم مدني: {$vehicle->civil_plate_no} - الحالة: {$status}"
                                ];
                            });
                    })
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $vehicle = Vehicle::find($state);
                            if ($vehicle) {
                                $set('current_status_display', $this->getStatusLabel($vehicle->current_status));
                            }
                        }
                    }),
                    
                TextInput::make('current_status_display')
                    ->label('الحالة الحالية')
                    ->disabled()
                    ->dehydrated(false),
                    
                Select::make('new_status')
                    ->label('الحالة الجديدة')
                    ->options([
                        'available' => 'متاحة',
                        'maintenance' => 'تحت الصيانة',
                        'assigned' => 'مكلفة/مصروفة',
                        'decommissioned' => 'مخردة',
                    ])
                    ->required(),
                    
                Textarea::make('reason')
                    ->label('السبب')
                    ->rows(3),
            ]);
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
            $newStatus = $data['new_status'];

            // حفظ تاريخ تغيير الحالة
            VehicleStatusHistory::create([
                'vehicle_id' => $vehicle->id,
                'from_status' => $oldStatus,
                'to_status' => $newStatus,
                'reason' => $data['reason'],
                'changed_by' => Auth::id(),
                'changed_at' => now(),
            ]);

            // تحديث حالة المركبة
            $vehicle->update(['current_status' => $newStatus]);

            // إذا كانت الحالة "تحت الصيانة"، إنشاء أمر صيانة
            if ($newStatus === 'maintenance' && $oldStatus !== 'maintenance') {
                MaintenanceWorkOrder::create([
                    'vehicle_id' => $vehicle->id,
                    'wo_type' => 'repair',
                    'opened_at' => now(),
                    'status' => 'open',
                    'description' => $data['reason'],
                    'created_by' => Auth::id(),
                ]);
            }
            
            // إذا كانت الحالة "متاحة"، حذف المركبة من قائمة المركبات المخرده
            if ($newStatus === 'available') {
                \App\Models\VehicleDecommission::where('vehicle_id', $vehicle->id)->delete();
            }

            Notification::make()
                ->success()
                ->title('تم التحديث بنجاح')
                ->body('تم تحديث حالة المركبة بنجاح.')
                ->send();

            $this->redirect(VehicleStatusUpdateResource::getUrl('index'));
        });
    }

    protected function getStatusLabel(string $status): string
    {
        return match ($status) {
            '1' => 'جديدة',
            '2' => 'مستعملة',
            'available' => 'متاحة',
            'maintenance' => 'تحت الصيانة',
            'assigned' => 'مكلفة/مصروفة',
            'decommissioned' => 'مخردة',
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

