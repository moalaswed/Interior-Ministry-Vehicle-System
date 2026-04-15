@php
    $state = $getRecord()->details;
    $action = $getRecord()->action;
@endphp

<div class="text-sm">
    @if(is_array($state))
        @if($action === 'Update' && isset($state['changes']) && isset($state['original']))
            <div class="overflow-x-auto border rounded-lg dark:border-gray-700">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-2">Attribute</th>
                            <th class="px-4 py-2 text-red-500">Old Value</th>
                            <th class="px-4 py-2 text-green-500">New Value</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($state['changes'] as $key => $newValue)
                            <tr class="bg-white dark:bg-gray-900">
                                <td class="px-4 py-2 font-medium text-gray-900 dark:text-white">
                                    {{ str($key)->title()->replace('_', ' ') }}
                                </td>
                                <td class="px-4 py-2 text-red-400 break-all">
                                    {{ is_array($state['original'][$key] ?? '') ? json_encode($state['original'][$key] ?? '') : ($state['original'][$key] ?? '-') }}
                                </td>
                                <td class="px-4 py-2 text-green-400 break-all">
                                    {{ is_array($newValue) ? json_encode($newValue) : $newValue }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            {{-- For Create, Delete, etc. --}}
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                @foreach($state as $key => $value)
                    <div class="flex flex-col border p-2 rounded dark:border-gray-700">
                        <span class="text-xs text-gray-500 uppercase">{{ str($key)->title()->replace('_', ' ') }}</span>
                        <span class="font-medium dark:text-gray-200 break-all">
                            {{ is_array($value) ? json_encode($value) : $value }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    @elseif($state)
        <pre
            class="whitespace-pre-wrap font-mono text-xs">{{ json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
    @else
        <span class="text-gray-400 italic">No details available</span>
    @endif
</div>