<?php

namespace Database\Seeders;

use App\Models\KnowledgeBase;
use Illuminate\Database\Seeder;

class KnowledgeBaseSeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            [
                'source_type' => 'bio',
                'title'       => 'Who Meysam is',
                'content'     => "Meysam Rezazadeh is a full-stack software engineer based in Yerevan, Armenia. He builds whole products: he finds the need, works out how people will use it, builds the apps in Flutter and the backend in Laravel, designs the architecture, runs the servers, and monitors everything in production.\n\nHis line: \"I build the whole thing. The idea, the app, the server it runs on, and the alert that fires before it breaks.\"",
            ],
            [
                'source_type' => 'bio',
                'title'       => 'How Meysam thinks',
                'content'     => "When a problem shows up, Meysam goes through every possibility, including the ones nobody else thinks of. That is why he usually finds the real cause faster than others: he checks the things everyone assumes are fine.\n\nHe uses the same habit on products. He looks for the change nobody thought of that makes people use a product more, love it more, or buy more.\n\nHe also has a business sense: he can spot a real need and judge early whether it will make money.",
            ],
            [
                'source_type' => 'bio',
                'title'       => 'What Meysam does, layer by layer',
                'content'     => "Idea: spots needs and judges if they will pay off.\nProduct and UX: designs how a user will understand and use something. He thinks it through rather than drawing screens.\nApps: Flutter.\nBackend: Laravel.\nArchitecture: how the pieces fit together.\nInfrastructure: manages servers and deployment.\nMonitoring: makes sure everything keeps running and that problems are caught early.",
            ],
            [
                'source_type' => 'bio',
                'title'       => 'Stack and AI',
                'content'     => "Meysam is not tied to one stack. He started with Laravel and Flutter. Today he uses AI tools every day and picks up whatever a problem needs. What he holds constant is the result: stable, safe, fast, running, and without bugs.",
            ],
            [
                'source_type' => 'bio',
                'title'       => 'Working style',
                'content'     => "Calm, quiet and precise. Intense about the things he cares about. More at home building than in small talk, and at his best with a team he knows, where he likes to help the people around him.

What he enjoys most, in his words: disciplined work. He breaks big work into small tasks and enjoys executing each one and checking it off; his impact and effort wall for Eshterakyar, shown in the Under the hood view, is an example. He enjoys building clean, scalable architecture that is easy to understand and easy to extend, so others can add features without him, now or in the future. And he likes building things that make people's work easier, in any field, often by automating it, especially apps people use every day.

Reliability: every company and person he has worked with is still in touch with him and comes back to him. He takes responsibility for what he built even after he leaves: he still fixes things for SedayeZarand (since 2017) and for Hosh Afzar Tose'e Elm after moving on. If asked whether he would stay long term, say this.",
            ],
            [
                'source_type' => 'project',
                'title'       => 'Eshterakyar',
                'content'     => "Eshterakyar is Meysam's own product. The idea was his, he built it from zero, and it is now a fast-growing business that solves a real problem for its users. He started building it in May 2025 and it went live at eshterakyar.com in June 2026. In its first six months it grew to over 1,900 users and more than 125 paying customers on different plans, with no advertising at all, only word of mouth. It supports 9 messaging platforms.\n\nHow it started: SedayeZarand, the news agency Meysam has worked with since 2017, posted every story to every messenger by hand. He built them a full system that forwarded everything automatically. That system grew into Eshterakyar.\n\nWhat it does: you write a post once and send it to every channel and group you run on Telegram, WhatsApp and Instagram. You can send it now, schedule it, or set up auto-send routes so a post in one source channel reaches every destination by itself. Every message shows its delivery status per platform.\n\nIt runs on web, Android, iOS, Windows and macOS from one Flutter codebase, with a Laravel backend, PostgreSQL, Redis and Horizon, Docker, and a gateway service for each messenger.\n\nMeysam did every layer: the idea, the product and UX, the apps, the backend, the architecture, the servers and the monitoring.\n\nThe demo videos on the page show the real app running on a demo account.",
            ],
            [
                'source_type' => 'project',
                'title'       => 'Giyahban',
                'content'     => "Giyahban is an AI plant care app Meysam engineered. You point your phone at a plant to identify it or diagnose what is wrong with it, then chat with an AI assistant about it. A botanist is available when it matters.

It has a plant library, care guides, and watering and repotting reminders.

It is made of a Flutter phone and web app, a separate specialist app, a Laravel API with MariaDB, Redis and Reverb for live chat, a Python image recognition service, and OpenAI for the assistant. Meysam worked on the apps, the backend, the system design, the servers and the monitoring. The UI/UX team provided the designs, and Meysam reworked a lot of that UI so it was easier to use. The product idea itself was not his, and the image recognition model was made by the company's AI team: Meysam wrapped it in a Flask service and connected it to the app.

Giyahban is a product of Hosh Afzar Tose'e Elm, where Meysam worked as a full-stack software engineer from August 2023 to September 2026. He has moved on to focus on Eshterakyar, and he is still on call for Giyahban if something breaks. Live at giyahban.com since 2024.

The demo videos on the page show the real app running on a demo account.",
            ],
            [
                'source_type' => 'project',
                'title'       => 'Project background',
                'content'     => "Background the project cards do not carry (the cards themselves are listed separately):

Hotel reservation team sync: a client project Meysam built at Hosh Afzar Tose'e Elm for a hotel's reservation system. Staff use company phones only and know the logging is part of the job.

SedayeZarand News Agency: a long-running monthly support contract since 2017. He built their Android app in 2017 and a newsroom app in 2021 so editors could publish from anywhere.

University student app: Android only. The university is deliberately not named; if asked, say Meysam prefers not to name it.

Live class board: Meysam's own graduation project idea. The university kept it and uses it daily. It was unpaid.

Weekly meal QR bot: a Telegram bot that sends a student all of their meal QR codes for the week, one message per code, each captioned with the food, the meal (breakfast, lunch or dinner) and the day. He built it on his own initiative to save himself the hassle, then it spread to many students.

Messenger gateways for Eshterakyar: written in Go and Python. When asked about them, talk about the languages and the approach.

Egg incubator (own hardware product, from 2018): Meysam built and sold egg incubators to people who raise chickens and other birds. The device holds temperature and humidity steady and a DC motor turns the eggs on a schedule until they hatch after about 21 days. It runs on boards he designed and hand-soldered around the ATmega328P (the chip in an Arduino Uno), with DS18B20 and DHT11 sensors, relays for the heater and fan, a 16x2 LCD and a 12V supply. He also makes his own Arduino Uno compatible boards.

Go-kart (for fun, October 2017 to February 2018): Meysam designed and built a go-kart himself. He cut and welded the steel tube frame, built the steering and wiring, and fitted a motorcycle engine. The build photos are in the playground section.

Playground: Three.js experiments (a galaxy generator that runs live on this page, particles, a haunted house, physics, an aim trainer), Discord and Telegram bots since 2022, a workout planner, a publisher bot, Arduino hardware since 2018, a go-kart he welded himself with a motorcycle engine, and 3D modeling in Blender as a beginner.",
            ],
            [
                'source_type' => 'bio',
                'title'       => 'Work history',
                'content'     => "Hosh Afzar Tose'e Elm: Full-Stack Software Engineer, August 2023 to September 2026. Giyahban and client projects, from the apps to the servers. He left to focus on Eshterakyar and is still on call there when something breaks.
Eshterakyar: Founder, May 2025 to now (launched June 2026).
SedayeZarand News Agency: ongoing contract since September 2017. Android app, website and automation.
Freelance: apps and websites since March 2022.
Hiam: Laravel Developer on a remote contract, October to December 2023. Built and documented REST API endpoints (Swagger/OpenAPI) in an existing Laravel codebase, following the team's architecture, with code review on every change. He later carried the Repository Pattern and API contract practice into a Laravel rebuild he led.

Education: B.Sc. in Computer Engineering (professional), Technical and Vocational University, September 2021 to February 2026. His graduation project was the live class board.

Languages: English is his working language, at a fluent level (about C1). He learned some Spanish for fun (about A2). He loves languages and watches a lot of language content, so he can follow bits of many more. He is based in Yerevan, Armenia, and is open to relocation.

Timeline: 2017 first Android app. 2018 hardware. 2021 newsroom app, started his degree. 2022 first freelance work. 2023 joined Hosh Afzar Tose'e Elm. 2024 Giyahban and the forwarding system for the news agency. 2025 started building Eshterakyar, MatnGar ships. 2026 Eshterakyar launched in June, finished his degree, moved on from Hosh Afzar Tose'e Elm to focus on Eshterakyar, messenger gateways in Go and Python, Simaye Zarand, the live class board, the weekly meal QR bot, Byroad.",
            ],
            [
                'source_type' => 'bio',
                'title'       => 'What others say',
                'content'     => "From recommendation letters, February 2026.
Seyed Mohammad Naser Hosseini, Managing Director of Hosh Afzar Tose'e Elm, praised his ability to take ownership of complex technical responsibilities and to approach challenges with independence and careful consideration.
Dr. Javad Zamani, owner of SedayeZarand News Agency, wrote that he consistently went above and beyond his defined duties to solve problems and improve work quality.
Never share the referees' contact details.",
            ],
            [
                'source_type' => 'bio',
                'title'       => 'Meysam and AI',
                'content'     => "Meysam works the AI-era way: AI writes a lot of the code, and he owns the decisions, the architecture and the quality bar. That is why he is not limited to one stack and can learn a new language or framework in days.

He also builds AI into products: plant recognition and an AI assistant in Giyahban, and the on-call assistant on this page, which can answer questions and drive the page.",
            ],
            [
                'source_type' => 'availability',
                'title'       => 'Availability',
                'content'     => "Meysam works on Eshterakyar now and is open to full-stack software engineer, product engineer and founding engineer roles: remote, on-site, or relocating. Startups and product teams where one engineer owns a lot are the best fit.",
            ],
            [
                'source_type' => 'contact',
                'title'       => 'How to reach Meysam',
                'content'     => "Email: mey.rezazadeh@gmail.com\nTelegram: @meysamrezazadeh (https://t.me/meysamrezazadeh)\nLinkedIn: https://linkedin.com/in/meysamrezazadeh\nThe contact form at the bottom of the page also works.",
            ],
            [
                'source_type' => 'limits',
                'title'       => 'What is not on the page yet',
                'content'     => "The CV can be downloaded from the page. For anything not in these notes, visitors should ask Meysam directly. Telegram or email is the fastest way to reach him.",
            ],
        ];

        $titles = [];
        foreach ($entries as $i => $entry) {
            $titles[] = $entry['title'];
            KnowledgeBase::updateOrCreate(
                ['title' => $entry['title']],
                $entry + ['is_active' => true, 'display_order' => $i + 1]
            );
        }

        KnowledgeBase::whereNotIn('title', $titles)->update(['is_active' => false]);
    }
}
