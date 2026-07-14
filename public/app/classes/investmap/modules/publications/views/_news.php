<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \vakata\http\Uri $turl
 * @var \webpublic\components\Page $page
 * @var \schema\PublicationsPubEntity $publications
 * @var string $cspNonce
 */
?>

 <div class="page-section">
    <hgroup class="hgroup">
        <h2 class="section-title"><?= $this->e($intl('publications.news')) ?></h2>
        <p><?= $this->e($intl('from')) ?> <?= $this->e($publications->{'name_' . $page->language()->code()}) ?></p>
    </hgroup>
    <div id="news-container" class="my-5"></div>
</div>

<script nonce="<?= $this->e($cspNonce) ?>">
    //news
    jQuery(function() {
        $(document).on('click', '#news-container .load-more-news', function(e) {
            e.preventDefault();
            loadNews($(this).attr('href'));
            $(this).remove();
        });
        
        function loadNews(url) {
             $.get(url, function(response) {
                if(response) {
                    $('#news-container').append(response);
                }
            });
        }

        //init
        loadNews("<?= $this->e($turl->self(true)) ?>?news=1");
    });
</script>
