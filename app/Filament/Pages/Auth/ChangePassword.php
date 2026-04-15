<?php

namespace App\Filament\Pages\Auth;

use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class ChangePassword extends Page
{
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'auth/change-password';

    public ?array $data = [];

    public function mount(): void
    {
        if (!auth()->user()->needsPasswordChange()) {
            $this->redirectToPanelDashboard();
            return;
        }

        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('password')
                    ->label('كلمة المرور الجديدة')
                    ->password()
                    ->required()
                    ->minLength(8)
                    ->different('current_password')
                    ->same('password_confirmation')
                    ->validationMessages([
                        'different' => 'يجب أن تكون كلمة المرور الجديدة مختلفة عن كلمة المرور الحالية.',
                        'same' => 'كلمة المرور الجديدة وتأكيد كلمة المرور غير متطابقين.',
                    ]),
                    
                TextInput::make('password_confirmation')
                    ->label('تأكيد كلمة المرور الجديدة')
                    ->password()
                    ->required()
                    ->dehydrated(false),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $user = auth()->user();
        
        // Update password and mark as changed
        $user->update([
            'password' => Hash::make($data['password']),
            'password_changed_at' => now(),
        ]);

        Notification::make()
            ->success()
            ->title('تم تغيير كلمة المرور بنجاح')
            ->send();

        $this->redirectToPanelDashboard();
    }

    protected function redirectToPanelDashboard(): void
    {
        try {
            $panel = Filament::getCurrentPanel();
            $path = $panel ? '/' . $panel->getPath() : '/admin';
            redirect()->intended($path);
        } catch (\Throwable $e) {
            redirect()->intended('/admin');
        }
    }

    public function getTitle(): string
    {
        return 'تغيير كلمة المرور';
    }

    public function getHeading(): string
    {
        return 'يجب عليك تغيير كلمة المرور الافتراضية';
    }

    public function getSubheading(): ?string
    {
        return 'لأسباب أمنية، يرجى تغيير كلمة المرور الافتراضية الخاصة بك.';
    }

    public function getView(): string
    {
        return 'filament.pages.auth.change-password';
    }
}
