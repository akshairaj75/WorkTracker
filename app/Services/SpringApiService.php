<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use App\Exceptions\SpringUnauthorizedException;

class SpringApiService
{
    protected $baseUrl;


    public function __construct()
    {

        $this->baseUrl = config('services.spring.base_url');
    }

    protected function client()
    {
        return Http::withToken(session('jwt'))
            ->acceptJson()
            ->baseUrl($this->baseUrl)
            ->timeout(30);
    }

    public function get($endpoint)
    {
        $response = $this->client()->get($endpoint);
        return $this->handleResponse($response);
    }

    public function post($endpoint, $data)
    {
        $response = $this->client()->post($endpoint, $data);
        return $this->handleResponse($response);
    }

    public function put(string $endpoint, array $data = [])
    {
        $response = $this->client()->put($endpoint, $data);
        return $this->handleResponse($response);
    }

    protected function handleResponse(Response $response): Response
    {
        if ($response->status() === 401) {
            throw new SpringUnauthorizedException('Session expired.');
        }
        $response->throw();

        return $response;
    }

    
    public function multipart($endpoint, array $payload, $files = null, $method = 'post')
    {
        $request = $this->client()
            ->withHeaders(['Accept' => 'application/json'])
            ->attach('data', json_encode($payload), 'data.json');

        if ($files) {
            foreach ($files as $file) {
                $request = $request->attach(
                    'files',
                    fopen($file->getRealPath(), 'r'),
                    $file->getClientOriginalName()
                );
            }
        }

        return $this->handleResponse(
            $request->$method($endpoint)
        );
    }

    public function uploadExcel(string $endpoint, $file, array $payload = []): Response
    {
        $request = $this->client()
            ->withHeaders(['Accept' => 'application/json']);

        // Attach JSON payload if provided
        if (!empty($payload)) {
            $request = $request->attach(
                'data',
                json_encode($payload),
                'data.json'
            );
        }

        // Make sure $file is an array for consistency
        $files = is_array($file) ? $file : [$file];

        foreach ($files as $f) {
            if ($f instanceof \Illuminate\Http\UploadedFile) {
                $request = $request->attach(
                    'file',
                    file_get_contents($f->getRealPath()),
                    $f->getClientOriginalName()
                );
            } elseif (is_string($f) && file_exists($f)) {
                $request = $request->attach(
                    'file',
                    file_get_contents($f),
                    basename($f)
                );
            } else {
                throw new \InvalidArgumentException('Invalid file provided for upload.');
            }
        }

        return $this->handleResponse($request->post($endpoint));
    }
}
