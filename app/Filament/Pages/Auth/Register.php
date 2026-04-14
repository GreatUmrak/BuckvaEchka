<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Register as BaseRegister;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Illuminate\Validation\Rules\Password;

class Register extends BaseRegister
{
    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->schema([
                        $this->getNameFormComponent(),
                        $this->getLoginFormComponent(),
                        $this->getFullNameFormComponent(),
                        $this->getPhoneFormComponent(),
                        $this->getEmailFormComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                    ])
                    ->statePath('data'),
            ),
        ];
    }

    protected function getNameFormComponent(): Component
    {
        return TextInput::make('name')
            ->label('Имя')
            ->required()
            ->maxLength(255)
            ->autofocus();
    }

    protected function getLoginFormComponent(): Component
    {
        return TextInput::make('login')
            ->label('Логин')
            ->required()
            ->minLength(6)
            ->regex('/^[а-яА-ЯёЁa-zA-Z0-9]+$/u')
            ->unique('users', 'login')
            ->maxLength(255);
    }

    protected function getFullNameFormComponent(): Component
    {
        return TextInput::make('full_name')
            ->label('ФИО')
            ->required()
            ->regex('/^[а-яА-ЯёЁ\s]+$/u')
            ->maxLength(255);
    }

    protected function getPhoneFormComponent(): Component
    {
        return TextInput::make('phone')
            ->label('Телефон')
            ->required()
            ->regex('/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/')
            ->placeholder('+7(XXX)-XXX-XX-XX')
            ->maxLength(18);
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label('Пароль')
            ->password()
            ->required()
            ->rule(Password::min(6))
            ->dehydrateStateUsing(fn ($state) => bcrypt($state))
            ->same('passwordConfirmation')
            ->autocomplete('new-password');
    }

    protected function getPasswordConfirmationFormComponent(): Component
    {
        return TextInput::make('passwordConfirmation')
            ->label('Подтверждение пароля')
            ->password()
            ->required()
            ->dehydrated(false)
            ->autocomplete('new-password');
    }

    protected function mutateFormDataBeforeRegister(array $data): array
    {
        $data['role'] = 'user';
        
        return $data;
    }
}