<?php

/**
 * Site metadata container with description generation.
 * 
 * This file provides a simple structured array for storing site metadata
 * and a helper method to produce a short descriptive text.
 */

namespace App\Utils;

class SiteMeta
{
    /**
     * Default site metadata array.
     *
     * @var array
     */
    private static array $defaultMeta = [
        'url'         => 'https://sports-rayspeed.com',
        'name'        => '雷速体育',
        'keywords'    => ['雷速', '体育', '赛事', '比分', '数据'],
        'description' => '雷速体育提供全球赛事实时数据与专业分析。',
        'language'    => 'zh-CN',
        'charset'     => 'UTF-8',
        'author'      => '雷速团队',
        'version'     => '1.0.0',
    ];

    /**
     * Merged metadata storage.
     *
     * @var array
     */
    private array $meta;

    /**
     * Constructor.
     *
     * @param array $customMeta Optional custom metadata to override defaults.
     */
    public function __construct(array $customMeta = [])
    {
        $this->meta = array_merge(self::$defaultMeta, $customMeta);
    }

    /**
     * Get the full metadata array.
     *
     * @return array
     */
    public function getMeta(): array
    {
        return $this->meta;
    }

    /**
     * Get a specific metadata value.
     *
     * @param string $key
     * @param mixed  $default
     * @return mixed
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->meta[$key] ?? $default;
    }

    /**
     * Set a metadata value.
     *
     * @param string $key
     * @param mixed  $value
     * @return void
     */
    public function set(string $key, mixed $value): void
    {
        $this->meta[$key] = $value;
    }

    /**
     * Generate a short description text using available metadata.
     *
     * The description combines site name, keywords (first three), and the URL.
     *
     * @param int $maxKeywords Maximum number of keywords to include.
     * @return string HTML-escaped description.
     */
    public function generateShortDescription(int $maxKeywords = 3): string
    {
        $name = $this->meta['name'] ?? '';
        $url  = $this->meta['url'] ?? '';
        $keywords = $this->meta['keywords'] ?? [];

        // Take only the first few keywords
        $keywordSlice = array_slice($keywords, 0, $maxKeywords);
        $keywordStr = implode(', ', $keywordSlice);

        // Build description parts
        $parts = [];
        if (!empty($name)) {
            $parts[] = $name;
        }
        if (!empty($keywordStr)) {
            $parts[] = $keywordStr;
        }
        if (!empty($url)) {
            $parts[] = $url;
        }

        $raw = implode(' — ', $parts);

        // Escape for safe HTML output
        return htmlspecialchars($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Static helper to quickly create and output a description.
     *
     * @param array $customMeta
     * @return string
     */
    public static function quickDescription(array $customMeta = []): string
    {
        $instance = new self($customMeta);
        return $instance->generateShortDescription();
    }
}

// --- Example usage (can be removed in production) ---

/*
$siteMeta = new SiteMeta();
echo $siteMeta->generateShortDescription();
// Output example: 雷速体育 — 雷速, 体育, 赛事 — https://sports-rayspeed.com

// With custom overrides:
$custom = [
    'name' => '雷速新站',
    'keywords' => ['雷速', '足球', '篮球', '电竞'],
];
echo SiteMeta::quickDescription($custom);
*/