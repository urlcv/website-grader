<?php

declare(strict_types=1);

namespace URLCV\WebsiteGrader\Laravel;

use App\Tools\Contracts\ToolInterface;

class WebsiteGraderTool implements ToolInterface
{
    public function slug(): string
    {
        return 'website-grader';
    }

    public function name(): string
    {
        return 'Website Grader';
    }

    public function summary(): string
    {
        return 'Grade your website across performance, SEO, AI visibility, conversion, trust, content, and tracking — with a prioritised action plan.';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
Website Grader gives you a fast, practical audit of any website — from performance and SEO basics to AI visibility, conversion readiness, trust, content quality, and tracking.

You’ll get an overall score, category breakdown, the top issues to fix first, the biggest opportunities, and a clear action plan.
MD;
    }

    public function categories(): array
    {
        return ['marketing', 'seo'];
    }

    public function tags(): array
    {
        return ['website', 'grader', 'audit', 'seo', 'performance', 'conversion', 'ai-visibility', 'tracking', 'trust'];
    }

    public function inputSchema(): array
    {
        return [];
    }

    public function run(array $input): array
    {
        return [];
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function frontendView(): ?string
    {
        return 'website-grader::website-grader';
    }

    public function rateLimitPerMinute(): int
    {
        return 30;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 85;
    }
}

