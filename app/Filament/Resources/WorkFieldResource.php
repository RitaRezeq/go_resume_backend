<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WorkFieldResource\Pages;

use Filament\Forms\Components\BelongsToSelect;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Modules\Core\app\Models\WorkField;

class WorkFieldResource extends Resource
{
    use Translatable;

    protected static ?string $model = WorkField::class;

    protected static ?string $navigationGroup = 'Job Management';

   // protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    public static function getTranslatableLocales(): array
    {
        return ['en', 'ar'];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')->autofocus()->required(),
                FileUpload::make('icon')->image()->acceptedFileTypes(['image/svg+xml']),
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                ImageColumn::make('icon')
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListWorkFields::route('/'),
            'create' => Pages\CreateWorkField::route('/create'),
            'edit' => Pages\EditWorkField::route('/{record}/edit'),
        ];
    }
}
