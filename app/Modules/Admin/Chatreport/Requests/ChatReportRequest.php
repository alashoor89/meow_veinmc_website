<?php

namespace App\Modules\Admin\Chatreport\Requests;

use Illuminate\Support\Facades\Cache;
use Saloon\CachePlugin\Contracts\Cacheable;
use Saloon\CachePlugin\Contracts\Driver;
use Saloon\CachePlugin\Drivers\LaravelCacheDriver;
use Saloon\CachePlugin\Traits\HasCaching;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class ChatReportRequest extends Request implements Cacheable
{

    use HasCaching;

    protected Method $method = Method::GET;

    public function __construct(public string $id){
    }

    public function resolveEndpoint(): string
    {
        return '/admin/chatreport/' . $this->id;
    }

    public function resolveCacheDriver(): Driver
    {
        return new LaravelCacheDriver(Cache::store('redis'));
    }

    public function cacheExpiryInSeconds(): int
    {
        return 3600 * 6; // 6 hrs
    }
}
