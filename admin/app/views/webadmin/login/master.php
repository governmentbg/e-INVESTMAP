<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\http\Request $req
 * @var string $cspNonce
 * @var \vakata\http\Uri $url
 * @var callable (string): string $asset
 * @var \vakata\intl\Intl $intl
 * @var callable (string): mixed $config
 */
$this->layout('webadmin::master'); ?>

<div class="ui grid fullheight">
    <div class="sixteen wide mobile sixteen wide tablet eight wide computer column">
        <div class="ui column grid">
            <div class="two wide column computer only"></div>
            <div class="sixteen wide mobile sixteen wide tablet ten wide computer column">
                <a href="<?= $this->e($config('PUBLIC_URL')); ?>">
                    <img src="<?= $asset('assets/bai-logo.svg'); ?>" class="logo"/>
                </a>

                <h4 class="ui large header"><?= $this->e($intl("login_title")) ?></h4>
                <p>Системата е предназначена за собственици, оператори или представители на индустриални имоти, 
                    които ще имат възможност да публикуват информация в публичния портал.</p>
                <p>След автентикация с КЕП, системата автоматично ще създаде заявка за създаване на акаунт. 
                    Акаунтите и потребителите се потвърждават от администратор на Българска агенция за инвестициите.</p>
                <p>
                    <strong>Като регистрираните потребители ще имате възможност да:</strong>
                    <ul>
                        <li>Публикувате нова обява</li>
                        <li>Да преглеждате и управлявате обяви</li>
                        <li>Да редактирате вече публикувани обяви</li>
                        <li>Да настройвате акаунта си</li>
                        <li>Да добавяте допълнителни служители към акаунта си</li>
                    </ul>
                </p>

                <?= $this->section('content'); ?>
            </div>
            <div class="two wide column computer only"></div>
        </div>
    </div>
    <div class="eight wide column login-bgr computer only"></div>
</div>
<style nonce="<?= $this->e($cspNonce) ?>">
body { background: #fff; margin: 0;}
.ui.grid.fullheight {
    height: 100vh;
}
.ui.grid{ margin: 0; }
.login-bgr{
    background: url('./assets/login_bgr.png') no-repeat top left;
    background-size: cover;
    background-position: center;
}
.logo{ margin-top: 60px; }
.ui.segment {
    border: none !important;
    box-shadow: none !important;
}
.ui.large.header{
    text-transform: uppercase;
}
.ui.button.login-submit-button {
    color: #0E4E2E;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.01563rem;
    text-transform: uppercase;
    background-color: #26CF7B;
    border-color: transparent;
}
.ui.button.login-submit-button:hover{
    color: #0B4851;
    background-color: #21CAE1;
}
</style>
