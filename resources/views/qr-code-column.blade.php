@php
    $url = $getQrUrl();
    $pdfUrl = $getPdfUrl();
    $showInModal = $shouldShowInModal();
    $buttonLabel = $getButtonLabel();
    $title = $getTitle();
    $qrCode = $getQrCode();
@endphp

<div class="filament-tables-qr-code-column">
    @if($url && $qrCode)
        @if($showInModal)
            @if($pdfUrl)
                <x-filament::button
                    size="sm"
                    tag="a"
                    :href="$pdfUrl"
                    target="_blank"
                    x-on:click.stop
                >
                    {{ $buttonLabel }}
                </x-filament::button>
            @else
                <x-filament::button
                    size="sm"
                    x-on:click.stop.prevent
                    wire:click.stop="$dispatch('open-modal', { id: 'qr-code-modal-{{ $getRecord()->getKey() }}' })"
                >
                    {{ $buttonLabel }}
                </x-filament::button>
            @endif

            @if(! $pdfUrl)
                <x-filament::modal
                    id="qr-code-modal-{{ $getRecord()->getKey() }}"
                    width="md"
                >
                    <x-slot name="heading">
                        {{ $title ?? 'QR Code' }}
                    </x-slot>

                    <div class="flex flex-col items-center justify-center gap-4 p-4">
                        <div class="qr-code-container bg-white p-4 rounded-lg">
                            {!! $qrCode !!}
                        </div>

                        <div class="text-sm text-gray-600 dark:text-gray-400 break-all text-center">
                            {{ $url }}
                        </div>

                        <div class="flex gap-2">
                            <x-filament::button
                                size="sm"
                                color="primary"
                                tag="a"
                                :href="$pdfUrl"
                                target="_blank"
                                x-on:click.stop
                            >
                                Open PDF
                            </x-filament::button>

                            <x-filament::button
                                size="sm"
                                color="gray"
                                tag="a"
                                :href="$url"
                                target="_blank"
                                x-on:click.stop
                            >
                                Open URL
                            </x-filament::button>
                        </div>
                    </div>
                </x-filament::modal>
            @endif
        @else
            <div class="inline-flex items-center gap-2">
                <div class="qr-code-container bg-white p-2 rounded">
                    {!! $qrCode !!}
                </div>
            </div>
        @endif
    @else
        <span class="text-sm text-gray-400 dark:text-gray-600">
            No URL available
        </span>
    @endif
</div>
