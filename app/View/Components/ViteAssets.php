<?php

namespace App\View\Components;

use Illuminate\Support\Facades\Log;
use Illuminate\View\Component;
use Throwable;

class ViteAssets extends Component
{
    /**
     * @param  array<int, string>|string  $assets
     */
    public function __construct(
        public array|string $assets,
    ) {}

    public function html(): string
    {
        $entries = is_array($this->assets) ? $this->assets : [$this->assets];

        try {
            $tags = $this->tagsFromManifest($entries);
            if ($tags !== '') {
                return $tags;
            }
        } catch (Throwable $e) {
            report($e);
        }

        try {
            return (string) app(\Illuminate\Foundation\Vite::class)(...$entries);
        } catch (Throwable $e) {
            report($e);
            Log::error('Assets Vite indisponíveis. Rode npm run build e publique public/build/.', [
                'entries' => $entries,
            ]);

            return '';
        }
    }

    /**
     * Gera <link>/<script> lendo o manifest — mais confiável em hospedagem compartilhada.
     */
    private function tagsFromManifest(array $entries): string
    {
        $buildDir = 'build';
        $manifestPath = public_path($buildDir.'/manifest.json');

        if (! is_file($manifestPath)) {
            return '';
        }

        $manifest = json_decode(
            (string) file_get_contents($manifestPath),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $tags = [];
        $stylesheets = [];

        foreach ($entries as $entry) {
            if (! isset($manifest[$entry])) {
                continue;
            }

            $chunk = $manifest[$entry];

            if (str_ends_with($entry, '.css') && isset($chunk['file'])) {
                $stylesheets[$chunk['file']] = true;
            }

            if (str_ends_with($entry, '.js') && isset($chunk['file'])) {
                $tags[] = sprintf(
                    '<script type="module" src="%s"></script>',
                    e(asset($buildDir.'/'.$chunk['file']))
                );

                foreach ($chunk['css'] ?? [] as $cssFile) {
                    $stylesheets[$cssFile] = true;
                }
            }
        }

        foreach (array_keys($stylesheets) as $cssFile) {
            array_unshift($tags, sprintf(
                '<link rel="stylesheet" href="%s" />',
                e(asset($buildDir.'/'.$cssFile))
            ));
        }

        return implode("\n", $tags);
    }

    public function render()
    {
        return view('components.vite-assets');
    }
}
