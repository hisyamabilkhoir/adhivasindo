<?php

namespace App\Libraries;

use Config\Api;
use CodeIgniter\HTTP\CURLRequest;
use Config\Services;

class ApiClient
{
    protected $client;
    protected $baseURL;

    public function __construct()
    {
        $config = new Api();
        $this->baseURL = $config->baseURL;
        $this->client = Services::curlrequest([
            'baseURI' => $this->baseURL,
            'timeout' => 10,
        ]);
    }

    public function get($endpoint, $headers = [])
    {
        return $this->client->get($endpoint, ['headers' => $headers]);
    }

    public function post($endpoint, $data = [], $headers = [])
    {
        return $this->client->post($endpoint, ['form_params' => $data, 'headers' => $headers]);
    }
}
