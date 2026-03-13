<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\YouTubeVideo;
use Google_Client;
use Google_Service_YouTube;

class FetchYouTubeVideos extends Command
{
    protected $signature = 'youtube:fetch';
    protected $description = 'Fetch latest videos from YouTube channel';

    public function handle()
    {
        try {
            $client = new Google_Client();
            $client->setClientId(env('GOOGLE_CLIENT_ID'));
            $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
            $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
            $client->addScope(Google_Service_YouTube::YOUTUBE_READONLY);
            $client->setAccessType('offline');

            $tokenPath = storage_path('app/google_token.json');
            if (!file_exists($tokenPath)) {
                $this->error("Google token not found!");
                return 1;
            }

            $token = json_decode(file_get_contents($tokenPath), true);
            $client->setAccessToken($token);

            if ($client->isAccessTokenExpired()) {
                $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
                file_put_contents($tokenPath, json_encode($client->getAccessToken()));
            }

            $youtube = new Google_Service_YouTube($client);
            $channelId = env('YOUTUBE_CHANNEL_ID');
            $videos = [];
            $nextPageToken = null;

            do {
                $response = $youtube->search->listSearch('id', [
                    'channelId' => $channelId,
                    'maxResults' => 50,
                    'order' => 'date',
                    'pageToken' => $nextPageToken,
                    'type' => 'video'
                ]);

                foreach ($response->getItems() as $item) {
                    $videoId = $item->getId()->getVideoId();
                    if (YouTubeVideo::where('youtube_id', $videoId)->exists()) continue;
                    $videos[] = $videoId;
                }

                $nextPageToken = $response->getNextPageToken();
            } while ($nextPageToken);

            foreach (array_chunk($videos, 50) as $videoChunk) {
                $details = $youtube->videos->listVideos('snippet,contentDetails,statistics', [
                    'id' => implode(',', $videoChunk)
                ]);

                foreach ($details->getItems() as $video) {
                    $snippet = $video->getSnippet();
                    $contentDetails = $video->getContentDetails();
                    $statistics = $video->getStatistics();

                    YouTubeVideo::create([
                        'youtube_id'    => $video->getId(),
                        'title'         => $snippet->getTitle(),
                        'description'   => $snippet->getDescription(),
                        'thumbnail'     => $snippet->getThumbnails()->getDefault()->getUrl(),
                        'duration'      => $contentDetails ? $contentDetails->getDuration() : null,
                        'channel_id'    => $snippet ? $snippet->getChannelId() : null,
                        'channel_title' => $snippet ? $snippet->getChannelTitle() : null,
                        'category_id'   => $snippet ? $snippet->getCategoryId() : null,
                        'view_count'    => $statistics ? $statistics->getViewCount() : null,
                        'like_count'    => $statistics ? $statistics->getLikeCount() : null,
                        'dislike_count' => $statistics ? $statistics->getDislikeCount() : null,
                        'comment_count' => $statistics ? $statistics->getCommentCount() : null,
                        'tags'          => $snippet && $snippet->getTags() ? implode(',', $snippet->getTags()) : null,
                        'published_at'  => $snippet ? $snippet->getPublishedAt() : null,
                    ]);
                }
            }

            $this->info("YouTube videos fetched successfully!");
            return 0;

        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }
    }
}
