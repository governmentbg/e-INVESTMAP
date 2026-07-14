<?php

declare(strict_types=1);

namespace investmap\modules\publications;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use vakata\intl\Intl;
use webadmin\modules\site\TemplateInterface;

class PublicationsTemplate implements TemplateInterface
{
    public function __construct(
        protected PublicationsService $service,
        protected Intl $intl
    ) {
    }
    public function getName(): string
    {
        return 'publications';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field('text', ['name' => 'perpage'], ['label' => 'pages.templates.publications.perpage'])
            )
            ->addField(
                new Field('multipleselect', ['name' => 'types[]'], [
                    'label' => 'pages.templates.publications.types',
                    'values' => $this->service->nomenc('type')
                ])
            )
            ->populate($data);
    }
    public function getZones(): array
    {
        return [];
    }
}
