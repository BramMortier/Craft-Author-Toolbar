<?php

namespace brammortier\craftauthortoolbar;

use Craft;
use craft\web\View;
use craft\web\UrlManager;

use craft\base\Model;
use craft\base\Plugin;
use craft\base\Event;

use craft\events\RegisterTemplateRootsEvent;
use craft\events\TemplateEvent;
use craft\events\RegisterUrlRulesEvent;

use brammortier\craftauthortoolbar\models\Settings;
use brammortier\craftauthortoolbar\web\assets\AuthorToolbarAssets;

/**
 * author-toolbar plugin
 *
 * @method static AuthorToolbar getInstance()
 * @method Settings getSettings()
 * @author bram-mortier <bram.mortier92@gmail.com>
 * @copyright bram-mortier
 * @license https://craftcms.github.io/license/ Craft License
 */
class AuthorToolbar extends Plugin {
    public string $schemaVersion = '1.0.0';
    public bool $hasCpSettings = true;

    public function init(): void {
        parent::init();

        $this->_registerTemplateRoots();
        $this->_registerSiteRoutes();
        
        $this->setComponents([]);

        if (Craft::$app->getRequest()->getIsSiteRequest()) {
            Craft::$app->getView()->registerAssetBundle(AuthorToolbarAssets::class);
            $this->_registerToolbar();
        }
    }

    protected function createSettingsModel(): ?Model {
        return Craft::createObject(Settings::class);
    }

    protected function settingsHtml(): ?string {
        return Craft::$app->view->renderTemplate('author-toolbar/_settings.twig', [
            'plugin' => $this,
            'settings' => $this->getSettings(),
        ]);
    }

    private function _registerTemplateRoots(): void {
        Event::on(
            View::class,
            View::EVENT_REGISTER_SITE_TEMPLATE_ROOTS,
            function(RegisterTemplateRootsEvent $event) {
                $event->roots['author-toolbar'] = $this->getBasePath() . '/templates';
            }
        );
    }

    private function _registerSiteRoutes(): void {
        Event::on(
            UrlManager::class,
            UrlManager::EVENT_REGISTER_SITE_URL_RULES,
            function (RegisterUrlRulesEvent $event) {
                $event->rules['author-toolbar/search'] = 'author-toolbar/search/index';
            }
        );
    }

    private function _registerToolbar(): void {
        Event::on(
            View::class,
            View::EVENT_BEFORE_RENDER_PAGE_TEMPLATE,
            function (TemplateEvent $event) {
                $entry = $event->variables["entry"] ?? null;

                $html = Craft::$app->getView()->renderTemplate("author-toolbar/_toolbar.twig", ["entry" => $entry]);
                Craft::$app->getView()->registerHtml($html, View::POS_BEGIN);
            }
        );
    }
}
