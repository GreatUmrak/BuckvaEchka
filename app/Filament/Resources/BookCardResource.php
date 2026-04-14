<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookCardResource\Pages;
use App\Models\BookCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Tables;
use Filament\Tables\Table;

class BookCardResource extends Resource
{
    protected static ?string $model = BookCard::class;
protected static ?string $navigationLabel = '📚 Все заявки';
protected static ?string $pluralModelLabel = 'заявки на книги';
protected static ?string $modelLabel = 'заявка на книгу';
protected static ?string $navigationGroup = '📚 Каталог';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('Пользователь'),
                    
                Forms\Components\TextInput::make('author')
                    ->required()
                    ->label('Автор книги')
                    ->maxLength(255),
                    
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->label('Название книги')
                    ->maxLength(255),
                    
                Forms\Components\Select::make('type')
                    ->options([
                        'share' => 'Готов поделиться',
                        'want' => 'Хочу в свою библиотеку',
                    ])
                    ->required()
                    ->label('Тип заявки')
                    ->native(false),
                    
                Forms\Components\TextInput::make('publisher')
                    ->label('Издательство')
                    ->maxLength(255),
                    
                Forms\Components\TextInput::make('year')
                    ->numeric()
                    ->label('Год издания')
                    ->minValue(1000)
                    ->maxValue(date('Y')),
                    
                Forms\Components\Select::make('binding')
                    ->options([
                        'hard' => 'Твердый переплет',
                        'soft' => 'Мягкий переплет',
                    ])
                    ->label('Переплет')
                    ->native(false),
                    
                Forms\Components\Select::make('condition')
                    ->options([
                        'ideal' => 'Идеальное',
                        'normal' => 'Нормальное',
                        'bad' => 'Требует внимания',
                        'trash' => 'Годится подпирать ножку стола',
                    ])
                    ->label('Состояние')
                    ->native(false),
                    
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'На модерации',
                        'approved' => 'Опубликовано',
                        'rejected' => 'Отклонено',
                        'archived' => 'В архиве',
                    ])
                    ->required()
                    ->label('Статус')
                    ->default('pending')
                    ->native(false),
                    
                Forms\Components\Textarea::make('reject_reason')
                    ->label('Причина отклонения')
                    ->visible(fn ($get) => $get('status') === 'rejected')
                    ->maxLength(65535),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('user.name')->label('Пользователь')->searchable(),
                Tables\Columns\TextColumn::make('author')->label('Автор')->searchable(),
                Tables\Columns\TextColumn::make('title')->label('Название')->searchable(),
                Tables\Columns\TextColumn::make('type')->label('Тип')->badge(),
                Tables\Columns\TextColumn::make('status')->label('Статус')->badge(),
                Tables\Columns\TextColumn::make('created_at')->label('Создана')->dateTime('d.m.Y H:i'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'На модерации',
                        'approved' => 'Опубликовано',
                        'rejected' => 'Отклонено',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                
                Tables\Actions\Action::make('approve')
                    ->label('Одобрить')
                    ->color('success')
                    ->visible(fn (BookCard $record) => $record->status === 'pending')
                    ->action(function (BookCard $record) {
                        $record->status = 'approved';
                        $record->save();
                        Notification::make()->title('Одобрено!')->success()->send();
                    }),
                    
                Tables\Actions\Action::make('reject')
                    ->label('Отклонить')
                    ->color('danger')
                    ->visible(fn (BookCard $record) => $record->status === 'pending')
                    ->form([
                        Forms\Components\Textarea::make('reject_reason')
                            ->label('Причина отклонения')
                            ->required(),
                    ])
                    ->action(function (BookCard $record, array $data) {
                        $record->status = 'rejected';
                        $record->reject_reason = $data['reject_reason'];
                        $record->save();
                        Notification::make()->title('Отклонено!')->danger()->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    // Скрыть ресурс из навигации для обычных пользователей
    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()->role === 'admin' || Auth::user()->email === 'admin@bookworm.local';
    }

    // Запретить доступ обычным пользователям
    public static function canViewAny(): bool
    {
        return Auth::user()->role === 'admin' || Auth::user()->email === 'admin@bookworm.local';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookCards::route('/'),
            'create' => Pages\CreateBookCard::route('/create'),
            'edit' => Pages\EditBookCard::route('/{record}/edit'),
        ];
    }
}