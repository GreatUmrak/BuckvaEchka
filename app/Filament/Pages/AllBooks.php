<?php

namespace App\Filament\Pages;

use App\Models\BookCard;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;

class AllBooks extends Page implements HasTable
{
    use InteractsWithTable;
    
    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';
    protected static ?string $navigationLabel = 'Все книги';
    protected static ?string $title = 'Доступные книги';
    
    protected static string $view = 'filament.pages.books-table';
    
    public function table(Table $table): Table
    {
        return $table
            ->query(BookCard::where('status', 'approved'))
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label('Владелец'),
                Tables\Columns\TextColumn::make('author')->label('Автор')->searchable(),
                Tables\Columns\TextColumn::make('title')->label('Название')->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Тип')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'share' => '📤 Отдаёт',
                        'want' => '📥 Ищет',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('created_at')->label('Добавлена')->dateTime('d.m.Y'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    // Показать только обычным пользователям
public static function shouldRegisterNavigation(): bool
{
    $user = Auth::user();
    return $user->role === 'user' && $user->email !== 'admin@bookworm.local';
}
}