<?php

/*
|--------------------------------------------------------------------------
| Sildel site content
|--------------------------------------------------------------------------
|
| Every piece of copy, link, product and image shown on the site lives here.
| Components never hardcode content: they receive it from
| App\Content\ConfigContentRepository, which reads this file. To move the
| content into a database later, add a DatabaseContentRepository and bind it
| in AppServiceProvider. No Blade component needs to change.
|
| Formatting inside headings and quotes:
|   *text*   renders as gold italic emphasis (<em>)
|   \n       renders as a line break
|
| Images are paths relative to /public. When a file is missing the
| component falls back to the CSS cork texture, so the layout never breaks.
|
*/

return [

    'name' => 'Sildel',
    'tagline' => 'We Think Cork',
    'url' => env('APP_URL', 'https://sildel.pt'),

    // Browser UI colour (mobile address bar). Matches the onyx token.
    'theme_color' => '#0d0b09',

    // Locales served by the site. The first is the default (served at "/").
    // Untranslated content falls back to the default locale.
    'locales' => [
        'en' => ['label' => 'EN', 'hreflang' => 'en', 'og' => 'en_GB'],
        'pt' => ['label' => 'PT', 'hreflang' => 'pt-PT', 'og' => 'pt_PT'],
    ],

    'contact' => [
        'phone' => '+351 911 015 388',
        'phone_href' => 'tel:+351911015388',
        'email' => 'sildel@sildel.pt',
        'street' => 'Rua das Ruivas, 108',
        'postal_code' => '3885-494',
        'locality' => 'Esmoriz',
        'country' => 'Portugal',
        'country_code' => 'PT',
        'geo' => ['lat' => 40.95823, 'lng' => -8.64808],
    ],

    // Company facts for the Organization / LocalBusiness schema (layout/structured-data).
    // Legal name and VAT come from the legal pages; hours match the contact page.
    'business' => [
        'legal_name' => 'SILDEL - ARTE E CONCEITO NO MOBILIÁRIO, LDA',
        'vat_id' => 'PT505184419',
        'region' => 'Aveiro',
        'price_range' => '€€€€',
        'hours' => [
            ['days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '10:00', 'closes' => '18:00'],
        ],
        'logo' => 'images/sildel/brand/logo-horizontal.png',
        'languages' => ['English', 'Portuguese'],
    ],

    // Floating WhatsApp button (bottom right). number: international format, digits only.
    // Set 'number' to '' to hide the button.
    'whatsapp' => [
        'number' => '351911015388',
        'message' => [
            'en' => 'Hello Sildel, I would like to know more about your treasures.',
            'pt' => 'Olá Sildel, gostaria de saber mais sobre os vossos tesouros.',
        ],
    ],

    // Where enquiry e-mails are delivered.
    'enquiry_recipient' => env('SILDEL_ENQUIRY_TO', 'sildel@sildel.pt'),

    // One-time web installer for hosts without a terminal (see DEPLOY.md). Leave empty to disable.
    'install_token' => env('INSTALL_TOKEN', ''),

    'socials' => [
        // icon: facebook | instagram | linkedin (see components/common/social-icon)
        ['label' => 'Facebook', 'short' => 'FB', 'icon' => 'facebook', 'url' => 'https://www.facebook.com/sildel.wethinkcork'],
        ['label' => 'Instagram', 'short' => 'IG', 'icon' => 'instagram', 'url' => 'https://www.instagram.com/sildel.wethinkcork/'],
        ['label' => 'LinkedIn', 'short' => 'IN', 'icon' => 'linkedin', 'url' => 'https://www.linkedin.com/company/sildelwethinkcork/'],
    ],

    'images' => [
        'og' => 'images/sildel/og-image.jpg',
        'emblem' => 'images/sildel/brand/lynx.png',
    ],

    'content' => [

        'en' => [

            'seo' => [
                'title' => 'Sildel | Handcrafted Cork Art and Design from Portugal',
                'description' => 'Sildel creates exclusive lamps, tables, mirrors and sculptures by hand from 100% genuine Portuguese cork. Sustainable intemporal art, made in Esmoriz.',
            ],

            'navigation' => [
                'primary_left' => [
                    ['label' => 'Our Story', 'url' => 'route:our-story'],
                    ['label' => 'Authentic Cork', 'url' => 'route:authentic-cork'],
                ],
                'primary_right' => [
                    ['label' => 'You Think Cork', 'url' => 'route:you-think-cork'],
                    ['label' => 'Treasures', 'url' => 'route:treasures.index'],
                ],
                'mobile' => [
                    ['label' => 'Our Story', 'url' => 'route:our-story'],
                    ['label' => 'Authentic Cork', 'url' => 'route:authentic-cork'],
                    ['label' => 'You Think Cork', 'url' => 'route:you-think-cork'],
                    ['label' => 'Treasures', 'url' => 'route:treasures.index'],
                    ['label' => 'Contact', 'url' => 'route:contact'],
                ],
                'footer' => [
                    [
                        'title' => 'Maison',
                        'links' => [
                            ['label' => 'Our Story', 'url' => 'route:our-story'],
                            ['label' => 'Authentic Cork', 'url' => 'route:authentic-cork'],
                            ['label' => 'Treasures', 'url' => 'route:treasures.index'],
                            ['label' => 'Blog', 'url' => 'route:journal.index'],
                            ['label' => 'Contact', 'url' => 'route:contact'],
                        ],
                    ],
                    [
                        'title' => 'Client Care',
                        'links' => [
                            ['label' => 'FAQs', 'url' => 'route:faqs'],
                            ['label' => 'Shipping and Returns', 'url' => 'route:legal.shipping'],
                            ['label' => 'Press', 'url' => 'route:press'],
                            ['label' => 'Terms and Conditions', 'url' => 'route:legal.terms'],
                            ['label' => 'Privacy Policy', 'url' => 'route:legal.privacy'],
                            // Hidden for now at the client's request (Nov 2026). Portuguese law expects a link to the
                            // official complaints book on the site, so restore this line before the site goes live.
                            // ['label' => 'Book of Complaints', 'url' => 'https://www.livroreclamacoes.pt/INICIO/'],
                        ],
                    ],
                ],
            ],

            'ui' => [
                'menu_open' => 'Open menu',
                'home' => 'Home',
                'explore_treasures' => 'Explore Treasures',
                'breadcrumb' => 'Breadcrumb',
                'read_article' => 'Read Article',
                'menu_close' => 'Close menu',
                'skip_to_content' => 'Skip to content',
                'language' => 'Language',
                'previous' => 'Previous',
                'next' => 'Next',
                'cursor_view' => 'View',
                'cursor_discover' => 'Discover',
                'dismiss' => 'Dismiss',
                'whatsapp' => 'Chat with us on WhatsApp',
                'unique' => 'Unique & Exclusive',
            ],

            'footer' => [
                'newsletter' => [
                    'heading' => "Be the first to discover\nour *new treasures.*",
                    'placeholder' => 'Your email address',
                    'button' => 'Subscribe',
                ],
                // Last footer column: phone, email and address (from 'contact').
                'contact_title' => 'Contact',
                'about' => 'Sustainable intemporal art, handcrafted from genuine Portuguese cork in Esmoriz and delivered worldwide.',
                'copyright' => '© :year Sildel. All rights reserved.',
                'made_in' => 'Handcrafted in Esmoriz, Portugal',
            ],

            'contact_labels' => [
                'phone' => 'Telephone',
                'email' => 'Email',
                'address' => 'Atelier',
            ],

            'home' => [

                'hero' => [
                    'title' => 'FINE ARTS',
                    'intro' => 'Exclusive pieces handcrafted from 100% genuine Portuguese cork. Born in the forest, made to last a lifetime.',
                    'cta' => ['label' => 'Explore Treasures', 'url' => 'route:treasures.index'],
                    'link' => ['label' => 'Our Story', 'url' => 'route:our-story'],
                    'line' => 'WE THINK Genuine Cork',
                    'badge' => 'Handcrafted in Portugal • Genuine Cork •',
                    'scroll' => 'Scroll',
                    'pause' => 'Pause slideshow',
                    'play' => 'Play slideshow',
                    // Rotating hero photographs (crossfade every few seconds).
                    'slides' => [
                        ['image' => 'images/sildel/hero/leaf-dourado.webp', 'alt' => 'Leaf Golden cork table lamp glowing gold from within', 'caption' => 'Leaf Golden, Gold Edition'],
                        ['image' => 'images/sildel/hero/abyss.webp', 'alt' => 'Abyss sculptural cork bowl on a Carrara marble disc', 'caption' => 'Abyss, Carrara Marble'],
                        ['image' => 'images/sildel/hero/crescent.webp', 'alt' => 'Crescent suspended cork light, lit', 'caption' => 'Crescent, 1330 x 300 mm'],
                        ['image' => 'images/sildel/hero/fireflies.webp', 'alt' => 'Fireflies, a tall sculpture of stacked cork pieces', 'caption' => 'Fireflies'],
                        ['image' => 'images/sildel/hero/carre-dor.webp', 'alt' => "Carré d'Or, a mirror set in a block of natural cork bark", 'caption' => "Carré d'Or mirror"],
                        ['image' => 'images/sildel/hero/equilibrium.webp', 'alt' => 'Equilibrium sculptural cork shell', 'caption' => 'Equilibrium'],
                        ['image' => 'images/sildel/hero/hot-spring.webp', 'alt' => 'Hot Spring cork table lamp', 'caption' => 'Hot Spring'],
                        ['image' => 'images/sildel/hero/halley.webp', 'alt' => 'Halley, a cork log with a round mirror', 'caption' => 'Halley, 600 x 300 mm'],
                        ['image' => 'images/sildel/hero/shale-coast.webp', 'alt' => 'Shale Coast cork lamp with an amber bulb', 'caption' => 'Shale Coast, New'],
                        ['image' => 'images/sildel/hero/shale-belly-red.webp', 'alt' => 'Shale Belly Red cork lamp, lit, with a red cable', 'caption' => 'Shale Belly Red'],
                    ],
                ],

                'marquee' => ['Fine Arts', 'Handcrafted in Portugal', 'Genuine Cork', 'Shipped Worldwide', 'Timeless Design', 'Living Material'],

                'statement' => [
                    'kicker' => 'We Think Genuine Cork',
                    'text' => 'We do not sell products. We create treasures. Every piece begins as a living forest, harvested without harming a single tree, so nature and design can renew themselves again and again.',
                    'signature' => 'The Sildel Promise',
                ],

                'collection' => [
                    'kicker' => 'The Collection',
                    'title' => ['Shaped by hand,', 'made to be kept'],
                    // Plain statement of what Sildel makes.
                    'intro' => 'Sildel is an atelier in Esmoriz, Portugal. We make lamps, tables, mirrors and sculptural pieces by hand from genuine cork. Every piece is one of a kind and sold by personal enquiry.',
                    // White swoosh under the heading, as on the live site (optional).
                    'divider' => 'images/sildel/brand/fine-arts-line.webp',
                    'cta' => ['label' => 'View All Treasures', 'url' => 'route:treasures.index'],
                ],

                // Pieces shown in the home collection, in order (slugs from config/treasures.php).
                'featured' => ['hot-spring', 'crescent', 'alexis', 'leaf-golden', 'halley', 'carre-dor', 'shell', 'shale-coast', 'abyss'],

                // Large photographs of pieces in a room, shown above the collection grid.
                // Keyed by product slug; the first two stand side by side, the third runs full width.
                // Photos: scripts/images.manifest.json ("rooms/...").
                'rooms' => [
                    'kicker' => 'In the room',
                    'view' => 'View this piece',
                    'items' => [
                        'crescent' => [
                            'image' => 'images/sildel/rooms/crescent.webp',
                            'alt' => 'The Crescent pendant light hanging above a grand staircase',
                            'caption' => 'Hanging above a grand staircase',
                        ],
                        'gibraltar' => [
                            'image' => 'images/sildel/rooms/gibraltar.webp',
                            'alt' => 'The Gibraltar coffee table in a marble rotunda, with the Equilibrium sculpture on top',
                            'caption' => 'In a marble hall, with the Equilibrium sculpture',
                        ],
                        'fireflies' => [
                            'image' => 'images/sildel/rooms/fireflies.webp',
                            'alt' => 'The Fireflies light glowing on a dark wall',
                            'caption' => 'Lit at night, the light escapes between the cork sheets',
                        ],
                    ],
                ],

                'manifesto' => [
                    'kicker' => 'Our Manifesto',
                    'title' => ['We do not kill trees,', 'we give them *life.*'],
                    'paragraphs_before' => [
                        'We never cut down cork oak trees. By harvesting the cork, we set the tree free to regenerate, flourishing with a new layer of life.',
                    ],
                    'quote' => "Each piece is a testament to nature's renewal.",
                    'paragraphs_after' => [
                        'This remarkable natural cycle creates a material that is light, durable and deeply connected to the land it comes from. At Sildel, we transform this living material into objects designed to last.',
                    ],
                    'cta' => ['label' => 'Discover Authentic Cork', 'url' => 'route:authentic-cork'],
                    'image' => 'images/sildel/manifesto.webp',
                    'image_alt' => 'Sildel cork vases displayed on a walnut console',
                    'detail_image' => 'images/sildel/manifesto-detail.webp',
                    'detail_image_alt' => 'Marlin cork bowl with a pearl on a marble base',
                    'watermark' => null, // e.g. 'Cork' shows a large outlined word behind the image
                ],

                'numbers' => [
                    'kicker' => 'Why Sildel',
                    'title' => ['Art that gives back', 'to the *forest*'],
                ],
                'stats' => [
                    ['value' => 100, 'suffix' => '%', 'label' => 'Genuine Cork', 'text' => 'Every piece is made from natural Portuguese cork: light, warm to the touch and endlessly durable.'],
                    ['value' => 9, 'suffix' => '', 'label' => 'Years Between Harvests', 'text' => 'The bark is stripped by hand from the living tree, which slowly grows it back for the next harvest.'],
                    ['value' => 0, 'suffix' => '', 'label' => 'Trees Cut Down', 'text' => 'Harvesting never harms the cork oak, so each treasure gives back to the forest it came from.'],
                    ['value' => null, 'display' => 'PT', 'label' => 'Made in Portugal, Shipped Worldwide', 'text' => 'Handcrafted in Esmoriz and delivered worldwide, each piece packed by the same hands that made it.'],
                ],

                // Brand film (same YouTube video as the live sildel.pt home page).
                'film' => [
                    'kicker' => 'Sildel Treasures',
                    'title' => ['Born in the forest,', 'made to *last a lifetime*'],
                    'youtube_id' => 'l2P1x5BsNg4',
                    'poster' => 'images/sildel/film-poster.webp',
                    'video_title' => 'Sildel Treasures presentation film',
                    'play' => 'Play film',
                ],

                'ritual' => [
                    'kicker' => 'From Forest to Home',
                    'title' => ['The ritual of', '*a treasure*'],
                    'steps' => [
                        ['numeral' => 1, 'title' => 'The Harvest', 'text' => 'Bark is carefully removed by hand from the cork oak, leaving the tree unharmed and free to grow a new layer.', 'image' => 'images/sildel/ritual/harvest.webp', 'image_alt' => 'Close-up of raw cork oak bark'],
                        ['numeral' => 2, 'title' => 'The Craft', 'text' => 'Artisans shape every piece by hand, honouring the natural grain so that no two treasures are ever alike.', 'image' => 'images/sildel/ritual/craft.webp', 'image_alt' => 'Hand-shaped cork table base showing the natural grain'],
                        ['numeral' => 3, 'title' => 'The Treasure', 'text' => 'A finished work of intemporal art arrives at your door, bringing warmth and quiet character to your space.', 'image' => 'images/sildel/ritual/treasure.webp', 'image_alt' => 'Sildel cork pieces styled in a warm interior'],
                    ],
                ],

                'interiors' => [
                    'kicker' => 'You Think Cork',
                    'title' => ['Designed for interiors', 'with a *soul.*'],
                    'text' => 'Discover the natural beauty and unique elegance of genuine cork in interior decoration. Light, warm to the touch and endlessly durable, cork brings a quiet sense of nature into every room.',
                    'features' => [
                        'Exclusive pieces with unique designs',
                        '100% sustainable, renewable material',
                        'Handcrafted in Esmoriz, Portugal',
                        'Delivered worldwide, carefully packed by hand',
                    ],
                    'cta' => ['label' => 'Discover More', 'url' => 'route:you-think-cork'],
                    'image' => 'images/sildel/interiors.webp',
                    'image_alt' => 'Porcelain vase on a sculpted cork base, set on a cork tile table',
                    'detail_image' => 'images/sildel/interiors-detail.webp',
                    'detail_image_alt' => 'Close-up of natural cork surface texture',
                ],

                // Full-bleed parallax banner (EditorialBanner). Not on the home page at the
                // moment; kept for other pages or to swap back in pages/home.blade.php.
                'editorial' => [
                    'kicker' => 'You Think Cork',
                    'title' => ['Interiors with', 'a living *soul*'],
                    'cta' => ['label' => 'Discover More', 'url' => 'route:you-think-cork'],
                    'image' => 'images/sildel/editorial.webp',
                    'image_alt' => 'Sildel cork vases in a softly lit interior',
                ],

                // Journal teaser: the three newest articles from config/journal.php.
                'journal' => [
                    'kicker' => 'Journal',
                    'title' => ['Cork stories', '& *inspiration*'],
                    'intro' => 'Ideas, trends and the craft behind living with genuine cork.',
                    'cta' => ['label' => 'All Articles', 'url' => 'route:journal.index'],
                ],

                'atelier' => [
                    'id' => 'atelier',
                    'kicker' => 'The Atelier',
                    'title' => ['Let us create', 'something *timeless*'],
                    'intro' => 'A question about a piece, a bespoke commission or an order. Our atelier will be delighted to assist you personally.',
                    'form' => [
                        'name' => 'Name',
                        'email' => 'Email',
                        'subject' => 'Subject',
                        'message' => 'Your Message',
                        'submit' => 'Send Enquiry',
                        'sending' => 'Sending',
                    ],
                ],
            ],
        ],

        // Portuguese: add translated keys here (same structure as "en").
        // Anything missing falls back to English automatically.
        'pt' => [

            'seo' => [
                'title' => 'Sildel | Arte e Design em Cortiça Feitos à Mão em Portugal',
                'description' => 'A Sildel cria candeeiros, mesas, espelhos e esculturas feitos à mão em cortiça portuguesa 100% autêntica. Arte intemporal sustentável, feita em Esmoriz.',
            ],

            'navigation' => [
                'primary_left' => [
                    ['label' => 'Nossa História', 'url' => 'route:our-story'],
                    ['label' => 'A Cortiça', 'url' => 'route:authentic-cork'],
                ],
                'primary_right' => [
                    ['label' => 'You Think Cork', 'url' => 'route:you-think-cork'],
                    ['label' => 'Tesouros', 'url' => 'route:treasures.index'],
                ],
                'mobile' => [
                    ['label' => 'Nossa História', 'url' => 'route:our-story'],
                    ['label' => 'A Cortiça', 'url' => 'route:authentic-cork'],
                    ['label' => 'You Think Cork', 'url' => 'route:you-think-cork'],
                    ['label' => 'Tesouros', 'url' => 'route:treasures.index'],
                    ['label' => 'Contactos', 'url' => 'route:contact'],
                ],
                'footer' => [
                    [
                        'title' => 'Maison',
                        'links' => [
                            ['label' => 'Nossa História', 'url' => 'route:our-story'],
                            ['label' => 'Cortiça Autêntica', 'url' => 'route:authentic-cork'],
                            ['label' => 'Tesouros', 'url' => 'route:treasures.index'],
                            ['label' => 'Blog', 'url' => 'route:journal.index'],
                            ['label' => 'Contactos', 'url' => 'route:contact'],
                        ],
                    ],
                    [
                        'title' => 'Apoio ao Cliente',
                        'links' => [
                            ['label' => 'Perguntas Frequentes', 'url' => 'route:faqs'],
                            ['label' => 'Envios e Devoluções', 'url' => 'route:legal.shipping'],
                            ['label' => 'Imprensa', 'url' => 'route:press'],
                            ['label' => 'Termos e Condições', 'url' => 'route:legal.terms'],
                            ['label' => 'Política de Privacidade', 'url' => 'route:legal.privacy'],
                            // Hidden for now at the client's request (Nov 2026). Portuguese law expects a link to the
                            // official complaints book on the site, so restore this line before the site goes live.
                            // ['label' => 'Livro de Reclamações', 'url' => 'https://www.livroreclamacoes.pt/INICIO/'],
                        ],
                    ],
                ],
            ],

            'footer' => [
                'newsletter' => [
                    'heading' => "Seja o primeiro a descobrir\nos nossos *novos tesouros.*",
                    'placeholder' => 'O seu endereço de email',
                    'button' => 'Subscrever',
                ],
                // Last footer column: phone, email and address (from 'contact').
                'contact_title' => 'Contactos',
                'about' => 'Arte intemporal sustentável, feita à mão em cortiça portuguesa autêntica em Esmoriz e enviada para todo o mundo.',
                'copyright' => '© :year Sildel. Todos os direitos reservados.',
                'made_in' => 'Feito à mão em Esmoriz, Portugal',
            ],

            'contact_labels' => [
                'phone' => 'Telefone',
                'email' => 'Email',
                'address' => 'Atelier',
            ],

            'home' => [

                'hero' => [
                    'title' => 'BELAS ARTES',
                    'line' => 'PENSAMOS Cortiça Genuína',
                    'intro' => 'Peças exclusivas feitas à mão em cortiça portuguesa 100% autêntica. Nascidas na floresta, feitas para durar uma vida.',
                    'cta' => ['label' => 'Explorar Tesouros', 'url' => 'route:treasures.index'],
                    'link' => ['label' => 'Nossa História', 'url' => 'route:our-story'],
                    'badge' => 'Feito à mão em Portugal • Cortiça Autêntica •',
                    'scroll' => 'Deslizar',
                    'pause' => 'Pausar apresentação',
                    'play' => 'Reproduzir apresentação',
                    // Only alt/caption are translated; image paths merge from "en" by index.
                    'slides' => [
                        ['alt' => 'Candeeiro de mesa em cortiça Leaf Golden com brilho dourado interior', 'caption' => 'Leaf Golden, Edição Dourada'],
                        ['alt' => 'Taça escultural em cortiça Abyss sobre um disco de mármore de Carrara', 'caption' => 'Abyss, Mármore de Carrara'],
                        ['alt' => 'Candeeiro suspenso em cortiça Crescent, aceso', 'caption' => 'Crescent, 1330 x 300 mm'],
                        ['alt' => 'Fireflies, uma escultura alta de peças de cortiça empilhadas', 'caption' => 'Fireflies'],
                        ['alt' => "Carré d'Or, um espelho encaixado num bloco de casca de cortiça natural", 'caption' => "Espelho Carré d'Or"],
                        ['alt' => 'Concha escultural em cortiça Equilibrium', 'caption' => 'Equilibrium'],
                        ['alt' => 'Candeeiro de mesa em cortiça Hot Spring', 'caption' => 'Hot Spring'],
                        ['alt' => 'Halley, um tronco de cortiça com um espelho redondo', 'caption' => 'Halley, 600 x 300 mm'],
                        ['alt' => 'Candeeiro em cortiça Shale Coast com lâmpada âmbar', 'caption' => 'Shale Coast, Novo'],
                        ['alt' => 'Candeeiro em cortiça Shale Belly Vermelho, aceso, com cabo vermelho', 'caption' => 'Shale Belly Vermelho'],
                    ],
                ],

                'marquee' => ['Fine Arts', 'Feito à mão em Portugal', 'Cortiça Autêntica', 'Envios para todo o mundo', 'Design Intemporal', 'Material Vivo'],

                'statement' => [
                    'kicker' => 'We Think Genuine Cork',
                    'text' => 'Não vendemos produtos. Nós criamos tesouros. Cada peça começa como uma floresta viva, colhida sem prejudicar uma única árvore, para que a natureza e o design se possam renovar uma e outra vez.',
                    'signature' => 'A Promessa Sildel',
                ],

                'collection' => [
                    'kicker' => 'A Coleção',
                    'title' => ['Moldados à mão,', 'feitos para ficar'],
                    'intro' => 'A Sildel é um atelier em Esmoriz, Portugal. Fazemos à mão candeeiros, mesas, espelhos e peças escultóricas em cortiça autêntica. Cada peça é única e vendida por contacto pessoal.',
                    'cta' => ['label' => 'Ver Todos os Tesouros', 'url' => 'route:treasures.index'],
                ],

                'rooms' => [
                    'kicker' => 'No espaço',
                    'view' => 'Ver esta peça',
                    'items' => [
                        'crescent' => [
                            'alt' => 'O candeeiro suspenso Crescent sobre uma escadaria nobre',
                            'caption' => 'Suspenso sobre uma escadaria nobre',
                        ],
                        'gibraltar' => [
                            'alt' => 'A mesa de centro Gibraltar num átrio de mármore, com a escultura Equilibrium por cima',
                            'caption' => 'Num átrio de mármore, com a escultura Equilibrium',
                        ],
                        'fireflies' => [
                            'alt' => 'A luminária Fireflies acesa numa parede escura',
                            'caption' => 'Acesa à noite, a luz escapa entre as folhas de cortiça',
                        ],
                    ],
                ],

                'manifesto' => [
                    'kicker' => 'O Nosso Manifesto',
                    'title' => ['Não matamos árvores,', 'damos-lhes *vida.*'],
                    'paragraphs_before' => [
                        'Não cortamos sobreiros; ao colher a cortiça, libertamos a árvore para se regenerar, florescendo com uma nova camada de vida.',
                    ],
                    'quote' => 'Cada peça é um testemunho da renovação da natureza.',
                    'paragraphs_after' => [
                        'Este notável ciclo natural cria um material leve, duradouro e profundamente ligado à terra de onde vem. Na Sildel, transformamos este material vivo em objetos pensados para durar.',
                    ],
                    'cta' => ['label' => 'Descobrir a Cortiça Autêntica', 'url' => 'route:authentic-cork'],
                    'image_alt' => 'Vasos de cortiça Sildel expostos numa consola de nogueira',
                    'detail_image_alt' => 'Taça de cortiça Marlin com uma pérola sobre base de mármore',
                ],

                'numbers' => [
                    'kicker' => 'Porquê a Sildel',
                    'title' => ['Arte que retribui', 'à *floresta*'],
                ],
                // Only label/text are translated; values merge from "en" by index.
                'stats' => [
                    ['label' => 'Cortiça Autêntica', 'text' => 'Cada peça é feita em cortiça portuguesa natural: leve, quente ao toque e infinitamente duradoura.'],
                    ['label' => 'Anos Entre Colheitas', 'text' => 'A casca é retirada à mão da árvore viva, que a volta a criar lentamente para a colheita seguinte.'],
                    ['label' => 'Árvores Abatidas', 'text' => 'A colheita nunca prejudica o sobreiro, por isso cada tesouro retribui à floresta de onde veio.'],
                    ['label' => 'Feito em Portugal, Enviado para Todo o Mundo', 'text' => 'Feito à mão em Esmoriz e enviado para todo o mundo, cada peça é embalada pelas mesmas mãos que a criaram.'],
                ],

                'film' => [
                    'kicker' => 'Sildel Treasures',
                    'title' => ['Nascido na floresta,', 'feito para *durar uma vida*'],
                    'video_title' => 'Filme de apresentação Sildel Treasures',
                    'play' => 'Reproduzir filme',
                ],

                'ritual' => [
                    'kicker' => 'Da Floresta para Casa',
                    'title' => ['O ritual de', '*um tesouro*'],
                    'steps' => [
                        ['title' => 'A Colheita', 'text' => 'A casca é retirada cuidadosamente à mão do sobreiro, deixando a árvore intacta e livre para criar uma nova camada.', 'image_alt' => 'Grande plano da casca de sobreiro em bruto'],
                        ['title' => 'O Ofício', 'text' => 'Os artesãos moldam cada peça à mão, honrando o veio natural para que nunca existam dois tesouros iguais.', 'image_alt' => 'Base de mesa em cortiça moldada à mão, com o veio natural à vista'],
                        ['title' => 'O Tesouro', 'text' => 'Uma obra de arte intemporal chega à sua porta, trazendo calor e um carácter sereno ao seu espaço.', 'image_alt' => 'Peças de cortiça Sildel num interior acolhedor'],
                    ],
                ],

                'interiors' => [
                    'kicker' => 'You Think Cork',
                    'title' => ['Pensado para interiores', 'com *alma.*'],
                    'text' => 'Descubra a beleza natural e a elegância única da cortiça autêntica na decoração de interiores. Leve, quente ao toque e infinitamente duradoura, a cortiça traz uma serena presença da natureza a cada divisão.',
                    'features' => [
                        'Peças exclusivas com designs únicos',
                        'Material 100% sustentável e renovável',
                        'Feito à mão em Esmoriz, Portugal',
                        'Enviado para todo o mundo, embalado à mão com cuidado',
                    ],
                    'cta' => ['label' => 'Descobrir Mais', 'url' => 'route:you-think-cork'],
                    'image_alt' => 'Vaso de porcelana sobre uma base de cortiça esculpida, numa mesa de mosaico de cortiça',
                    'detail_image_alt' => 'Grande plano da textura natural da cortiça',
                ],

                'editorial' => [
                    'kicker' => 'You Think Cork',
                    'title' => ['Interiores com', 'uma *alma* viva'],
                    'cta' => ['label' => 'Descobrir Mais', 'url' => 'route:you-think-cork'],
                    'image_alt' => 'Vasos de cortiça Sildel num interior de luz suave',
                ],

                'journal' => [
                    'kicker' => 'Blog',
                    'title' => ['Histórias de cortiça', '& *inspiração*'],
                    'intro' => 'Ideias, tendências e o ofício por trás de viver com cortiça autêntica.',
                    'cta' => ['label' => 'Todos os Artigos', 'url' => 'route:journal.index'],
                ],

                'atelier' => [
                    'kicker' => 'O Atelier',
                    'title' => ['Vamos criar', 'algo *intemporal*'],
                    'intro' => 'Uma questão sobre uma peça, uma encomenda personalizada ou um pedido. O nosso atelier terá todo o gosto em ajudá-lo pessoalmente.',
                    'form' => [
                        'name' => 'Nome',
                        'email' => 'Email',
                        'subject' => 'Assunto',
                        'message' => 'A Sua Mensagem',
                        'submit' => 'Enviar Pedido',
                        'sending' => 'A enviar',
                    ],
                ],
            ],

            'ui' => [
                'menu_open' => 'Abrir menu',
                'home' => 'Início',
                'explore_treasures' => 'Explorar Tesouros',
                'breadcrumb' => 'Caminho',
                'read_article' => 'Ler artigo',
                'menu_close' => 'Fechar menu',
                'skip_to_content' => 'Saltar para o conteúdo',
                'language' => 'Idioma',
                'previous' => 'Anterior',
                'next' => 'Seguinte',
                'cursor_view' => 'Ver',
                'cursor_discover' => 'Descobrir',
                'dismiss' => 'Fechar',
                'whatsapp' => 'Fale connosco no WhatsApp',
                'unique' => 'Único e Exclusivo',
            ],
        ],
    ],
];
