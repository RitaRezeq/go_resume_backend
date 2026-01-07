<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JobVacancyResource\Pages;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Modules\Company\app\Models\JobVacancy;


class JobVacancyResource extends Resource
{
    protected static ?string $model = JobVacancy::class;

    protected static ?string $navigationGroup = 'Job Management';

    //protected static ?string $navigationIcon = 'heroicon-o-newspaper';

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
                Tables\Columns\TextColumn::make('id')->label('ID')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('position')->searchable(),
                Tables\Columns\TextColumn::make('status'),
                Tables\Columns\TextColumn::make('company_id')->searchable(),
                Tables\Columns\TextColumn::make('workField.name')->label('Work field'),
                Tables\Columns\TextColumn::make('city.name')->label('city'),
            ])
            ->filters([
                Filter::make('open')->query(fn(Builder $query): Builder => $query->where('status','open')),
                Filter::make('closed')->query(fn(Builder $query): Builder => $query->where('status','closed')),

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
            'index' => Pages\ListJobVacancies::route('/'),
        ];
    }
    public static function getWidgets(): array
    {
        return [
            JobVacancyResource\Widgets\JobVacanciesStats::class,
            JobVacancyResource\Widgets\JobVacancyOverview::class,
        ];
    }
    protected function getHeaderWidgets(): array
    {
        return [
            JobVacancyResource\Widgets\JobVacancyOverview::class,
        ];
    }
}

