<?php

declare(strict_types=1);

namespace investmap\modules\publications;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use vakata\intl\Intl;
use webadmin\modules\site\WidgetInterface;

class PublicationsTopWidget implements WidgetInterface
{
    public function __construct(
        protected PublicationsService $service,
        protected Intl $intl
    ) {
    }
    public function getName(): string
    {
        return 'publications_top';
    }
    /**
     * @param array<string,mixed> $data
     * @param array<string,mixed> $context
     * @return Form
     */
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
             ->addField(
                 new Field('text', ['name' => 'count'], ['label' => 'pages.templates.publications.count'])
             )
             ->addField(
                 new Field('text', ['name' => 'title'], ['label' => 'pages.templates.publications.title'])
             )
             ->addField(
                 new Field(
                     'multipleselect',
                     ['name' => 'types[]'],
                     [
                        'label' => 'pages.templates.publications.types',
                        'values' => $this->service->nomenc('type')
                     ]
                 )
             )
            ->populate($data)
            ->setLayout([
                ['title'],
                ['types[]:12', 'count:4']
            ]);
    }
}
