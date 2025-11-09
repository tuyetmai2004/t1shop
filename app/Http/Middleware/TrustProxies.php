<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * Liệt kê proxy đáng tin (IP/CIDR) hoặc dùng '*'
     * nếu toàn bộ traffic đi qua proxy/CDN của bạn.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies = '*';
    // Ví dụ chỉ tin dải private và Cloudflare (thay bằng dải thực tế của bạn):
    // protected $proxies = [
    //     '10.0.0.0/8',
    //     '172.16.0.0/12',
    //     '192.168.0.0/16',
    //     '173.245.48.0/20', '103.21.244.0/22', // ...
    // ];

    /**
     * Sử dụng toàn bộ các header X-Forwarded-* và tương thích AWS ELB.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR  |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO|
        Request::HEADER_X_FORWARDED_AWS_ELB;
}
