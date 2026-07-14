<?php
/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var callable (string, array<string,string>=, bool=): string $asset
 */
?>
<footer class="footer">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-md-auto">
                <p class="credentials"><?= $this->e($intl('investmap')) ?>. 
                  <?= $this->e($intl('footer.all_right_reserved')) ?>.
                </p>
            </div>
            <div class="col-md-auto">
                <nav class="footer-bottom" aria-label="footer subnav">
                    <ul>
                      <?php foreach (
                        $page->site()
                        ->getMenuByName($page->language()->lang(), 'footer_menu') ?? [] as $menu
) : ?>
                        <li>
                          <a href="<?= $this->e($url($menu->url())) ?>">
                            <?= $this->e($menu->text()) ?>
                          </a>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</footer>