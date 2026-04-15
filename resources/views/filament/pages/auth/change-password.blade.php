<x-filament-panels::page>
    <form wire:submit.prevent="save" class="space-y-4">
        {{ $this->form }}

        <x-filament::button type="submit">
            تغيير كلمة المرور
        </x-filament::button>
    </form>
</x-filament-panels::page>
