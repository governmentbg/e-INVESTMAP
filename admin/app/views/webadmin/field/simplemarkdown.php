<?php
/**
 * @var \vakata\views\View $this
 * @var \webadmin\components\html\Field $field
 * @var \vakata\http\Request $req
 * @var \vakata\intl\Intl $intl
 * @var callable (string): mixed $config
 * @var string $cspNonce
 * @var \vakata\http\Uri $url
 */
?>
<?php if ($field->getOption('textOnly')) : ?>
    <?php if (strlen($field->getOption('label', ''))) : ?>
        <label>
            <?php if ($field->getOption('tooltip')) : ?>
                <span 
                    data-tooltip="<?= $this->e($intl($field->getOption('tooltip'))) ?>"
                    data-inverted="">
                    <i class="question circle icon"></i>
                </span>
            <?php endif ?>
            <?= $this->e($intl($field->getOption('label'))) ?>
        </label>
    <?php endif ?>
    <div><?= $field->getValue('') ?></div>
<?php else : ?>
    <div class="ui grid">
        <div class="two column row">
            <div class="column">
            <?php
            if (!$field->hasAttr('id')) {
                $field->setAttr('id', 'simplemarkdown_' . md5($field->getName('') . microtime() . rand(0, 100)));
            }
                $id = $field->getAttr('id');
                $field->addClass('simplemarkdown');
                $disabled = $field->hasAttr('disabled') || $field->hasAttr('readonly');
                echo $this->insert('webadmin::field/textarea', [ 'field' => $field ]);
            ?>
            </div>
            <div class="column">
                 <label>
                    <?= $this->e($intl($field->getOption('label_preview'))) ?>
                </label>
                <div id="<?= $id ?>-preview" class="simplemarkdown-preview"></div>
            </div>
        </div>
    </div>
    <script nonce="<?= $this->e($cspNonce) ?>">
        const easyMDE<?= $id ?> = new EasyMDE({
            element: document.getElementById('<?= $id ?>'),
            toolbar: ["bold", "italic", "strikethrough", "unordered-list",  "ordered-list"],
            spellChecker: false,
            autofocus: true,
            status: false,
            maxHeight: "300px"
            // renderingConfig: {
            //     sanitizerFunction: function (renderedHTML) {
            //         return renderedHTML.replace(/<\/?[^>]+(>|$)/g, "");
            //     }
            // }
        });

        easyMDE<?= $id ?>.codemirror.on("change", () => {
            const value = easyMDE<?= $id ?>.value();
            const cleaned = value.replace(/<\/?[^>]+(>|$)/g, "");
            if (value !== cleaned) {
                easyMDE<?= $id ?>.value(cleaned); 
            }
        });

        const previewDiv<?= $id ?> = document.getElementById("<?= $id ?>-preview");
        function updatePreview() {
            const markdownText = easyMDE<?= $id ?>.value();
            const renderedHTML = easyMDE<?= $id ?>.options.previewRender(markdownText);
            previewDiv<?= $id ?>.innerHTML = renderedHTML;
        }
        easyMDE<?= $id ?>.codemirror.on("change", updatePreview);

        updatePreview();
    </script>
    <style nonce="<?= $this->e($cspNonce) ?>">
        .simplemarkdown-preview {
            border: 1px solid #ccc;
            padding: 10px;
            height: 360px;
            margin-top: 10px;
            background: #f9f9f9;
            overflow-y: auto;
            overflow-x: hidden;
        }
    </style>
<?php endif ?>
