@if($path)
    <div class="flex flex-col flex-wrap gap-2">
        <div class="flex-1 min-w-0">
            <span class="text-sm text-gray-600 truncate block" title="{{ $filename }}">
                {{ $filename }}
            </span>
        </div>
        <div class="flex-shrink-0">
            <x-filament::button
                size="xs"
                color="primary"
                tag="a"
                href="{{ route('credit-application.download', ['path' => $path]) }}"
                icon="heroicon-o-arrow-down-tray"
            >
                Download
            </x-filament::button>
        </div>
    </div>
@else
    <span class="text-sm text-gray-500">No file uploaded</span>
@endif
