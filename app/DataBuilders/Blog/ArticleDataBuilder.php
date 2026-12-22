<?php

declare(strict_types = 1);

namespace App\DataBuilders\Blog;

use App\Data\ArticleData;
use App\Data\ArticleHeadingData;
use App\Models\ArticleModel;
use DOMDocument;
use DOMElement;
use DOMXPath;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\HeadingPermalink\HeadingPermalinkExtension;
use League\CommonMark\Extension\HeadingPermalink\HeadingPermalinkProcessor;
use League\CommonMark\MarkdownConverter;

use function assert;
use function is_numeric;

final readonly class ArticleDataBuilder
{

    private const int DEFAULT_READING_WPM = 200;

    public function build(ArticleModel $article): ArticleData
    {
        $htmlContent = $this->renderMarkdown($article->markdown);

        return new ArticleData(
            slug: $article->slug,
            title: $article->title,
            date: $article->published_date,
            description: $article->description,
            htmlContent: $htmlContent,
            hasImage: $article->hasImage(),
            readingTimeMinutes: $this->computeReadingTimeMinutes($htmlContent),
            headings: $this->extractHeadingsFromHtml($htmlContent),
        );
    }

    public function renderMarkdown(string $markdown): string
    {
        return $this->createConverter()->convert($markdown)->getContent();
    }

    /**
     * @return array<int, \App\Data\ArticleHeadingData>
     */
    private function extractHeadingsFromHtml(string $htmlContent): array
    {
        if (trim($htmlContent) === '') {
            return [];
        }

        $dom = new DOMDocument();
        $useErrors = libxml_use_internal_errors(use_errors: true);
        $dom->loadHTML('<?xml encoding="UTF-8"><div>' . $htmlContent . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_use_internal_errors($useErrors);

        $nodes = new DOMXPath($dom)->query('//h2 | //h3');
        $headings = [];

        foreach ($nodes === false ? [] : $nodes as $node) {
            assert($node instanceof DOMElement);

            $id = $node->getAttribute('id');
            $text = trim($node->textContent);

            if ($id !== '' && $text !== '') {
                $headings[] = new ArticleHeadingData(id: $id, text: $text);
            }
        }

        return $headings;
    }

    private function computeReadingTimeMinutes(string $htmlContent): int
    {
        $wordCount = str_word_count(strip_tags($htmlContent), 0, '0123456789áčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ');
        $wpmConfig = config('blog.reading_words_per_minute', self::DEFAULT_READING_WPM);
        $wpm = is_numeric($wpmConfig) ? max(1, (int) $wpmConfig) : self::DEFAULT_READING_WPM;

        return max(1, (int) ceil($wordCount / $wpm));
    }

    private function createConverter(): MarkdownConverter
    {
        $environment = new Environment([
            'allow_unsafe_links' => false,
            'heading_permalink' => [
                'apply_id_to_heading' => true,
                'fragment_prefix' => '',
                'id_prefix' => '',
                'insert' => HeadingPermalinkProcessor::INSERT_NONE,
                'max_heading_level' => 3,
                'min_heading_level' => 2,
            ],
            'html_input' => 'escape',
        ]);
        $environment->addExtension(new CommonMarkCoreExtension());
        $environment->addExtension(new HeadingPermalinkExtension());

        return new MarkdownConverter($environment);
    }

}
