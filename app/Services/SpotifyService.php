<?php

namespace App\Services;

use GuzzleHttp\Client;

class SpotifyService
{
    protected $clientId;
    protected $clientSecret;
    protected $http;

    public function __construct()
    {
        $this->clientId = config('services.spotify.client_id');
        $this->clientSecret = config('services.spotify.client_secret');
        $this->http = new Client(['base_uri' => 'https://api.spotify.com/v1/']);
    }

    public function getAccessToken()
    {
        $response = (new Client())->post('https://accounts.spotify.com/api/token', [
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode($this->clientId . ':' . $this->clientSecret)
            ],
            'form_params' => [
                'grant_type' => 'client_credentials'
            ]
        ]);

        $data = json_decode($response->getBody(), true);
        return $data['access_token'] ?? null;
    }

    public function getArtistTopTracks($artistId, $country = 'US')
    {
        $token = $this->getAccessToken();
        if (!$token) return [];

        $response = $this->http->get("artists/{$artistId}/top-tracks", [
            'query' => ['market' => $country],
            'headers' => ['Authorization' => "Bearer {$token}"]
        ]);

        return json_decode($response->getBody(), true)['tracks'] ?? [];
    }

    public function searchArtist($name)
    {
        $token = $this->getAccessToken();
        if (!$token) return null;

        $response = $this->http->get("search", [
            'query' => [
                'q' => $name,
                'type' => 'artist',
                'limit' => 1
            ],
            'headers' => [
                'Authorization' => "Bearer {$token}"
            ]
        ]);

        $data = json_decode($response->getBody(), true);
        return $data['artists']['items'][0]['id'] ?? null;
    }

    public function getArtistTopTracksByName($name, $country = 'US')
    {
        $artistId = $this->searchArtist($name);
        if (!$artistId) return [];

        return $this->getArtistTopTracks($artistId, $country);
    }
}
