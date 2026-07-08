<?php

function image(string $path, int $width, int $height): string {
    return app(\App\Service\ImagePathGenerator::class)->generate($path, $width, $height);
}

/*
    - Pour l'utiliser, composer.json - autoload
        - "files" : ["app/helpers.php"] - composer dump-autoload
*/