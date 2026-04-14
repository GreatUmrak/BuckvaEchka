<?php

namespace App\Filament\Pages;

use App\Models\BookCard;
use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class CreateCard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-plus-circle';
    protected static ?string $navigationLabel = 'Создать заявку';
    protected static ?string $title = 'Новая заявка на книгу';
    
    protected static string $view = 'filament.pages.create-card';
    
    public ?array $data = [];
    
    public function mount(): void
    {
        $this->form->fill();
    }
    
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Информация о книге')
                    ->schema([
                        Forms\Components\TextInput::make('author')
                            ->required()
                            ->label('Автор')
                            ->maxLength(255),
                            
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->label('Название')
                            ->maxLength(255),
                            
                        Forms\Components\Select::make('type')
                            ->options([
                                'share' => '📤 Готов поделиться',
                                'want' => '📥 Хочу в свою библиотеку',
                            ])
                            ->required()
                            ->label('Тип заявки')
                            ->native(false),
                            
                        Forms\Components\TextInput::make('publisher')
                            ->label('Издательство')
                            ->maxLength(255),
                            
                        Forms\Components\TextInput::make('year')
                            ->numeric()
                            ->label('Год издания'),
                            
                        Forms\Components\Select::make('binding')
                            ->options([
                                'hard' => 'Твердый',
                                'soft' => 'Мягкий',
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
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }
    
    public function create(): void
    {
        $data = $this->form->getState();
        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';
        
        BookCard::create($data);
        
        Notification::make()
            ->title('✅ Заявка отправлена на модерацию!')
            ->success()
            ->send();
            
        $this->redirect(MyCards::getUrl());
    }

    // Показать только обычным пользователям
public static function shouldRegisterNavigation(): bool
{
    $user = Auth::user();
    return $user->role === 'user' && $user->email !== 'admin@bookworm.local';
}
}