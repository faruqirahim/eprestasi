<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Auth\Login as BaseLogin;

class CustomLogin extends BaseLogin
{
    protected static string $layout = 'filament.layouts.auth';
    protected static string $view = 'filament.pages.auth.login';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                $this->getLoginFormComponent(),
                $this->getPasswordFormComponent()->extraInputAttributes(['name' => 'password', 'tabindex' => 2]),
                $this->getRememberFormComponent()->extraInputAttributes(['name' => 'remember']),
            ])
            ->statePath('data');
    }

    protected function getLoginFormComponent(): Component
    {
        return TextInput::make('login')
            ->label('Katanama atau Emel')
            ->placeholder('Cth: admin / zaimi / admin@eprestasi.gov.my')
            ->required()
            ->autocomplete('username')
            ->autofocus()
            ->extraInputAttributes(['name' => 'login', 'tabindex' => 1]);
    }

    protected function getCredentialsFromFormData(array $data): array
    {
        $login = trim($data['login'] ?? '');
        $type = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        return [
            $type => $login,
            'password' => $data['password'],
        ];
    }
}
