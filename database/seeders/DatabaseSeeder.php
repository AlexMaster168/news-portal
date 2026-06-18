<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Article;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'bio' => 'Site administrator',
                'location' => 'New York',
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'john@example.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'bio' => 'Tech enthusiast and writer',
                'location' => 'San Francisco',
            ]
        );

        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Latest tech news and innovations'],
            ['name' => 'Business', 'slug' => 'business', 'description' => 'Business news and market updates'],
            ['name' => 'Sports', 'slug' => 'sports', 'description' => 'Sports news and events'],
            ['name' => 'Entertainment', 'slug' => 'entertainment', 'description' => 'Entertainment and celebrity news'],
            ['name' => 'Science', 'slug' => 'science', 'description' => 'Scientific discoveries and research'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }

        $tags = ['breaking', 'trending', 'exclusive', 'interview', 'analysis', 'opinion', 'tutorial'];
        foreach ($tags as $tag) {
            Tag::firstOrCreate(['name' => ucfirst($tag)], ['slug' => $tag]);
        }

        $articles = [
            [
                'title' => 'Revolutionary AI Technology Changes Everything',
                'excerpt' => 'A new artificial intelligence breakthrough promises to transform how we work and live.',
                'content' => "Artificial intelligence has taken another leap forward with the announcement of a revolutionary new technology that promises to change every aspect of our daily lives.\n\nThe new system, developed by leading researchers in the field, can understand and process human language with unprecedented accuracy, making it possible for machines to truly understand context and nuance.\n\nExperts believe this technology will have far-reaching implications for healthcare, education, and business, potentially solving some of the world's most pressing challenges.",
                'category_slug' => 'technology',
                'is_featured' => true,
                'views' => 1250,
            ],
            [
                'title' => 'Global Markets Reach New Heights',
                'excerpt' => 'Stock markets around the world hit record highs as investor confidence grows.',
                'content' => "Global financial markets reached new all-time highs today as positive economic data and strong corporate earnings boosted investor confidence.\n\nThe S&P 500, Dow Jones, and NASDAQ all closed at record levels, while European and Asian markets followed suit with significant gains.\n\nAnalysts attribute the rally to strong employment numbers, rising consumer spending, and optimistic forecasts for the coming quarter.",
                'category_slug' => 'business',
                'is_featured' => true,
                'views' => 890,
            ],
            [
                'title' => 'Championship Finals Set for Epic Showdown',
                'excerpt' => 'The two best teams will face off in what promises to be an unforgettable championship game.',
                'content' => "Sports fans around the world are gearing up for what promises to be one of the most exciting championship games in recent memory.\n\nAfter months of intense competition, the two remaining teams have proven themselves worthy of competing for the ultimate prize.\n\nBoth teams have shown exceptional skill, determination, and teamwork throughout the tournament, making this final matchup truly unpredictable.",
                'category_slug' => 'sports',
                'is_featured' => true,
                'views' => 2100,
            ],
            [
                'title' => 'Summer Blockbuster Breaks Box Office Records',
                'excerpt' => 'The highly anticipated summer movie has exceeded all expectations at the box office.',
                'content' => "The summer's most anticipated movie has officially broken box office records, earning more than $500 million worldwide in its opening weekend.\n\nThe film, which features an all-star cast and groundbreaking visual effects, has received widespread acclaim from both critics and audiences.\n\nStudio executives are already discussing plans for a sequel, given the overwhelming success of the first installment.",
                'category_slug' => 'entertainment',
                'views' => 1560,
            ],
            [
                'title' => 'Scientists Discover New Species in Deep Ocean',
                'excerpt' => 'A team of marine biologists has discovered previously unknown species in the deep ocean.',
                'content' => "A team of marine biologists working aboard a research vessel has made an extraordinary discovery: several new species of deep-sea creatures that have never been documented before.\n\nThe discovery was made using advanced submersible technology that allowed researchers to explore depths previously inaccessible to humans.\n\nScientists believe these findings could provide valuable insights into the evolution of marine life and help inform conservation efforts.",
                'category_slug' => 'science',
                'views' => 780,
            ],
        ];

        foreach ($articles as $articleData) {
            $category = Category::where('slug', $articleData['category_slug'])->first();

            $article = Article::firstOrCreate(
                ['title' => $articleData['title']],
                [
                    'user_id' => $admin->id,
                    'category_id' => $category->id,
                    'slug' => \Illuminate\Support\Str::slug($articleData['title']),
                    'excerpt' => $articleData['excerpt'] ?? null,
                    'content' => $articleData['content'],
                    'is_featured' => $articleData['is_featured'] ?? false,
                    'is_published' => true,
                    'published_at' => now()->subDays(rand(1, 30)),
                    'views' => $articleData['views'] ?? 0,
                ]
            );

            if ($article->wasRecentlyCreated) {
                $article->tags()->attach(Tag::inRandomOrder()->take(rand(1, 3))->pluck('id'));
            }
        }
    }
}