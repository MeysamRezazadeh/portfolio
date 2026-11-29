<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Identity
            ['key' => 'owner_name',     'value' => 'Meysam Rezazadeh',          'group' => 'identity', 'label' => 'Full name'],
            ['key' => 'owner_title',    'value' => 'Full-Stack Software Engineer', 'group' => 'identity', 'label' => 'Professional title'],
            ['key' => 'owner_tagline',  'value' => 'I build the whole thing. The idea, the app, the server it runs on, and the alert that fires before it breaks.', 'group' => 'identity', 'label' => 'Hero tagline'],
            ['key' => 'owner_bio_short','value' => 'Product-minded engineer. I find the need, design how people will use it, build the apps and the backend, ship it, and keep it running.', 'group' => 'identity', 'label' => 'Short bio (hero)'],
            ['key' => 'stack_statement','value' => "I don't marry a stack. I started with Laravel and Flutter. Today I use whatever the problem needs and learn it fast. What never changes: it ships stable, safe and fast, and it stays up.", 'group' => 'identity', 'label' => 'Stack statement'],
            ['key' => 'owner_location', 'value' => 'Yerevan, Armenia',           'group' => 'identity', 'label' => 'Current location'],
            ['key' => 'availability',   'value' => 'Open to full-stack, product and founding engineer roles. Remote, on-site, or relocating.', 'group' => 'identity', 'label' => 'Availability statement'],

            // Contact
            ['key' => 'email',          'value' => 'mey.rezazadeh@gmail.com',   'group' => 'contact', 'label' => 'Email address'],
            ['key' => 'telegram',       'value' => '@meysamrezazadeh',           'group' => 'contact', 'label' => 'Telegram handle'],
            ['key' => 'telegram_url',   'value' => 'https://t.me/meysamrezazadeh', 'group' => 'contact', 'label' => 'Telegram link'],

            // Social / profiles
            ['key' => 'github_url',     'value' => 'https://github.com/meysamrezazadeh',         'group' => 'social', 'label' => 'GitHub URL'],
            ['key' => 'linkedin_url',   'value' => 'https://linkedin.com/in/meysamrezazadeh',    'group' => 'social', 'label' => 'LinkedIn URL'],

            // SEO
            ['key' => 'seo_title',      'value' => 'Meysam Rezazadeh, Full-Stack Software Engineer', 'group' => 'seo', 'label' => 'Default SEO title'],
            ['key' => 'seo_description','value' => 'Full-stack software engineer in Yerevan, Armenia. I build products end to end: the idea, Flutter apps, Laravel backends, infrastructure and monitoring. Creator of Eshterakyar.', 'group' => 'seo', 'label' => 'Default meta description'],
            ['key' => 'seo_keywords',   'value' => 'full-stack engineer, product engineer, founding engineer, Laravel, Flutter, SaaS, Yerevan, hire, portfolio', 'group' => 'seo', 'label' => 'Meta keywords'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                array_merge(['type' => 'string'], $setting)
            );
        }
    }
}