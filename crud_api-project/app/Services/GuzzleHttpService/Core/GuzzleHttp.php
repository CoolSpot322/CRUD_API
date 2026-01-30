<?php 

namespace App\Services\GuzzleHttpService\Core;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;


class GuzzleHttp
{
    private array $headers = ['Content-Type' => 'application/json'];
    private string $method = 'GET';
    private string $uri = '';
    private string|array $query = '';
    private string|array $json = '';

    public function sendRequest(): array
    {
        $client = new Client();
        
        try {
            $options = [
                'headers' => $this->headers
            ];

            if ($this->json) {
                $options['json'] = $this->json;
            }

            if ($this->query) {
                $options['query'] = $this->query;
            }

            $response = $client->request(
                $this->method,
                $this->uri,
                $options
            );
        } catch (GuzzleException $e) {
            return [
                'response' => json_decode($response->getBody()->getContents(), true),
                'error' => $e->getMessage()
            ];
        }

        return [
            'responser' => $response,
            'error' => null
        ];
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function setMethod(string $method): GuzzleHttp
    {
        $this->method = $method;

        return $this;
    }

    public function getUri(): string
    {
        return $this->uri;
    }

    public function setUri(string $uri): GuzzleHttp
    {
        $this->uri = $uri;

        return $this;
    }

    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function setHeaders(array $headers): GuzzleHttp
    {
        $this->headers = $headers;

        return $this;
    }

    public function getQuery(): string
    {
        return $this->query;
    }

    public function setQuery(string|array $query): GuzzleHttp
    {
        $this->query = $query;

        return $this;
    }

    public function getJson(): string|array
    {
        return $this->json;
    }

    public function setJson(string|array $json): GuzzleHttp
    {
        $this->json = $json;

        return $this;
    }
}