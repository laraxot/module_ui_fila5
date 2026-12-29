<?php

declare(strict_types=1);

namespace Modules\UI\Actions\Head;

use Modules\Xot\Datas\MetatagData;
use Spatie\QueueableAction\QueueableAction;

/**
 * Dati SEO dell'<head> del layout di UI (components/layouts/main), che serve le pagine
 * pubbliche dei domini senza tema pubblico registrato (`register_pub_theme`).
 *
 * Prima il layout emetteva solo <title>: niente description, robots, canonical,
 * hreflang né Open Graph (#1315, story 6215). Le regole di robots e hreflang sono
 * quelle del tema Zero, nelle Action di Cms: UI non puo' importare Cms (ADR 0004),
 * quindi le nomina per stringa e, senza Cms, ripiega su valori prudenti.
 */
final class GetDocumentHeadDataAction
{
    use QueueableAction;

    private const string ROBOTS_ACTION = 'Modules\\Cms\\Actions\\Head\\GetRobotsPolicyAction';

    private const string HREFLANG_ACTION = 'Modules\\Cms\\Actions\\Head\\GetHreflangAlternatesAction';

    /**
     * @return array{title: string, description: string|null, robots: string, indexable: bool, canonical: string, site_name: string, og_locale: string, hreflang: array<string, string>}
     */
    public function execute(?string $title = null, ?string $description = null, ?string $canonical = null): array
    {
        $metatag = MetatagData::make();
        $siteName = $metatag->getBrandName();
        $description = $this->firstFilled($description, $metatag->description);
        [$robots, $indexable] = $this->robots();

        return [
            'title' => $this->firstFilled($title, $metatag->title, $siteName) ?? '',
            'description' => $description,
            'robots' => $robots,
            'indexable' => $indexable,
            'canonical' => $this->firstFilled($canonical) ?? request()->url(),
            'site_name' => $siteName,
            'og_locale' => $this->ogLocale(),
            'hreflang' => $indexable ? $this->hreflang() : [],
        ];
    }

    /**
     * @return array{0: string, 1: bool}
     */
    private function robots(): array
    {
        $action = $this->resolve(self::ROBOTS_ACTION);
        if ($action === null || ! method_exists($action, 'isIndexable') || ! method_exists($action, 'execute')) {
            return ['index, follow', true];
        }

        $locales = $this->localeCodes();
        $path = request()->path();
        $indexable = (bool) $action->isIndexable($path, $locales);
        $directive = $action->execute($path, $locales);

        return [is_string($directive) ? $directive : ($indexable ? 'index, follow' : 'noindex, follow'), $indexable];
    }

    /**
     * @return array<string, string>
     */
    private function hreflang(): array
    {
        $action = $this->resolve(self::HREFLANG_ACTION);
        if ($action === null || ! method_exists($action, 'execute')) {
            return [];
        }

        $alternates = $action->execute();
        if (! is_array($alternates)) {
            return [];
        }

        $out = [];
        foreach ($alternates as $lang => $url) {
            if (is_string($lang) && is_string($url) && $url !== '') {
                $out[$lang] = $url;
            }
        }

        return $out;
    }

    /**
     * @return list<string>
     */
    private function localeCodes(): array
    {
        $facade = 'Mcamara\\LaravelLocalization\\Facades\\LaravelLocalization';
        if (! class_exists($facade)) {
            return [app()->getLocale()];
        }

        /** @var mixed $keys */
        $keys = $facade::getSupportedLanguagesKeys();

        return is_array($keys) ? array_values(array_filter($keys, is_string(...))) : [app()->getLocale()];
    }

    /**
     * Open Graph vuole lingua_PAESE (it_IT): la forma regionale e' in laravellocalization.
     */
    private function ogLocale(): string
    {
        $locale = app()->getLocale();
        $facade = 'Mcamara\\LaravelLocalization\\Facades\\LaravelLocalization';
        if (class_exists($facade)) {
            /** @var mixed $supported */
            $supported = $facade::getSupportedLocales();
            $regional = is_array($supported) && is_array($supported[$locale] ?? null) ? ($supported[$locale]['regional'] ?? null) : null;
            if (is_string($regional) && $regional !== '') {
                return $regional;
            }
        }

        return str_replace('-', '_', $locale);
    }

    private function resolve(string $class): ?object
    {
        if (! class_exists($class)) {
            return null;
        }

        $instance = app($class);

        return is_object($instance) ? $instance : null;
    }

    private function firstFilled(?string ...$values): ?string
    {
        foreach ($values as $value) {
            if ($value !== null && trim($value) !== '') {
                return trim($value);
            }
        }

        return null;
    }
}
