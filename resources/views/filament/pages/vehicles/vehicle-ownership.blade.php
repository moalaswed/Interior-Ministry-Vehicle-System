<x-filament-panels::page>
    <div class="space-y-6">
        <x-filament::section>
            <x-slot name="heading">
                📝 نموذج تسجيل التمليك
            </x-slot>

            <p class="text-sm text-gray-600 dark:text-gray-300">
                أدخل بيانات المركبة، اسم المالك المدون في الوثيقة، وقيمة التمليك الرسمية.
            </p>

            {{ $this->form }}

            <div class="mt-6">
                <x-filament::button wire:click="submitOwnership" color="success">
                    حفظ بيانات التمليك
                </x-filament::button>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>

