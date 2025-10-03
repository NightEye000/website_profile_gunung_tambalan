<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SejarahResource\Pages;
use App\Models\Sejarah;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SejarahResource extends Resource
{
    protected static ?string $navigationLabel = 'Sejarah'; 
    
    protected static ?string $model = Sejarah::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('judul')
                    ->required()
                    ->maxLength(255),
                
                RichEditor::make('isi')
                    ->required()
                    ->columnSpan('full'),

                FileUpload::make('gambar')
                    ->label('Gambar (Opsional)')
                    ->disk('public')
                    ->directory('sejarah-images')
                    ->image()
                    ->columnSpan('full'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('gambar')
                    ->label('Foto'),

                TextColumn::make('judul')
                    ->searchable(),
            ])
            ->filters([
                //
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
    
    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSejarah::route('/'),
            'create' => Pages\CreateSejarah::route('/create'),
            'edit' => Pages\EditSejarah::route('/{record}/edit'),
        ];
    }

    public static function getNavigationUrl(): string
    {
        // Temukan entri sejarah pertama, atau buat jika tidak ada
        $sejarah = Sejarah::first();
        if ($sejarah) {
            // Jika ada, arahkan ke halaman edit
            return static::getUrl('edit', ['record' => $sejarah->id]);
        }
        // Jika belum ada, arahkan ke halaman buat
        return static::getUrl('create');
    }

    public static function canCreate(): bool
    {
        // Hanya izinkan pembuatan jika belum ada entri sejarah
        return Sejarah::count() === 0;
    }

    public static function canDelete(Model $record): bool
    {
        // Nonaktifkan tombol hapus
        return false;
    }

    public static function canDeleteAny(): bool
    {
        // Nonaktifkan bulk delete
        return false;
    }
}