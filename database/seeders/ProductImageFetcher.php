<?php

namespace Database\Seeders;

use RuntimeException;

class ProductImageFetcher
{
    public function store(string $slug, string $photoId, string $name, int $fallbackId): string
    {
        $relative = 'products/'.$slug.'.jpg';
        $absolute = storage_path('app/public/'.$relative);

        if (! is_dir(dirname($absolute)) && ! mkdir(dirname($absolute), 0755, true) && ! is_dir(dirname($absolute))) {
            throw new RuntimeException('Unable to create product image directory.');
        }

        if (is_file($absolute) && filesize($absolute) > 4000 && $this->isImage($absolute)) {
            return $relative;
        }

        $urls = [
            'https://images.unsplash.com/photo-'.$photoId.'?auto=format&fit=crop&w=800&h=800&q=70',
            'https://picsum.photos/id/'.$fallbackId.'/800/800',
        ];

        foreach ($urls as $url) {
            if ($this->download($url, $absolute) && $this->isImage($absolute) && filesize($absolute) > 4000) {
                return $relative;
            }
        }

        $this->placeholder($absolute, $name);

        return $relative;
    }

    /**
     * @param  array<int, array{slug: string, photo: string, name: string, fallback: int}>  $items
     * @return array<string, string>
     */
    public function fetchAll(array $items): array
    {
        $directory = storage_path('app/public/products');

        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException('Unable to create product image directory.');
        }

        $pending = [];
        $paths = [];

        foreach ($items as $item) {
            $relative = 'products/'.$item['slug'].'.jpg';
            $absolute = storage_path('app/public/'.$relative);
            $paths[$item['slug']] = $relative;

            if (is_file($absolute) && filesize($absolute) > 4000 && $this->isImage($absolute)) {
                continue;
            }

            $pending[] = $item + ['absolute' => $absolute];
        }

        $this->downloadSet($pending, fn (array $item) => 'https://images.unsplash.com/photo-'.$item['photo'].'?auto=format&fit=crop&w=800&h=800&q=70');

        $pending = array_values(array_filter($pending, fn (array $item) => ! $this->isImage($item['absolute']) || filesize($item['absolute']) <= 4000));

        $this->downloadSet($pending, fn (array $item) => 'https://picsum.photos/id/'.$item['fallback'].'/800/800');

        foreach ($pending as $item) {
            if (! is_file($item['absolute']) || ! $this->isImage($item['absolute']) || filesize($item['absolute']) <= 4000) {
                $this->placeholder($item['absolute'], $item['name']);
            }
        }

        return $paths;
    }

    /**
     * @param  array<int, array{absolute: string}>  $items
     */
    private function downloadSet(array $items, callable $urlFor): void
    {
        foreach (array_chunk($items, 12) as $chunk) {
            $multi = curl_multi_init();
            $handles = [];

            foreach ($chunk as $item) {
                $file = fopen($item['absolute'], 'wb');
                $handle = curl_init($urlFor($item));
                curl_setopt_array($handle, [
                    CURLOPT_FILE => $file,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_TIMEOUT => 20,
                    CURLOPT_CONNECTTIMEOUT => 8,
                    CURLOPT_USERAGENT => 'ShopHubCatalog/1.0',
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_SSL_VERIFYHOST => 0,
                ]);
                curl_multi_add_handle($multi, $handle);
                $handles[] = [$handle, $file, $item['absolute']];
            }

            do {
                $status = curl_multi_exec($multi, $running);

                if ($running) {
                    curl_multi_select($multi, 1.0);
                }
            } while ($running && $status === CURLM_OK);

            foreach ($handles as [$handle, $file, $absolute]) {
                $code = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
                curl_multi_remove_handle($multi, $handle);
                curl_close($handle);
                fclose($file);

                if ($code >= 400 || ! $this->isImage($absolute)) {
                    @unlink($absolute);
                }
            }

            curl_multi_close($multi);
        }
    }

    private function download(string $url, string $absolute): bool
    {
        $handle = curl_init($url);

        if ($handle === false) {
            return false;
        }

        $file = fopen($absolute, 'wb');

        if ($file === false) {
            curl_close($handle);

            return false;
        }

        curl_setopt_array($handle, [
            CURLOPT_FILE => $file,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 25,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_USERAGENT => 'ShopHubCatalog/1.0',
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);

        $ok = curl_exec($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        curl_close($handle);
        fclose($file);

        if ($ok !== true || $status >= 400) {
            @unlink($absolute);

            return false;
        }

        return true;
    }

    private function isImage(string $absolute): bool
    {
        $info = @getimagesize($absolute);

        return is_array($info) && in_array($info[2] ?? 0, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true);
    }

    private function placeholder(string $absolute, string $name): void
    {
        $image = imagecreatetruecolor(800, 800);
        $background = imagecolorallocate($image, 248, 250, 252);
        $accent = imagecolorallocate($image, 22, 163, 74);
        $ink = imagecolorallocate($image, 15, 23, 42);
        imagefilledrectangle($image, 0, 0, 800, 800, $background);
        imagefilledrectangle($image, 0, 0, 800, 18, $accent);

        $font = 'C:\\Windows\\Fonts\\arial.ttf';
        $lines = explode("\n", wordwrap($name, 22, "\n"));
        $y = 340 - (count($lines) * 16);

        foreach ($lines as $line) {
            $y += 48;

            if (is_file($font)) {
                imagettftext($image, 28, 0, 70, $y, $ink, $font, $line);
            } else {
                imagestring($image, 5, 70, $y, $line, $ink);
            }
        }

        imagejpeg($image, $absolute, 90);
        imagedestroy($image);
    }
}
