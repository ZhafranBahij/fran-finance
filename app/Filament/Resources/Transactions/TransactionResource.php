<?php

namespace App\Filament\Resources\Transactions;

use App\Filament\Resources\Transactions\Pages\ManageTransactions;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\ChartOfAccount;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
// use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\Summarizers\Sum;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                        TextInput::make('number_transaction')
                            ->label('Transaction Number')
                            ->required(),
                        DatePicker::make('date')
                            ->label('Transaction Date')
                            ->required()
                            ->default(now()),
                        Textarea::make('description')
                            ->label('Description')
                            ->rows(3)
                            ->columnSpanFull(),
                        Repeater::make('transactionDetails')
                            ->relationship('transactionDetails')
                            ->label('Transaction Details')
                            ->schema([
                                Select::make('coa_id')
                                    ->label('Chart of Accounts')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->getOptionLabelUsing(function ($value) {
                                        return ChartOfAccount::find($value)?->name ?? '';
                                    })
                                    ->columnSpan(3),
                                TextInput::make('description')
                                    ->label('Detail Description')
                                    ->columnSpan(3),
                                TextInput::make('debit')
                                    ->label('Debit')
                                    ->numeric()
                                    ->default(0)
                                    ->prefix('IDR')
                                    ->columnSpan(3),
                                TextInput::make('credit')
                                    ->label('Credit')
                                    ->numeric()
                                    ->default(0)
                                    ->prefix('IDR')
                                    ->columnSpan(3),
                            ])
                            ->columns(12)
                            ->collapsible()
                            ->itemLabel(function (array $state): ?string {
                                $coa = ChartOfAccount::find($state['coa_id'] ?? null);
                                return $coa ? $coa->name : 'New Transaction Detail';
                            })
                            ->addActionLabel('Add Transaction Detail')
                            ->reorderableWithButtons()
                            ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number_transaction')
                    ->label('Transaction Number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('date')
                    ->label('Transaction Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Description')
                    ->searchable()
                    ->limit(50),
                TextColumn::make('transactionDetails_count')
                    ->label('Details Count')
                    ->counts('transactionDetails')
                    ->sortable(),
                TextColumn::make('total_debit')
                    ->label('Total Debit')
                    ->money('IDR')
                    ->getStateUsing(function ($record) {
                        return $record->transactionDetails->sum('debit');
                    })
                    ->sortable(),
                TextColumn::make('total_credit')
                    ->label('Total Credit')
                    ->money('IDR')
                    ->getStateUsing(function ($record) {
                        return $record->transactionDetails->sum('credit');
                    })
                    ->sortable(),
                TextColumn::make('createdBy.name')
                    ->label('Created By')
                    ->searchable()
                    ->sortable()
                    ->placeholder('System'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTransactions::route('/'),
        ];
    }
}
