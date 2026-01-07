<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanyResource\Pages;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Modules\Company\app\Models\Company;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationGroup = 'User Management';

    //protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.id')->label('ID')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('user.full_name')->label('Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.email')->label('Email')
                    ->copyable()
                    ->icon('heroicon-o-document-duplicate')
                    ->copyMessage('Email address copied'),
                Tables\Columns\TextColumn::make('user.mobile')->label('Mobile')
                    ->copyable()
                    ->icon('heroicon-o-document-duplicate')
                    ->copyMessage('mobile number copied')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.workField.name')->label('Work field'),
                Tables\Columns\TextColumn::make('user.city.name')->label('city'),
                Tables\Columns\ToggleColumn::make('user.is_blocked')->label('Blocked'),

            ])
            ->filters([
                Filter::make('blocked')->query(fn(Builder $query): Builder => $query->whereHas('user', function ($q2) {
                    return $q2->where('is_blocked', true);
                }))
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }


    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
        ];
    }
}
