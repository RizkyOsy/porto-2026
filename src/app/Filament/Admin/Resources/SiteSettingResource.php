<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?string $modelLabel = 'Site Setting';

    protected static ?string $pluralModelLabel = 'Site Settings';

    protected static ?int $navigationSort = 1;

    protected static bool $shouldRegisterNavigation = true;

    public static function canCreate(): bool
    {
        return SiteSetting::query()->count() === 0;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('General Website')
                    ->schema([
                        Forms\Components\TextInput::make('page_title')
                            ->label('Page Title')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('site_name')
                            ->label('Site Name')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('owner_name')
                            ->label('Owner Name')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('short_name')
                            ->label('Short Name')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('role')
                            ->label('Role')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('logo_icon')
                            ->label('Logo Icon')
                            ->placeholder('</>')
                            ->maxLength(50),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Hero Section')
                    ->schema([
                        Forms\Components\TextInput::make('hero_badge')
                            ->label('Hero Badge')
                            ->placeholder('💻 Fullstack Web Developer')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('hero_title_prefix')
                            ->label('Hero Title Prefix')
                            ->placeholder("Hi, I'm")
                            ->maxLength(255),

                        Forms\Components\TextInput::make('hero_highlight')
                            ->label('Hero Highlight')
                            ->placeholder('Rizky')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('hero_description')
                            ->label('Hero Description')
                            ->rows(4)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('primary_button_text')
                            ->label('Primary Button Text')
                            ->placeholder('View Projects')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('primary_button_url')
                            ->label('Primary Button URL')
                            ->placeholder('#projects')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('secondary_button_text')
                            ->label('Secondary Button Text')
                            ->placeholder('Contact Me')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('secondary_button_url')
                            ->label('Secondary Button URL')
                            ->placeholder('#contact')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('hire_button_text')
                            ->label('Hire Button Text')
                            ->placeholder('Hire Me')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('hire_button_url')
                            ->label('Hire Button URL')
                            ->placeholder('https://wa.me/6289509452079')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Terminal Mockup')
                    ->description('Data ini muncul di box terminal bagian kanan hero.')
                    ->schema([
                        Forms\Components\TextInput::make('terminal_command')
                            ->label('Terminal Command')
                            ->placeholder('$ php artisan portfolio:about')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('code_name')
                            ->label('Terminal Name')
                            ->placeholder('Muhamad Rizky')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('code_role')
                            ->label('Terminal Role')
                            ->placeholder('Fullstack Developer')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('code_stack')
                            ->label('Terminal Stack')
                            ->placeholder('Laravel | MySQL | JavaScript')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('code_focus')
                            ->label('Terminal Focus')
                            ->placeholder('Modern Web Development')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('code_status')
                            ->label('Terminal Status')
                            ->placeholder('Available for Hire 🚀')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Section Titles')
                    ->description('Judul dan subtitle untuk section utama homepage.')
                    ->schema([
                        Forms\Components\TextInput::make('skills_badge')
                            ->label('Skills Badge')
                            ->placeholder('🚀 Tech Stack')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('skills_title')
                            ->label('Skills Title')
                            ->placeholder('Skills & Technologies')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('skills_subtitle')
                            ->label('Skills Subtitle')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('projects_title')
                            ->label('Projects Title')
                            ->placeholder('My Projects')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('projects_subtitle')
                            ->label('Projects Subtitle')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('progress_badge')
                            ->label('Progress Badge')
                            ->placeholder('📊 Project Progress')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('progress_title')
                            ->label('Progress Title')
                            ->placeholder('Current Progress')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('progress_subtitle')
                            ->label('Progress Subtitle')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('contact_title')
                            ->label('Contact Title')
                            ->placeholder('Contact Me')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('contact_subtitle')
                            ->label('Contact Subtitle')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Empty State Texts')
                    ->description('Text yang muncul saat data section masih kosong.')
                    ->schema([
                        Forms\Components\TextInput::make('empty_skill_title')
                            ->label('Empty Skill Title')
                            ->placeholder('Belum ada skill')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('empty_skill_description')
                            ->label('Empty Skill Description')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('empty_project_title')
                            ->label('Empty Project Title')
                            ->placeholder('Belum ada project')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('empty_project_description')
                            ->label('Empty Project Description')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('empty_progress_title')
                            ->label('Empty Progress Title')
                            ->placeholder('Belum ada progress')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('empty_progress_description')
                            ->label('Empty Progress Description')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('empty_contact_title')
                            ->label('Empty Contact Title')
                            ->placeholder('Belum ada contact')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('empty_contact_description')
                            ->label('Empty Contact Description')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('empty_service_title')
                            ->label('Empty Service Title')
                            ->placeholder('Belum ada service')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Footer')
                    ->schema([
                        Forms\Components\TextInput::make('footer_brand')
                            ->label('Footer Brand')
                            ->placeholder('Rizky Portfolio')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('footer_description')
                            ->label('Footer Description')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('copyright_text')
                            ->label('Copyright Text')
                            ->placeholder('© 2026 Rizky Portfolio. All rights reserved.')
                            ->maxLength(255),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('site_name')
                    ->label('Site Name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('owner_name')
                    ->label('Owner')
                    ->searchable(),

                Tables\Columns\TextColumn::make('role')
                    ->label('Role')
                    ->searchable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}