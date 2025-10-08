<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $user = User::factory()->create([
            'name' => 'Max Mueller',
            'email' => 'max.mueller@firma.com',
            // 'password' => 'Maxi1174'
        ]);

        Listing::create(
            [
                'user_id' => $user->id,
                'title' => 'Senior Backend Developer',
                'tags' => 'php, laravel, mysql',
                'company' => 'Innovate Solutions Inc.',
                'location' => 'Remote',
                'email' => 'hr@innovatesolutions.com',
                'website' => 'https://innovatesolutions.com',
                'description' => 'Develop and maintain scalable server-side logic and databases for our flagship products. Requires 5+ years experience.',
            ]);

        Listing::create([
            'user_id' => $user->id,
            'title' => 'Marketing Specialist',
            'tags' => 'digital, seo, content',
            'company' => 'GrowthAccel Agency',
            'location' => 'New York, NY',
            'email' => 'careers@growthaccel.com',
            'website' => 'https://growthaccel.net',
            'description' => 'Plan and execute all digital marketing campaigns, including SEO/SEM, social media, and display advertising.',
        ]);

        Listing::create([
            'user_id' => $user->id,
            'title' => 'UI/UX Designer',
            'tags' => 'figma, sketch, prototyping',
            'company' => 'Creative Flow Studios',
            'location' => 'Austin, TX',
            'email' => 'jobs@creativeflow.design',
            'website' => 'https://creativeflow.design',
            'description' => 'Design and iterate on user interfaces and experiences for mobile and web applications. Portfolio required.',
        ]);

        Listing::create([
            'user_id' => $user->id,
            'title' => 'Data Scientist',
            'tags' => 'python, r, machine learning',
            'company' => 'Analytics Powerhouse',
            'location' => 'Seattle, WA',
            'email' => 'recruiting@analyticspower.io',
            'website' => 'https://analyticspower.io',
            'description' => 'Build and deploy machine learning models to solve complex business problems and generate actionable insights.',
        ]);

        Listing::create([
            'user_id' => $user->id,
            'title' => 'Customer Support Rep',
            'tags' => 'support, helpdesk, remote',
            'company' => 'Global Service Co.',
            'location' => 'Remote',
            'email' => 'apply@globalserviceco.org',
            'website' => 'https://globalserviceco.org',
            'description' => 'Provide exceptional customer service via email, chat, and phone. Must be available during PST business hours.',
        ]);

        Listing::create([
            'user_id' => $user->id,
            'title' => 'DevOps Engineer',
            'tags' => 'aws, docker, kubernetes',
            'company' => 'CloudNine Tech',
            'location' => 'London, UK',
            'email' => 'devops@cloudninetech.co.uk',
            'website' => 'https://cloudninetech.co.uk',
            'description' => 'Manage and improve our continuous integration and deployment pipelines using modern cloud technologies.',
        ]);

        Listing::create([
            'user_id' => $user->id,
            'title' => 'Technical Writer',
            'tags' => 'documentation, api, markdown',
            'company' => 'DocuCraft Solutions',
            'location' => 'San Francisco, CA',
            'email' => 'techwriters@docucraft.com',
            'website' => 'https://docucraftsolutions.com',
            'description' => 'Create clear, concise, and comprehensive technical documentation for our software products and APIs.',
        ]);

        Listing::create([
            'user_id' => $user->id,
            'title' => 'Junior Frontend Developer',
            'tags' => 'react, javascript, html',
            'company' => 'WebCraft Labs',
            'location' => 'Toronto, ON',
            'email' => 'hiring@webcraftlabs.ca',
            'website' => 'https://webcraftlabs.ca',
            'description' => 'Assist in developing and maintaining user-facing features using React and modern JavaScript frameworks. Entry-level position.',
        ]);

        Listing::create([
            'user_id' => $user->id,
            'title' => 'Financial Analyst',
            'tags' => 'excel, forecasting, cpa',
            'company' => 'Wealth Management Group',
            'location' => 'Chicago, IL',
            'email' => 'financejobs@wmgltd.net',
            'website' => 'https://wmgltd.net',
            'description' => 'Conduct financial planning, analysis, and forecasting to support executive decision-making. CPA preferred.',
        ]);

        Listing::create([
            'user_id' => $user->id,
            'title' => 'Product Manager',
            'tags' => 'agile, roadmap, saas',
            'company' => 'Nexus Software',
            'location' => 'Boston, MA',
            'email' => 'pmcareers@nexussoftware.com',
            'website' => 'https://nexussoftware.com',
            'description' => 'Define and execute the product roadmap for our SaaS platform, working closely with engineering and marketing teams.',
        ]);
    }
}
