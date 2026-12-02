<?php

namespace App\Filament\Desk;

use App\Filament\Desk\LaneCardResource\Pages;
use App\Models\LaneCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LaneCardResource extends Resource
{
    protected static ?string $model = LaneCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-view-columns';

    protected static ?string $navigationLabel = 'Lanes';

    protected static ?string $modelLabel = 'Personal Kanban';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('card')->label('Card')->required()->maxLength(180),
                Forms\Components\Select::make('lane')->label('Lane')->options(['backlog' => 'Backlog', 'doing' => 'Doing', 'done' => 'Done'])->required(),
                Forms\Components\Toggle::make('wip_ok')->label('Within doing limit'),
                Forms\Components\Textarea::make('pull_note')->label('Why pulled')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('card')->label('Card')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lane')->label('Lane')->badge()->searchable(),
                Tables\Columns\IconColumn::make('wip_ok')->label('Within doing limit')->boolean(),
                Tables\Columns\TextColumn::make('pull_note')->label('Why pulled')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
