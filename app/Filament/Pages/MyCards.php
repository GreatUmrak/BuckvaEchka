<?php

namespace App\Filament\Pages;

use App\Models\BookCard;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;

class MyCards extends Page implements HasTable
{
    use InteractsWithTable;
    
    protected static ?string $navigationIcon = 'heroicon-o-bookmark';
    protected static ?string $navigationLabel = 'Мои карточки';
    protected static ?string $title = 'Мои карточки книг';
    
    protected static string $view = 'filament.pages.books-table';
    
    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();
        return $user && $user->role === 'user' && $user->email !== 'admin@bookworm.local';
    }
    
    public function table(Table $table): Table
    {
        return $table
            ->query(BookCard::where('user_id', Auth::id()))
            ->columns([
                Tables\Columns\TextColumn::make('author')
                    ->label('Автор')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('title')
                    ->label('Название')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('type')
                    ->label('Тип')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'share' => '📤 Отдаю',
                        'want' => '📥 Ищу',
                        default => $state,
                    }),
                    
                Tables\Columns\TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'pending' => '🕐 На модерации',
                        'approved' => '✅ Опубликовано',
                        'rejected' => '❌ Отклонено',
                        'archived' => '📁 В архиве',
                        default => 'Неизвестно',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'archived' => 'gray',
                        default => 'gray',
                    }),
                    
                Tables\Columns\TextColumn::make('reject_reason')
                    ->label('Причина отказа')
                    ->visible(fn ($record) => $record && $record->status === 'rejected'),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создана')
                    ->dateTime('d.m.Y H:i'),
            ])
            ->actions([
                Tables\Actions\Action::make('archive')
                    ->label('В архив')
                    ->icon('heroicon-o-archive-box')
                    ->visible(fn ($record) => $record && !in_array($record->status, ['archived', 'rejected']))
                    ->requiresConfirmation()
                    ->modalHeading('Переместить в архив?')
                    ->modalDescription('Карточка будет перемещена в архив и скрыта из активных.')
                    ->action(function (BookCard $record) {
                        $record->status = 'archived';
                        $record->save();
                        Notification::make()
                            ->title('📁 Перемещено в архив')
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }
}