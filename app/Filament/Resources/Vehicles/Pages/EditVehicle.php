<?php

namespace App\Filament\Resources\Vehicles\Pages;

use App\Filament\Resources\Vehicles\VehicleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Group;

class EditVehicle extends EditRecord
{
    protected static string $resource = VehicleResource::class;

    public function getFormContentComponent(): Component
    {
        if (! $this->hasFormWrapper()) {
            return Group::make([
                EmbeddedSchema::make('form'),
                $this->getFormActionsContentComponent(),
            ]);
        }

        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler($this->getSubmitFormLivewireMethodName())
            ->extraAttributes(['novalidate' => true])
            ->footer([
                $this->getFormActionsContentComponent(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getValidationMessages(): array
    {
        return [
            'data.military_no.required' => 'يجب إدخال الرقم العسكري.',
            'data.military_no.numeric' => 'الرقم العسكري يجب أن يكون رقماً فقط.',
            'data.civil_plate_no.required' => 'يجب إدخال رقم اللوحة المدنية.',
            'data.civil_plate_no.numeric' => 'رقم اللوحة المدنية يجب أن يكون رقماً فقط.',
            'data.chassis_no.required' => 'يجب إدخال رقم الشاصي.',
            'data.engine_no.required' => 'يجب إدخال رقم المحرك.',
            'data.vehicle_type.required' => 'يجب إدخال نوع المركبة.',
            'data.manufacture_year.numeric' => 'سنة الصنع يجب أن تكون رقماً فقط.',
            'data.horsepower.numeric' => 'القدرة الحصانية يجب أن تكون رقماً فقط.',
            'data.purchase_price.numeric' => 'سعر الشراء يجب أن يكون رقماً فقط.',
            'data.payload_kg.numeric' => 'الحمولة يجب أن تكون رقماً فقط.',
            'data.odometer_value.numeric' => 'قيمة عداد المسافة يجب أن تكون رقماً فقط.',
            'data.operational_status.required' => 'يجب اختيار الحالة التشغيلية.',
            'data.operational_status.in' => 'الحالة التشغيلية المختارة غير صحيحة.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

