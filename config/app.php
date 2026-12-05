<?php
/**
 * Yii Application Config
 *
 * Edit this file at your own risk!
 *
 * The array returned by this file will get merged with
 * vendor/craftcms/cms/src/config/app.php and app.[web|console].php, when
 * Craft's bootstrap script is defining the configuration for the entire
 * application.
 *
 * You can define custom modules and system components, and even override the
 * built-in system components.
 *
 * If you want to modify the application config for *only* web requests or
 * *only* console requests, create an app.web.php or app.console.php file in
 * your config/ folder, alongside this one.
 *
 * Read more about application configuration:
 * @link https://craftcms.com/docs/5.x/reference/config/app.html
 */

use craft\ckeditor\events\ModifyPurifierConfigEvent;
use craft\ckeditor\Field as CkeditorField;
use craft\helpers\App;
use yii\base\Event;

return [
    'id' => App::env('CRAFT_APP_ID') ?: 'CraftCMS',
    'bootstrap' => [
        // Rich text: no inline styles at all. The CKEditor plugin allows a
        // free-text style attribute on ul/ol for list properties (which are
        // switched off in the field options); drop it again so the
        // RichText.json rule "CSS.AllowedProperties: []" applies to lists too.
        static function(): void {
            Event::on(
                CkeditorField::class,
                CkeditorField::EVENT_MODIFY_PURIFIER_CONFIG,
                static function(ModifyPurifierConfigEvent $event): void {
                    $definition = $event->config?->getDefinition('HTML', true);
                    $info = $definition?->getAnonymousModule()->info ?? [];

                    foreach (['ul', 'ol'] as $element) {
                        if (isset($info[$element])) {
                            unset($info[$element]->attr['style']);
                        }
                    }
                },
            );
        },
    ],
];
