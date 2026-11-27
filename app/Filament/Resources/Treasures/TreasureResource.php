<?php

namespace App\Filament\Resources\Treasures;

use App\Filament\Resources\Treasures\Pages\CreateTreasure;
use App\Filament\Resources\Treasures\Pages\EditTreasure;
use App\Filament\Resources\Treasures\Pages\ListTreasures;
use App\Models\Treasure;
use App\Support\LocalizedUrl;
use App\Support\PublicImage;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

/**
 * The Treasures catalogue in English and Portuguese. Portuguese fields left empty show the English
 * text on the Portuguese site. Studio photos of the existing pieces come from their photo folders
 * (public/images/sildel/treasures/{slug} and treasures-black/{slug}); a new piece can use the
 * photos uploaded here until its studio photos are added.
 */
class TreasureResource extends Resource
{
    protected static ?string $model = Treasure::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $navigationLabel = 'Treasures (Products)';

    protected static ?string $modelLabel = 'piece';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'slug';

    public static function getRecordTitle(?\Illuminate\Database\Eloquent\Model $record): string
    {
        return $record?->content['en']['name'] ?? $record?->slug ?? '';
    }

    public static function form(Schema $schema): Schema
    {
        $care = collect(config('treasures.care'))
            ->mapWithKeys(fn (array $group, string $key) => [$key => $group['title'].': '.Str::limit($group['lines'][0] ?? '', 60)])
            ->all();

        return $schema->components([
            Section::make('Piece')
                ->columns(3)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('slug')
                        ->label('Web address (slug)')
                        ->helperText('e.g. leaf-golden. Must match the photo folder name for existing pieces.')
                        ->required()
                        ->maxLength(120)
                        ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                        ->unique(ignoreRecord: true),
                    Select::make('category')->options(config('treasures.categories.en'))->required(),
                    Select::make('type')->label('What it is')->options(config('treasures.types.en'))->searchable(),
                    TextInput::make('family')->helperText('Pieces with the same family are suggested together, e.g. shale.')->maxLength(60),
                    TextInput::make('position')->label('Order in the catalogue')->numeric()->default(fn () => (int) Treasure::max('position') + 1),
                    Select::make('tag_tone')->label('Tag colour')->options(['gold' => 'Gold', 'sage' => 'Sage green'])->placeholder('Gold'),
                    Grid::make(4)->columnSpanFull()->schema([
                        Toggle::make('published')->default(true)->helperText('Off hides it from the site.'),
                        Toggle::make('featured')->helperText('Black studio photo in the home collection.'),
                        Toggle::make('exclusive')->helperText('Shows "Unique & Exclusive".'),
                        Toggle::make('origin')->helperText('Adds the note on the cork\'s air bubble.'),
                    ]),
                    CheckboxList::make('care')->label('Care instructions shown on the page')->options($care)->columns(2)->columnSpanFull(),
                    FileUpload::make('photos')
                        ->label('Photos for a new piece')
                        ->helperText('Only used when the piece has no studio photo folder yet. Real photos only, JPG or WebP, max 5 MB each; drag to reorder, the first is the card photo.')
                        ->disk('uploads')
                        ->directory('uploads/treasures')
                        ->visibility('public')
                        ->multiple()
                        ->reorderable()
                        ->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(5120)
                        ->columnSpanFull(),
                ]),
            Tabs::make('Languages')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('English')->schema(self::copyFields('en', required: true)),
                    Tab::make('Português')->schema(self::copyFields('pt', required: false)),
                ]),
        ]);
    }

    /**
     * The per-language fields, stored in content.{locale}.
     *
     * @return list<\Filament\Forms\Components\Field>
     */
    private static function copyFields(string $locale, bool $required): array
    {
        $key = "content.$locale";
        $hint = $required ? null : 'Leave empty to show the English text.';

        return [
            TextInput::make("$key.name")
                ->label('Name')
                ->required($required)
                ->maxLength(80)
                ->helperText($required ? 'Product names usually stay the same in both languages.' : $hint)
                ->live(onBlur: true)
                ->afterStateUpdated(function (?string $state, Set $set, $get, string $operation) use ($locale) {
                    if ($locale === 'en' && $operation === 'create' && blank($get('slug'))) {
                        $set('slug', Str::slug((string) $state));
                    }
                }),
            Textarea::make("$key.summary")->label('Summary: what it is, its size, how it is used')->rows(2)->maxLength(300)->helperText($hint),
            TextInput::make("$key.material")->label('Material')->required($required)->maxLength(120)->helperText('e.g. Authentic cork and white marble'),
            TextInput::make("$key.tag")->label('Tag on the card')->maxLength(40)->helperText('e.g. Gold Edition, Different sizes. Optional.'),
            Textarea::make("$key.lead")->label('Lead sentence (large italic line)')->rows(2)->maxLength(300),
            Repeater::make("$key.description")
                ->label('Description')
                ->simple(Textarea::make('paragraph')->rows(3)->required())
                ->addActionLabel('Add a paragraph')
                ->defaultItems(0)
                ->reorderable(),
            Repeater::make("$key.measures")
                ->label('Measurements (one line each)')
                ->simple(TextInput::make('line')->required()->maxLength(120))
                ->helperText('e.g. W 38 x D 61 x H 31 cm, then the same in inches.')
                ->addActionLabel('Add a line')
                ->defaultItems(0)
                ->reorderable(),
            TextInput::make("$key.weight")->label('Weight')->maxLength(40),
            TextInput::make("$key.includes")->label('Included / not included')->maxLength(200),
            TextInput::make("$key.variants")->label('Other sizes or versions')->maxLength(200),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                ImageColumn::make('thumb')
                    ->label('')
                    ->disk('uploads')
                    ->imageHeight(52)
                    ->getStateUsing(function (Treasure $record): ?string {
                        $card = 'images/sildel/treasures/'.$record->slug.'/card.webp';

                        return PublicImage::exists($card) ? $card : ($record->photos[0] ?? null);
                    }),
                TextColumn::make('content.en.name')->label('Name')->searchable(query: fn ($query, string $search) => $query->where('content', 'like', "%$search%")->orWhere('slug', 'like', "%$search%")),
                TextColumn::make('category')->formatStateUsing(fn (string $state) => config("treasures.categories.en.$state", $state))->badge(),
                TextColumn::make('type')->formatStateUsing(fn (?string $state) => config("treasures.types.en.$state", $state))->toggleable(),
                IconColumn::make('featured')->boolean()->toggleable(),
                ToggleColumn::make('published'),
            ])
            ->filters([
                SelectFilter::make('category')->options(config('treasures.categories.en')),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('View on site')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Treasure $record) => LocalizedUrl::route('treasures.show', ['slug' => $record->slug], 'en'))
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTreasures::route('/'),
            'create' => CreateTreasure::route('/create'),
            'edit' => EditTreasure::route('/{record}/edit'),
        ];
    }
}
