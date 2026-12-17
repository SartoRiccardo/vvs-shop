<?php

namespace Webkul\SocialLogin\Socialite;

use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\User;

class TwitterOAuth2Provider extends AbstractProvider
{
    /**
     * The scopes being requested.
     *
     * @var array
     */
    protected $scopes = [
        'users.read',
        'users.email',
        'tweet.read',
    ];

    /**
     * X rejects comma-joined scopes.
     *
     * @var string
     */
    protected $scopeSeparator = ' ';

    /**
     * X requires PKCE — without the code_challenge the authorize endpoint
     * denies every request with "you didn't provide access to the app",
     * regardless of scopes or app settings.
     *
     * @var bool
     */
    protected $usesPKCE = true;

    /**
     * Get the authentication URL for the provider.
     *
     * @param  string  $state
     */
    protected function getAuthUrl($state): string
    {
        return $this->buildAuthUrlFromBase(
            'https://twitter.com/i/oauth2/authorize', $state
        );
    }

    /**
     * Get the token URL for the provider.
     */
    protected function getTokenUrl(): string
    {
        return 'https://api.twitter.com/2/oauth2/token';
    }

    /**
     * X requires confidential clients to authenticate the token exchange
     * with HTTP Basic auth (client id as user, secret as password).
     */
    protected function getTokenHeaders($code): array
    {
        return [
            'Accept' => 'application/json',
            'Authorization' => 'Basic '.base64_encode($this->clientId.':'.$this->clientSecret),
        ];
    }

    /**
     * Get the raw user for the given access token.
     *
     * @param  string  $token
     */
    protected function getUserByToken($token)
    {
        $response = $this->getHttpClient()->get(
            'https://api.twitter.com/2/users/me', [
                'headers' => [
                    'Authorization' => 'Bearer '.$token,
                ],
                'query' => [
                    'user.fields' => 'id,name,username,profile_image_url,confirmed_email',
                ],
            ]
        );

        return json_decode($response->getBody(), true)['data'] ?? [];
    }

    /**
     * Map the raw user array to a Socialite User instance.
     */
    protected function mapUserToObject(array $user): User
    {
        return (new User)->setRaw($user)->map([
            'id' => $user['id'],
            'nickname' => $user['username'] ?? null,
            'name' => $user['name'] ?? null,
            'email' => $user['confirmed_email'] ?? null,
            'avatar' => $user['profile_image_url'] ?? null,
        ]);
    }
}
