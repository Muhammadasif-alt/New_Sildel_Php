<?php

namespace App\Filament\Resources\JournalArticles;

use App\Filament\Resources\JournalArticles\Pages\CreateJournalArticle;
use App\Filament\Resources\JournalArticles\Pages\EditJournalArticle;
use App\Filament\Resources\JournalArticles\Pages\ListJournalArticles;
use App\Models\JournalArticle;
use App\Support\LocalizedUrl;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

/**
 * Journal (blog) articles in English and Portuguese. Portuguese fields left empty show the English
 * text on the Portuguese site. The article text is Markdown (## for headings, - for lists,
 * [text](/treasures/abyss) for links).
 */
class JournalArticleResource extends Resource
{
    protected static ?string $model = JournalArticle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static ?string $navigationLabel = 'Journal (Blog)';

    protected static ?string $modelLabel = 'article';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'slug';

    public static function getRecordTitle(?\Illuminate\Database\Eloquent\Model $record): string
    {
        return $record?->content['en']['title'] ?? $record?->slug ?? '';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Article')
                ->columns(3)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('slug')
                        ->label('Web address (slug)')
                        ->helperText('Lowercase letters, numbers and hyphens, e.g. how-to-care-for-cork. Changing it changes the article\'s URL.')
                        ->required()
                        ->maxLength(160)
                        ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                        ->unique(ignoreRecord: true),
                    DatePicker::make('date')->required()->default(now())->native(false)->displayFormat('j M Y'),
                    Toggle::make('published')->default(true)->inline(false)->helperText('Off hides it from the site.'),
                    FileUpload::make('image')
                        ->label('Cover photo')
                        ->helperText('Landscape photo, ideally 1600 × 900 px, JPG or WebP, max 5 MB. Use real photos of the pieces.')
                        ->disk('uploads')
                        ->directory('uploads/journal')
                        ->visibility('public')
                        ->image()
                        ->imageEditor()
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
     * @return list<\Filament\Schemas\Components\Component|\Filament\Forms\Components\Field>
     */
    private static function copyFields(string $locale, bool $required): array
    {
        $key = "content.$locale";
        $hint = $required ? null : 'Leave empty to show the English text.';

        return [
            TextInput::make("$key.title")
                ->label('Title (headline)')
                ->required($required)
                ->maxLength(200)
                ->helperText($hint)
                ->live(onBlur: true)
                ->afterStateUpdated(function (?string $state, Set $set, $get, string $operation) use ($locale) {
                    if ($locale === 'en' && $operation === 'create' && blank($get('slug'))) {
                        $set('slug', Str::slug((string) $state));
                    }
                }),
            TextInput::make("$key.seo_title")
                ->label('Search title')
                ->helperText('Shown in Google and the browser tab, about 55 characters. Empty = the headline.')
                ->maxLength(70),
            Textarea::make("$key.excerpt")
                ->label('Summary')
                ->helperText('One or two sentences: shown on the Journal page and in Google (about 150 characters).')
                ->required($required)
                ->rows(3)
                ->maxLength(300),
            TextInput::make("$key.topic")->label('Topic')->required($required)->maxLength(60)->helperText('e.g. Authentic Cork, Interiors, Care'),
            TextInput::make("$key.image_alt")->label('Cover photo description (alt text)')->maxLength(200)->helperText('What the photo shows, for search engines and screen readers.'),
            TagsInput::make("$key.keywords")->label('Search keywords')->placeholder('Add a phrase and press Enter'),
            MarkdownEditor::make("$key.body")
                ->label('Article text')
                ->required($required)
                ->helperText('## for a heading, - for a list, **bold**, [link text](/treasures/abyss) for a link to the site.')
                ->toolbarButtons([['bold', 'italic', 'link'], ['heading'], ['bulletList', 'orderedList', 'blockquote'], ['undo', 'redo']])
                ->columnSpanFull(),
            Repeater::make("$key.faq")
                ->label('Questions and answers (shown under the article and to Google)')
                ->schema([
                    TextInput::make('q')->label('Question')->required()->maxLength(200),
                    Textarea::make('a')->label('Answer')->required()->rows(2)->maxLength(600),
                ])
                ->collapsible()
                ->itemLabel(fn (array $state): ?string => $state['q'] ?? null)
                ->defaultItems(0)
                ->addActionLabel('Add a question')
                ->columnSpanFull(),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date', 'desc')
            ->columns([
                ImageColumn::make('image')->disk('uploads')->label('')->imageHeight(48),
                TextColumn::make('content.en.title')->label('Title')->searchable(query: fn ($query, string $search) => $query->where('content', 'like', "%$search%"))->limit(70)->wrap(),
                TextColumn::make('date')->date('j M Y')->sortable(),
                TextColumn::make('content.en.topic')->label('Topic')->badge(),
                ToggleColumn::make('published'),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('View on site')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (JournalArticle $record) => LocalizedUrl::route('journal.show', ['slug' => $record->slug], 'en'))
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJournalArticles::route('/'),
            'create' => CreateJournalArticle::route('/create'),
            'edit' => EditJournalArticle::route('/{record}/edit'),
        ];
    }
}
