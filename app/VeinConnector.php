<?php

namespace App;

use Saloon\Http\Connector;

class VeinConnector extends Connector
{

    /**
     * @inheritDoc
     */
    public function resolveBaseUrl(): string
    {
        return config("veinmc.url");
    }

    protected function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'artemis-token' => config("veinmc.token"),
        ];
    }
}
