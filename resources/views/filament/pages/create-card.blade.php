<x-filament-panels::page>
    <form wire:submit="create" class="max-w-2xl">
        {{ $this->form }}
        
        <div class="mt-6 flex gap-3">
            <button type="submit" class="fi-btn bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-500">
                Отправить на модерацию
            </button>
            <a href="{{ \App\Filament\Pages\MyCards::getUrl() }}" class="fi-btn bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300">
                Отмена
            </a>
        </div>
    </form>
</x-filament-panels::page>