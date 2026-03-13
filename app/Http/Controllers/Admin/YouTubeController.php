<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\YouTubeVideo;
use Illuminate\Http\Request;
use Google_Client;
use Google_Service_YouTube;

class YouTubeController extends Controller
{
    protected function getClient()
    {
        $client = new Google_Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $client->addScope(Google_Service_YouTube::YOUTUBE_READONLY);
        $client->setAccessType('offline');

        $tokenPath = storage_path('app/google_token.json');
        if (!file_exists($tokenPath)) {
            throw new \Exception('Token OAuth belum tersedia.');
        }

        $token = json_decode(file_get_contents($tokenPath), true);
        $client->setAccessToken($token);

        if ($client->isAccessTokenExpired()) {
            $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
            file_put_contents($tokenPath, json_encode($client->getAccessToken()));
        }

        return $client;
    }

    public function index()
    {
        $videos = YouTubeVideo::latest()->paginate(10);
        $authorized = $this->isAuthorized();
        return view('admin.youtube.index', compact('videos', 'authorized'));
    }

    // Tombol untuk ambil metadata video dari channel
    public function fetchChannelVideos()
    {
        if (!$this->isAuthorized()) {
            return redirect()->route('admin.youtube.index')
                             ->with('error', 'Token Google belum tersedia atau sudah expired.');
        }

        try {
            $client = $this->getClient();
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

                    // Cek dulu di database, kalau sudah ada skip
                    if (YouTubeVideo::where('youtube_id', $videoId)->exists()) {
                        continue;
                    }

                    $videos[] = $videoId;
                }

                $nextPageToken = $response->getNextPageToken();
            } while ($nextPageToken);

            // Ambil detail video (judul, deskripsi, thumbnail, durasi)
            foreach (array_chunk($videos, 50) as $videoChunk) { // batch 50
                $details = $youtube->videos->listVideos('snippet,contentDetails', [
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

            return redirect()->route('admin.youtube.index')
                             ->with('success', 'Metadata video berhasil diambil dari channel.');

        } catch (\Exception $e) {
            return redirect()->route('admin.youtube.index')
                             ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function isAuthorized(): bool
    {
        $tokenPath = storage_path('app/google_token.json');
        if (!file_exists($tokenPath)) return false;

        $token = json_decode(file_get_contents($tokenPath), true);
        return isset($token['access_token']);
    }

    public function oauth()
    {
        $client = new Google_Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $client->addScope(Google_Service_YouTube::YOUTUBE_READONLY);
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        $authUrl = $client->createAuthUrl();
        return redirect($authUrl);
    }

    public function callback(Request $request)
    {
        if (!$request->has('code')) {
            return redirect()->route('admin.youtube.index')->with('error', 'Google OAuth gagal.');
        }

        $client = new Google_Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));

        $accessToken = $client->fetchAccessTokenWithAuthCode($request->code);

        // Simpan token ke storage
        file_put_contents(storage_path('app/google_token.json'), json_encode($accessToken));

        return redirect()->route('admin.youtube.index')->with('success', 'Token Google berhasil dibuat!');
    }
}
