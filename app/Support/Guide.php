<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * The user's guide this site serves. Each runtime that can serve this app
 * ("go", "rust") has its own guide in resources/guides/<runtime>/, one
 * Markdown file per page, named NN-slug.md so the number sets the order.
 * A page's first line, "# Title", is its title.
 *
 * The site picks the guide by subdomain: graft-go.scalpels.app shows the Go
 * guide and graft-rust.scalpels.app the Rust one. Elsewhere, as on
 * localhost, it uses the runtime serving the app (GRAFT_RUNTIME), then Go.
 */
class Guide
{
    public function __construct(public readonly string $runtime) {}

    public static function for(Request $request): self
    {
        $label = explode('.', $request->getHost())[0];
        $candidates = [
            preg_match('/^graft-(\w+)$/', $label, $match) ? $match[1] : null,
            env('GRAFT_RUNTIME'),
            'go',
        ];
        foreach ($candidates as $runtime) {
            if ($runtime && preg_match('/^\w+$/', $runtime) && is_dir(self::directory($runtime))) {
                return new self($runtime);
            }
        }

        return new self('go');
    }

    public static function directory(string $runtime): string
    {
        return resource_path('guides/'.$runtime);
    }

    /** "Go", "Rust". */
    public function label(): string
    {
        return ['go' => 'Go', 'rust' => 'Rust'][$this->runtime] ?? Str::title($this->runtime);
    }

    /**
     * The guide's pages in order, as slug => title.
     *
     * @return array<string, string>
     */
    public function pages(): array
    {
        $pages = [];
        foreach (glob(self::directory($this->runtime).'/*.md') ?: [] as $file) {
            $pages[self::slug($file)] = self::titleOf($file);
        }

        return $pages;
    }

    public function exists(string $slug): bool
    {
        return $this->file($slug) !== null;
    }

    public function title(string $slug): string
    {
        return self::titleOf($this->file($slug));
    }

    /**
     * The page as HTML, without its title line.
     */
    public function html(string $slug): string
    {
        $markdown = preg_replace('/\A#\s+.*\R/', '', file_get_contents($this->file($slug)));

        return Str::markdown($markdown, ['html_input' => 'allow', 'allow_unsafe_links' => false]);
    }

    private function file(string $slug): ?string
    {
        foreach (glob(self::directory($this->runtime).'/*.md') ?: [] as $file) {
            if (self::slug($file) === $slug) {
                return $file;
            }
        }

        return null;
    }

    private static function slug(string $file): string
    {
        return preg_replace('/^\d+-/', '', basename($file, '.md'));
    }

    private static function titleOf(string $file): string
    {
        $first = strtok(file_get_contents($file), "\n");

        return trim(ltrim((string) $first, '# '));
    }
}
