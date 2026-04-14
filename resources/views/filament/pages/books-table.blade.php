<x-filament-panels::page>
    <div class="space-y-4">
        @if(request()->route()->getName() !== 'filament.admin.pages.my-cards')
        <div class="flex justify-end">
            <a href="{{ \App\Filament\Resources\BookCardResource::getUrl('create') }}" 
               class="fi-btn relative group overflow-hidden rounded-lg bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500">
                + Создать заявку
            </a>
        </div>
        @endif
        
        {{ $this->table }}
    </div>
</x-filament-panels::page>