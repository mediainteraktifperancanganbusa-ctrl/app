<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\YouTubeVideo;

class YouTubeVideoSeeder extends Seeder
{
    public function run(): void
    {
        $videos = [
            [
                'title' => 'Basic Sewing Tutorial',
                'youtube_id' => 'v5twzIsz1xY',
                'description' => 'Basic sewing introduction for beginners.',
                'duration' => 'PT12M',
                'thumbnail' => 'https://img.youtube.com/vi/v5twzIsz1xY/hqdefault.jpg',
                'channel_id' => 'UC-SewTutorial',
                'channel_title' => 'Sewing Class',
                'category_id' => 26,
                'view_count' => 55000,
                'like_count' => 2100,
                'dislike_count' => 0,
                'comment_count' => 400,
                'tags' => 'sewing,fashion,busana',
                'published_at' => now()->subDays(90),
                'is_used' => true,
            ],
            [
                'title' => 'Fashion History in 10 Minutes',
                'youtube_id' => '75yuQIj4SzI',
                'description' => 'A quick overview of global fashion history.',
                'duration' => 'PT10M',
                'thumbnail' => 'https://img.youtube.com/vi/75yuQIj4SzI/hqdefault.jpg',
                'channel_id' => 'UC-Fashion101',
                'channel_title' => 'Fashion School',
                'category_id' => 22,
                'view_count' => 78000,
                'like_count' => 3500,
                'dislike_count' => 0,
                'comment_count' => 900,
                'tags' => 'fashion,fashion,busana',
                'published_at' => now()->subDays(180),
                'is_used' => false,
            ],
            [
                'title' => 'Textile Materials Explained',
                'youtube_id' => '0XMnTKTELBs',
                'description' => 'Understanding different textile materials.',
                'duration' => 'PT8M',
                'thumbnail' => 'https://img.youtube.com/vi/0XMnTKTELBs/hqdefault.jpg',
                'channel_id' => 'UC-TextileEdu',
                'channel_title' => 'Textile Academy',
                'category_id' => 27,
                'view_count' => 32000,
                'like_count' => 1600,
                'dislike_count' => 0,
                'comment_count' => 300,
                'tags' => 'textile,fashion,materials',
                'published_at' => now()->subDays(60),
                'is_used' => false,
            ],
            [
                'title' => 'How to Draw Fashion Sketches',
                'youtube_id' => '3RfYX7o9RbE',
                'description' => 'Learn the basics of fashion illustration.',
                'duration' => 'PT15M',
                'thumbnail' => 'https://img.youtube.com/vi/3RfYX7o9RbE/hqdefault.jpg',
                'channel_id' => 'UC-ArtFashion',
                'channel_title' => 'Fashion Design Art School',
                'category_id' => 24,
                'view_count' => 95000,
                'like_count' => 4300,
                'dislike_count' => 0,
                'comment_count' => 1100,
                'tags' => 'sketch,fashion design,busana',
                'published_at' => now()->subDays(250),
                'is_used' => false,
            ],
            [
                'title' => 'Understanding Fabric Types',
                'youtube_id' => 'xrXVnOsvBxc',
                'description' => 'A guide to fabric types and usage.',
                'duration' => 'PT9M',
                'thumbnail' => 'https://img.youtube.com/vi/xrXVnOsvBxc/hqdefault.jpg',
                'channel_id' => 'UC-FabricChannel',
                'channel_title' => 'Fabric Institute',
                'category_id' => 26,
                'view_count' => 41000,
                'like_count' => 2000,
                'dislike_count' => 0,
                'comment_count' => 350,
                'tags' => 'fabric,textile,sewing',
                'published_at' => now()->subDays(140),
                'is_used' => false,
            ]
        ];

        foreach ($videos as $v) {
            YouTubeVideo::create($v);
        }
    }
}
