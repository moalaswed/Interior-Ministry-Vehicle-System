<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('الاسم')
                    ->required()
                    ->validationMessages(['required' => 'حقل الاسم مطلوب.']),
                TextInput::make('email')
                    ->label('البريد الإلكتروني')
                    ->email()
                    ->required()
                    ->unique(table: User::class, ignoreRecord: true)
                    ->validationMessages([
                        'required' => 'حقل البريد الإلكتروني مطلوب.',
                        'email' => 'عنوان البريد الالكتروني غير صالح',
                        'unique' => 'هذا الحساب موجود بالفعل.',
                    ]),
                DateTimePicker::make('email_verified_at')
                    ->label('تاريخ تفعيل البريد'),
                TextInput::make('password')
                    ->label('كلمة المرور')
                    ->password()
                    ->dehydrated(fn(?string $state) => filled($state))
                    ->hiddenOn('create'),
                TextInput::make('password_confirmation')
                    ->label('كلمة المرور الافتراضية')
                    ->disabled()
                    ->placeholder('سيتم تعيين كلمة المرور الافتراضية: 00000')
                    ->visibleOn('create'),

                Select::make('role')
                    ->label('الدور')
                    ->required()
                    ->options(function () {
                        $currentRecordId = request()->route('record');
                        $hasSuperAdmin = \App\Models\User::where('role', 'SuperAdmin')
                            ->when($currentRecordId, fn($query) => $query->where('id', '!=', $currentRecordId))
                            ->exists();

                        $options = [
                            'Manager' => 'مدير',
                            'User' => 'مستخدم',
                        ];

                        // Only show SuperAdmin option if there's no existing SuperAdmin or if this user is already SuperAdmin
                        if (!$hasSuperAdmin || ($currentRecordId && \App\Models\User::find($currentRecordId)?->role === 'SuperAdmin')) {
                            $options = ['SuperAdmin' => 'مدير عام'] + $options;
                        }

                        return $options;
                    })
                    ->default('User')
                    ->validationAttribute('الدور')
                    ->rules([
                        'required',
                        'in:SuperAdmin,Manager,User',
                        function ($attribute, $value, $fail) {
                            if ($value === 'SuperAdmin') {
                                $existingSuperAdmin = \App\Models\User::where('role', 'SuperAdmin')
                                    ->where('id', '!=', request()->route('record') ?? 0)
                                    ->exists();

                                if ($existingSuperAdmin) {
                                    $fail('يوجد بالفعل مستخدم لديه دور المدير العام. يمكن وجود مدير عام واحد فقط.');
                                }
                            }
                        }
                    ])
                    ->validationMessages([
                        'required' => 'حقل الدور مطلوب.',
                        'in' => 'الدور المختار غير صحيح.',
                    ])
                    ->helperText(function () {
                        $hasSuperAdmin = \App\Models\User::where('role', 'SuperAdmin')
                            ->when(request()->route('record'), fn($query) => $query->where('id', '!=', request()->route('record')))
                            ->exists();

                        if ($hasSuperAdmin) {
                            return 'اختر الدور المناسب لهذا المستخدم. ملاحظة: يوجد بالفعل مدير عام في النظام.';
                        }

                        return 'اختر الدور المناسب لهذا المستخدم.';
                    }),
            ]);
    }
}
