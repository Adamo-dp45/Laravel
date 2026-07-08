<?php

namespace App\Service;

use League\Glide\Responses\ResponseFactoryInterface;
use League\Flysystem\FilesystemOperator;

class ResponseFactory implements ResponseFactoryInterface
{
    public function create(FilesystemOperator $cache, string $path)
    {
        $contents = $cache->read($path);
        return response($contents, 200, ['Content-Type' => 'image/jpeg']);
    }
}