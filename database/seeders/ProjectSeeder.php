<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;

/**
 * showcase.tier  featured = full video + "under the hood", card = grid card
 * showcase.kind  own | job | freelance | contract | study | side | oss
 * showcase.state live (has a public link) | offline | internal
 */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            // Featured
            [
                'slug'          => 'eshterakyar',
                'title'         => 'Eshterakyar',
                'tagline'       => 'Write once, send to every channel on Telegram, WhatsApp and Instagram.',
                'role'          => 'Founder & Full-Stack Software Engineer',
                'display_order' => 1,
                'tech_stack'    => ['Flutter', 'Laravel', 'PostgreSQL', 'Redis', 'Laravel Horizon', 'Go', 'Python', 'Docker'],
                'skills'        => ['Laravel', 'Flutter', 'PostgreSQL', 'Redis', 'Laravel Horizon', 'Docker'],
                'showcase'      => [
                    'tier'    => 'featured',
                    'kind'    => 'own',
                    'since'   => '2026',
                    'state'   => 'live',
                    'link'    => 'https://eshterakyar.com',
                    'kicker'  => 'My own product. From the idea to the servers.',
                    'stats'   => [['1,900+', 'users'], ['125+', 'paying customers'], ['9', 'messaging platforms'], ['6 months', 'since launch']],
                    'stats_note' => 'Grown by word of mouth. No advertising so far.',
                    'summary' => 'Write a post once and it reaches every channel and group you run on Telegram, WhatsApp and Instagram. Send it now, schedule it, or let it forward itself.',
                    'does'    => [
                        'One composer for every messenger. Pick the chats, write once, send.',
                        'Auto-send routes: post in a source channel and every destination gets it by itself.',
                        'Delivery status per platform for each message, so a failure never hides.',
                        'Web, Android, iOS, Windows and macOS from one Flutter codebase.',
                    ],
                    'origin'  => 'It started at a news outlet I worked with. They posted every story to every app by hand, so I built them a system that forwarded it all automatically. That system grew into this business.',
                    'board'   => ['image' => 'media/projects/eshterakyar/planning-board.jpg', 'caption' => 'My impact and effort wall for Eshterakyar', 'note' => 'Every idea and bug becomes a note, placed by impact and effort. The pile on the left is what shipped. Blurred on purpose.'],
                    'owned'   => array_keys(Project::LAYERS),
                    'stack'   => 'Flutter, Laravel, PostgreSQL, Redis and Horizon, gateway services in Go and Python, Docker.',
                    'under'   => [
                        ['Clients',  [['Flutter app', 'web, Android, iOS, Windows, macOS']]],
                        ['Core',     [['Laravel API', 'PHP'], ['Queues', 'Redis, Horizon'], ['PostgreSQL', '']]],
                        ['Gateways', [['WhatsApp', 'Go'], ['Instagram', 'Python'], ['Local messenger', 'Go'], ['Local messenger', 'Python']]],
                        ['Services', [['News monitoring', 'Python, Scrapy, FastAPI'], ['Probes and alerts', 'every platform']]],
                        ['Shipping', [['Docker', ''], ['GitHub Actions', 'CI/CD'], ['Relay servers', 'around blocked networks']]],
                    ],
                    'video'   => [
                        'desktop' => ['webm' => 'media/projects/eshterakyar/eshterakyar-desktop.webm', 'mp4' => 'media/projects/eshterakyar/eshterakyar-desktop.mp4', 'poster' => 'media/projects/eshterakyar/esh-dashboard.png'],
                        'mobile'  => ['webm' => 'media/projects/eshterakyar/eshterakyar-mobile.webm', 'mp4' => 'media/projects/eshterakyar/eshterakyar-mobile.mp4', 'poster' => 'media/projects/eshterakyar/esh-mobile-compose.png'],
                    ],
                    'shots'   => [
                        ['src' => 'media/projects/eshterakyar/esh-dashboard.png', 'caption' => 'Dashboard'],
                        ['src' => 'media/projects/eshterakyar/esh-compose.png',   'caption' => 'One message, every channel'],
                        ['src' => 'media/projects/eshterakyar/esh-history.png',   'caption' => 'Delivery per platform'],
                        ['src' => 'media/projects/eshterakyar/esh-autosend.png',  'caption' => 'Auto-send routes'],
                    ],
                ],
            ],
            [
                'slug'          => 'giyahban',
                'title'         => 'Giyahban',
                'tagline'       => 'Identify a plant or a disease from a photo, then ask the AI or a botanist what to do.',
                'role'          => "Full-Stack Software Engineer, Hosh Afzar Tose'e Elm",
                'display_order' => 2,
                'tech_stack'    => ['Flutter', 'Laravel', 'MariaDB', 'Redis', 'Laravel Reverb', 'Python', 'OpenAI'],
                'skills'        => ['Laravel', 'Flutter', 'MariaDB', 'Laravel Reverb'],
                'showcase'      => [
                    'tier'    => 'featured',
                    'kind'    => 'job',
                    'org'     => "Hosh Afzar Tose'e Elm",
                    'since'   => '2024',
                    'state'   => 'live',
                    'link'    => 'https://giyahban.com',
                    'kicker'  => 'AI plant care, from the phone to the model.',
                    'summary' => 'Point your camera at a plant to find out what it is and what is wrong with it, then ask the AI what to do. A botanist is one tap away when it matters.',
                    'does'    => [
                        'Identify a plant or diagnose a disease from one photo.',
                        'An AI assistant that answers about your plant, streamed as it thinks.',
                        'A plant library, care guides, and watering and repotting reminders.',
                        'A phone and web app, a specialist app, and a Laravel API behind them.',
                    ],
                    'owned'   => ['product', 'apps', 'api', 'architecture', 'infra', 'monitoring'],
                    'part'    => "The UI/UX team handed over the designs and I reworked a lot of them so they were easier to use. The image model came from the company's AI team; I wrapped it in a service and connected it to the app.",
                    'stack'   => 'Flutter, Laravel, MariaDB, Redis, Reverb for live chat, a Python model service, and OpenAI for the assistant.',
                    'under'   => [
                        ['Clients',   [['Flutter app', 'phone and web'], ['Specialist app', 'Flutter']]],
                        ['Core',      [['Laravel API', 'PHP'], ['MariaDB', ''], ['Redis', '']]],
                        ['Real time', [['Reverb', 'live chat with botanists']]],
                        ['AI',        [['Image model service', 'Python, Flask'], ['AI assistant', 'OpenAI, streamed']]],
                        ['Shipping',  [['Docker', ''], ['GitHub Actions', 'CI/CD']]],
                    ],
                    'video'   => [
                        'desktop' => ['webm' => 'media/projects/giyahban/giyahban-desktop.webm', 'mp4' => 'media/projects/giyahban/giyahban-desktop.mp4', 'poster' => 'media/projects/giyahban/giy-home.jpg'],
                        'mobile'  => ['webm' => 'media/projects/giyahban/giyahban-mobile.webm', 'mp4' => 'media/projects/giyahban/giyahban-mobile.mp4', 'poster' => 'media/projects/giyahban/giy-mobile-chat.jpg'],
                    ],
                    'shots'   => [
                        ['src' => 'media/projects/giyahban/giy-home.jpg',  'caption' => 'Home'],
                        ['src' => 'media/projects/giyahban/giy-chat.jpg',  'caption' => 'AI diagnosis'],
                        ['src' => 'media/projects/giyahban/giy-plant.jpg', 'caption' => 'Plant profile'],
                        ['src' => 'media/projects/giyahban/giy-posts.jpg', 'caption' => 'Care guides'],
                    ],
                ],
            ],

            // More I've shipped
            [
                'slug' => 'university-attendance', 'title' => 'Live class board', 'display_order' => 13,
                'tagline' => 'QR check-in for professors and a live screen of every class.',
                'role' => 'Graduation project',
                'showcase' => [
                    'tier' => 'card', 'kind' => 'study', 'state' => 'internal', 'state_note' => 'in daily use',
                    'image' => 'media/cards/class-board.jpg', 'image_caption' => 'The hall screen, running locally with made-up English demo data',
                    'summary' => 'Professors start and end class by scanning a QR card. A screen in the hall shows every class of the day live, with room changes and announcements.',
                    'note' => 'My graduation project idea. The university asked for more and kept using it after I left.',
                    'tags' => ['Laravel', 'Livewire', 'Filament', 'Flutter', 'QR'],
                ],
            ],
            [
                'slug' => 'university-food-bot', 'title' => 'Weekly meal QR bot', 'display_order' => 14,
                'tagline' => 'Every meal QR code for the week, each one labeled.',
                'role' => 'Side project',
                'showcase' => [
                    'tier' => 'card', 'kind' => 'side', 'state' => 'internal', 'state_note' => 'used by students',
                    'summary' => 'A Telegram bot that sends you all of your meal QR codes for the week. Each code comes with a caption: the food, the meal (breakfast, lunch or dinner) and the day.',
                    'note' => 'I built it to save myself the chore. Other students found it and started using it.',
                    'tags' => ['Python', 'Telegram bot', 'QR'],
                ],
            ],
            [
                'slug' => 'haftganj-workforce', 'title' => 'Hotel reservation team sync', 'display_order' => 10,
                'tagline' => 'Company phones that log and sync a reservation team\'s calls and texts.',
                'role' => "Hosh Afzar Tose'e Elm, client project",
                'showcase' => [
                    'tier' => 'card', 'kind' => 'job', 'org' => "Hosh Afzar Tose'e Elm", 'since' => '2026', 'state' => 'internal', 'state_note' => 'running for the client',
                    'summary' => 'A hotel\'s reservation team works from company phones. Calls and texts are logged in the background by native Android code, synced reliably to a dashboard with shifts, and follow-up messages go out by themselves.',
                    'note' => 'Runs only on company-issued phones, and staff know it is part of the job.',
                    'tags' => ['Laravel', 'Filament', 'Flutter', 'Kotlin', 'WorkManager'],
                ],
            ],
            [
                'slug' => 'sedayezarand', 'title' => 'SedayeZarand News Agency', 'display_order' => 11,
                'tagline' => 'Android app, website and automated publishing for a news agency.',
                'role' => 'Ongoing contract',
                'showcase' => [
                    'tier' => 'card', 'kind' => 'contract', 'since' => '2017', 'state' => 'live', 'link' => 'https://sedayezarand.ir',
                    'summary' => 'I built their Android app and run the technical side of their website. I am still on call when anything breaks, and their publishing runs through a bot I built.',
                    'tags' => ['Android', 'Flutter', 'Laravel', 'WordPress', 'Python'],
                ],
            ],
            [
                'slug' => 'simayezarand', 'title' => 'Simaye Zarand', 'display_order' => 12,
                'tagline' => 'A news site and a newsroom app for its staff.',
                'role' => 'Freelance',
                'showcase' => [
                    'tier' => 'card', 'kind' => 'freelance', 'since' => '2026', 'state' => 'live', 'link' => 'https://simayezarandiha.ir',
                    'summary' => 'A news site with an admin panel, an API, and a Flutter newsroom app for staff. Fonts and scripts are served locally, so it keeps working when CDNs are blocked.',
                    'tags' => ['Laravel', 'Filament', 'PostgreSQL', 'Flutter'],
                ],
            ],
            [
                'slug' => 'university-app', 'title' => 'University student app', 'display_order' => 15,
                'tagline' => 'An Android app for a master\'s program.',
                'role' => 'Freelance',
                'showcase' => [
                    'tier' => 'card', 'kind' => 'freelance', 'since' => '2022', 'state' => 'internal', 'state_note' => 'delivered',
                    'summary' => 'An Android app for a university\'s master\'s students, with its own API behind it.',
                    'tags' => ['Flutter', 'PHP', 'Android'],
                ],
            ],
            [
                'slug' => 'matngar', 'title' => 'MatnGar', 'display_order' => 16,
                'tagline' => 'AI that rewrites and improves articles.',
                'role' => 'Own product',
                'showcase' => [
                    'tier' => 'card', 'kind' => 'own', 'since' => '2025', 'state' => 'offline',
                    'summary' => 'Paste a draft and get back a clearer, better structured article. A Flutter app on a Laravel API, with OpenAI doing the rewriting.',
                    'tags' => ['Flutter', 'Laravel', 'OpenAI'],
                ],
            ],
            [
                'slug' => 'sorinland', 'title' => 'SorinLand', 'display_order' => 17,
                'tagline' => 'An online store.',
                'role' => 'Own product',
                'showcase' => [
                    'tier' => 'card', 'kind' => 'own', 'since' => '2024', 'state' => 'offline',
                    'summary' => 'An online store with a product catalog, cart, checkout and order tracking.',
                    'tags' => ['Laravel', 'Livewire', 'Tailwind'],
                ],
            ],
            [
                'slug' => 'byroad', 'title' => 'Byroad', 'display_order' => 18,
                'tagline' => 'Send only the sites you pick through your proxy.',
                'role' => 'Open source',
                'showcase' => [
                    'tier' => 'card', 'kind' => 'oss', 'since' => '2026', 'state' => 'live', 'link' => 'https://github.com/MeysamRezazadeh/byroad', 'link_label' => 'GitHub',
                    'summary' => 'A Chrome extension that routes only the sites you choose through your proxy, so everything else keeps your normal connection.',
                    'image' => 'media/cards/byroad.jpg',
                    'tags' => ['JavaScript', 'Chrome extension', 'Manifest V3'],
                ],
            ],
            [
                'slug' => 'egg-incubator', 'title' => 'Egg incubator', 'display_order' => 19,
                'tagline' => 'Hatches eggs on its own: heat, humidity and turning.',
                'role' => 'Own product, hardware',
                'showcase' => [
                    'tier' => 'card', 'kind' => 'hardware', 'since' => '2018', 'state' => 'internal', 'state_note' => 'built and sold',
                    'summary' => 'An incubator for chicken and other bird eggs. It holds the temperature and humidity steady and a motor turns the eggs on a schedule until they hatch, about 21 days later. I built them and sold them to people who raise birds.',
                    'note' => 'It runs on boards I designed and soldered myself around the ATmega328P, the chip inside an Arduino Uno, with temperature and humidity sensors, relays for the heater and fan, and a small display.',
                    'image' => 'media/cards/incubator.jpg', 'image_caption' => 'One of the boards I designed and soldered for the incubator',
                    'tags' => ['ATmega328P', 'C++', 'DS18B20', 'DHT11', 'Relays'],
                ],
            ],
        ];

        foreach ($projects as $data) {
            $skillNames = $data['skills'] ?? [];
            unset($data['skills']);

            $data += [
                'description'  => $data['showcase']['summary'] ?? $data['tagline'],
                'type'         => 'flagship',
                'tech_stack'   => $data['showcase']['tags'] ?? [],
                'metrics'      => [],
                'links'        => ['live' => $data['showcase']['link'] ?? null, 'github' => null],
                'status'       => ($data['showcase']['state'] ?? 'live') === 'offline' ? 'archived' : 'live',
                'status_label' => ($data['showcase']['state'] ?? 'live') === 'offline' ? 'Offline' : 'Live',
                'status_color' => 'green',
                'featured'     => ($data['showcase']['tier'] ?? '') === 'featured',
                'is_current'   => true,
            ];

            $project = Project::updateOrCreate(['slug' => $data['slug']], $data);

            if ($skillNames) {
                $project->skills()->sync(Skill::whereIn('name', $skillNames)->pluck('id'));
            }
        }

        // Old entries stay in the table but off the page.
        Project::whereIn('slug', ['university-communication', 'inventory-management'])->update(['showcase' => null]);
    }
}
