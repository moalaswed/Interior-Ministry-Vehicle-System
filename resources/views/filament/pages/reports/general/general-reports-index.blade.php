<x-filament-panels::page>
    @push('styles')
    <style>
        .pdf-export-button {
            background: linear-gradient(to right, #ef4444, #8b5cf6) !important;
            border: 2px solid white !important;
            border-radius: 9999px !important;
            color: white !important;
            font-weight: 600 !important;
            padding: 0.5rem 1.5rem !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
            transition: all 0.3s ease !important;
        }
        
        .pdf-export-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
            background: linear-gradient(to right, #f87171, #a78bfa) !important;
        }
        
        .pdf-export-button svg {
            color: white !important;
        }
    </style>
    @endpush
    
    <div class="space-y-6">
        <div class="text-center py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                تقارير عامة
            </h2>
            <p class="text-gray-600 dark:text-gray-400 text-sm">
                عرض وإدارة جميع التقارير
            </p>
        </div>

        {{ $this->table }}
    </div>
</x-filament-panels::page>
