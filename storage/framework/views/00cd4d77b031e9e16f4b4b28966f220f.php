<?php
    $defaultFormatMethod = 'scale';
    $retrieveFormattedVideo = cloudinary()->getVideoTag($publicId ?? '')
                                    ->setAttributes(['controls', 'loop', 'preload'])
                                    ->fallback('Your browser does not support HTML5 video tagsssss.')
                                    ->$defaultFormatMethod($width ?? '', $height ?? '');
?>
<?php /**PATH C:\rstoresV1R\busflow\vendor\cloudinary-labs\cloudinary-laravel\resources\views\components\video.blade.php ENDPATH**/ ?>