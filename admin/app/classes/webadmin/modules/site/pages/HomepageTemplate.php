<?php

declare(strict_types=1);

namespace webadmin\modules\site\pages;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class HomepageTemplate implements TemplateInterface
{
    public function getName(): string
    {
        return 'homepage';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(new Field('text', ['name' => 'title'], ['label' => 'pages.template.homepage.title']))
            ->addField(new Field('text', ['name' => 'subtitle'], ['label' => 'pages.template.homepage.subtitle']))
            ->addField(new Field('richtext', ['name' => 'content'], ['label' => 'pages.template.homepage.content']))
            ->addField(new Field(
                'json',
                ['name' => 'menulist'],
                ['label' => 'pages.template.homepage.menulist', 'form' =>
                    (new Form())
                        ->addField(
                            new Field('text', ['name' => 'name'], ['label' => 'pages.template.homepage.menu.name'])
                        )
                        ->addField(
                            new Field('text', ['name' => 'link'], ['label' => 'pages.template.homepage.menu.link'])
                        )
                ],
            ))
            ->addField(
                new Field('richtext', ['name' => 'signup_text'], ['label' => 'pages.template.homepage.signup_text'])
            )
            ->populate($data);
    }
    public function getZones(): array
    {
        return [];
    }
}
