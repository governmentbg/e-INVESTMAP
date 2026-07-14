<?php

declare(strict_types=1);

namespace investmap;

use investmap\modules\banners\BannersSingleWidget;
use investmap\modules\banners\BannersWidget;
use investmap\modules\news\NewsTemplate;
use investmap\modules\news\TopWidget;
use investmap\modules\pages\HomepageTemplate;
use investmap\modules\pages\PageTemplate;
use investmap\modules\pages\RichtextWidget;
use investmap\modules\pages\TextWidget;
use investmap\modules\publications\PublicationSearchTemplate;
use investmap\modules\publications\PublicationTemplate;
use investmap\modules\publications\TopWidget as PublicationsTopWidget;
use RuntimeException;
use vakata\config\Config;
use vakata\http\Request;
use vakata\http\Response;
use vakata\views\Views;
use webpublic\App as WebpublicApp;
use webpublic\Jobs;
use webpublic\modules\WidgetInterface;

class App extends WebpublicApp
{
    public static function init(): self
    {
        /** @psalm-suppress InvalidArgument */
        return new self(
            (require __DIR__ . '/../../../.env.php') ?? Config::parseEnvFile(__DIR__ . '/../../../.env')
        );
    }

    protected function templateMapper(string $name): string
    {
        $map = [
            'news'           => NewsTemplate::class,
            'page'           => PageTemplate::class,
            'searchpage'     => PublicationSearchTemplate::class,
            'homepage'       => HomepageTemplate::class,
            'publications'   => PublicationTemplate::class
        ];
        return $map[$name] ?? throw new RuntimeException('Unknown template');
    }

    /**
     * @param string $name
     * @return class-string<WidgetInterface>
     */
    protected function widgetMapper(string $name): string
    {
        $map = [
            'news_top'         => TopWidget::class,
            'richtext'         => RichtextWidget::class,
            'text'             => TextWidget::class,
            'publications_top' => PublicationsTopWidget::class,
            'banners'          => BannersWidget::class,
            'banners_single'   => BannersSingleWidget::class,
        ];
        return $map[$name] ?? throw new RuntimeException('Unknown widget: ' . $name);
    }

    public function middleware(string $class): callable
    {
        switch ($class) {
            case \base\middleware\CSP::class:
                return new \base\middleware\CSP(
                    $this->views(),
                    [
                        'default-src'    => "'self'",
                        'script-src'     => ["'self'", "'nonce-{__NONCE__}'"],
                        'style-src'      => ["'self'", "'nonce-{__NONCE__}'"],
                        'img-src'        => ["'self'", "data:", "blob:", "https://*.tile.openstreetmap.org"],
                        'font-src'       => ["'self'", "data:"],
                        'frame-src'      => ["'self'" ],
                        'style-src-elem' => ["'self'", "'nonce-{__NONCE__}'"],
                        'style-src-attr' => ["'self'", "'unsafe-inline'"],
                    ],
                    'csp-report'
                );

            default:
                return parent::middleware($class);
        }
    }

    public function error(int $code): Response
    {
         /** @var array<string,mixed> $sites */
        static $sites = [];
         /** @var array<string,int> $domains */
        static $domains = [];

        $views = $this->di()->instance(Views::class);
        $req = $this->di()->instance(Request::class);

        $preview = $req->getQuery('preview') !== null;
        if (!count($sites)) {
            $sites = $this->cache()->getSet(
                'sites' . ($preview ? '.preview' : ''),
                function (): array {
                    return $this->di()->instance(Jobs::class)->sites();
                }
            );
            $domains = $sites['domains'];
            unset($sites['domains']);
        }
        $match = null;
        $host = $req->getUrl()->getHost() ?: 'default';
        $path = trim($req->getUrl()->getPath(), '/');
        foreach ($domains as $domain => $site) {
            $temp = explode('/', $domain, 2);
            $sdomain = $temp[0];
            $sprefix = $temp[1] ?? null;
            if ($sdomain !== $host) {
                continue;
            }
            if (
                (!isset($sprefix) || strpos($path, $sprefix) === 0) &&
                (!isset($match) || strlen($match) < strlen($domain))
            ) {
                $match = $site;
            }
        }
        if (!$match) {
            $match = array_keys($sites)[0];
        }
        if (!isset($domain) || !in_array($domain, $sites[$match]['domains'])) {
            $domain = $sites[$match]['domains'][0];
        }
        $sites[$match]['domain'] = $domain;
        $site = $this->site($sites[$match]);

        $page = $site->getHomepage();

        // setup translations
        if ($page) {
            $intl = $this->intl();
            $lang = $page->language()->code();
            $path = $this->config->getString('STORAGE_INTL') . '/';
            if (is_file($path . $lang . '.json.php')) {
                /** @psalm-suppress UnresolvableInclude */
                $temp = include $path . $lang . '.json.php';
                $intl->addArray($temp);
            } elseif (is_file($path . $lang . '.json')) {
                $intl->addFile($path . $lang . '.json');
            }
            $overrides = $this->cache()->getSet('translations', function () {
                $all = [];
                foreach ($this->db()->all("SELECT * FROM translations_public") as $row) {
                    $all[$row['locale']][$row['k']] = (string)$row['v'];
                }
                return $all;
            });
            /** @phpstan-ignore-next-line */
            $intl->addArray(array_filter($overrides[$lang] ?? []));
        }

        $tpl = $views->exists('investmap::errors/' . $code)
            ? 'investmap::errors/' . $code
            : 'investmap::errors/unknown';
        return new Response(
            200,
            $views->render(
                $tpl,
                [
                    'page' => $page,
                    'code' => $code,
                ]
            )
        );
    }
}
