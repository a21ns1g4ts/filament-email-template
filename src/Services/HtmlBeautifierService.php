<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Services;

use Symfony\Component\Process\Process;
use Throwable;

class HtmlBeautifierService
{
    public function format(string $html): string
    {
        $trimmed = trim($html);
        if ($trimmed === '') {
            return $html;
        }

        try {
            $formatted = $this->formatWithPrettier($trimmed);
            if ($formatted !== null && $formatted !== '') {
                return $formatted;
            }
        } catch (Throwable) {
            // Fallback to native PHP formatting
        }

        return $this->formatWithPhpFallback($trimmed);
    }

    /**
     * Minifies HTML while preserving Outlook conditional comments,
     * preformatted blocks, and Mustache/Blade placeholder tags.
     */
    public function minify(string $html): string
    {
        $trimmed = trim($html);
        if ($trimmed === '') {
            return '';
        }

        $placeholders = [];
        $trimmed = (string) preg_replace_callback('/<(pre|textarea)\b[^>]*>[\s\S]*?<\/\1>/i', function (array $match) use (&$placeholders): string {
            $key = '___BLOCK_PLACEHOLDER_' . count($placeholders) . '___';
            $placeholders[$key] = $match[0];

            return $key;
        }, $trimmed);

        $trimmed = (string) preg_replace('/<!--(?!\s*(?:\[if|<!\[endif))[\s\S]*?-->/i', '', $trimmed);

        $trimmed = (string) preg_replace_callback('/<style\b[^>]*>([\s\S]*?)<\/style>/i', function (array $matches): string {
            $css = $matches[1];
            $css = (string) preg_replace('/\/\*[\s\S]*?\*\//', '', $css);
            $css = (string) preg_replace('/\s+/', ' ', $css);
            $css = str_replace(
                ['; ', ' {', '{ ', ' }', '} ', ': ', ' :', ' > ', ' + ', ' ,'],
                [';', '{', '{', '}', '}', ':', ':', '>', '+', ','],
                $css
            );

            return str_replace($matches[1], trim($css), $matches[0]);
        }, $trimmed);

        $trimmed = (string) preg_replace('/>\s+</', '><', $trimmed);
        $trimmed = (string) preg_replace('/\s{2,}/', ' ', $trimmed);

        if ($placeholders !== []) {
            $trimmed = strtr($trimmed, $placeholders);
        }

        return trim($trimmed);
    }

    protected function formatWithPrettier(string $html): ?string
    {
        $nodeScript = <<<'JS'
let input = "";
process.stdin.setEncoding("utf-8");
process.stdin.on("data", chunk => input += chunk);
process.stdin.on("end", async () => {
    try {
        const prettier = await import("prettier");
        const formatted = await prettier.format(input, {
            parser: "html",
            tabWidth: 2,
            printWidth: 100,
            htmlWhitespaceSensitivity: "css",
            singleAttributePerLine: false,
        });
        process.stdout.write(formatted);
    } catch (err) {
        process.stderr.write(err.message || String(err));
        process.exit(1);
    }
});
JS;

        $process = new Process(['node', '-e', $nodeScript], base_path());
        $process->setInput($html);
        $process->setTimeout(6);
        $process->run();

        if ($process->isSuccessful()) {
            $output = trim($process->getOutput());

            return $output !== '' ? $output : null;
        }

        return null;
    }

    protected function formatWithPhpFallback(string $html): string
    {
        $html = (string) preg_replace('/>\s+</', ">\n<", $html);
        $lines = explode("\n", $html);
        $indent = 0;
        $result = [];

        $voidTags = ['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr'];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (preg_match('/^<\/([a-z0-9-]+)>/i', $line)) {
                $indent = max(0, $indent - 1);
            }

            $result[] = str_repeat('  ', $indent) . $line;

            if (preg_match('/^<([a-z0-9-]+)\b[^>]*>/i', $line, $matches) && ! str_ends_with($line, '/>')) {
                $tag = strtolower($matches[1]);
                if (! in_array($tag, $voidTags, true) && ! str_contains($line, "</{$tag}>")) {
                    $indent++;
                }
            }
        }

        return implode("\n", $result);
    }
}
