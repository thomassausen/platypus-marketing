<?php

namespace craft\contentmigrations;

use Craft;
use craft\db\Migration;
use craft\fieldlayoutelements\CustomField;
use craft\fields\Assets;

/**
 * Adds the optional assets field `videoCaptions` (one WebVTT file) and
 * places it right after the video in the block "Methode mit Video"
 * (`methodTeaser`).
 *
 * Idempotent: an existing field is reused, and the layout is only changed
 * when the field is not in it yet. All other layout elements keep their
 * order, UIDs and settings; no entry is resaved.
 */
class m261205_180000_add_video_captions_field extends Migration
{
    // Const Properties
    // =========================================================================

    /**
     * @var string UID of the image volume
     */
    public const VOLUME_UID = '69e761d0-4b16-45a6-92c3-b605c43e4545';

    /**
     * @var string UID of the entry type `methodTeaser`
     */
    public const METHOD_TEASER_UID = 'a7821dce-ed24-419b-bae2-162a96bb6c90';

    /**
     * @var string UID of the video element in the methodTeaser layout
     */
    public const VIDEO_ELEMENT_UID = 'a640ee1c-322c-4a1f-a9ed-465b0100a7c8';

    /**
     * @var string Fixed UID of the field `videoCaptions`
     */
    public const CAPTIONS_UID = 'a26cd083-3d0b-44be-bf20-e2bf6565761b';

    /**
     * @var string Fixed UID of the layout element of `videoCaptions`
     */
    public const CAPTIONS_ELEMENT_UID = 'bd740ff4-addb-43b8-97e1-0cdfebe3cf4e';

    // Public Methods
    // =========================================================================

    /**
     * @inheritdoc
     * @throws \Throwable
     */
    public function safeUp(): bool
    {
        $field = $this->_ensureCaptionsField();
        $this->_addToMethodTeaser($field);

        return true;
    }

    /**
     * @inheritdoc
     */
    public function safeDown(): bool
    {
        echo "m261205_180000_add_video_captions_field cannot be reverted. Remove the field in the control panel.\n";

        return false;
    }

    // Private Methods
    // =========================================================================

    /**
     * Returns the assets field `videoCaptions`, creating it if it is missing.
     *
     * @return Assets
     * @throws \Throwable
     */
    private function _ensureCaptionsField(): Assets
    {
        $fieldsService = Craft::$app->getFields();
        $field = $fieldsService->getFieldByHandle('videoCaptions');

        if ($field !== null) {
            if (!$field instanceof Assets) {
                throw new \RuntimeException('A field with the handle "videoCaptions" exists but is not an assets field.');
            }

            echo "    > field videoCaptions exists, skipped\n";

            return $field;
        }

        $field = new Assets([
            'uid' => self::CAPTIONS_UID,
            'name' => 'Untertitel (WebVTT)',
            'handle' => 'videoCaptions',
            'instructions' => 'Optional. Deutsche Untertitel als .vtt-Datei; im Player über „Untertitel“ einschaltbar.',
            'searchable' => false,
            'translationMethod' => 'none',
            'sources' => ['volume:' . self::VOLUME_UID],
            'restrictLocation' => false,
            'defaultUploadLocationSource' => 'volume:' . self::VOLUME_UID,
            'restrictFiles' => true,
            'allowedKinds' => ['captionsSubtitles'],
            'maxRelations' => 1,
            'viewMode' => 'list',
            'selectionLabel' => 'Untertitel auswählen',
        ]);

        if (!$fieldsService->saveField($field)) {
            throw new \RuntimeException('Could not save videoCaptions: ' . implode(', ', $field->getFirstErrors()));
        }

        echo "    > field videoCaptions saved\n";

        return $field;
    }

    /**
     * Inserts the field after the video in the methodTeaser layout unless it
     * is already there.
     *
     * @param Assets $field
     * @throws \Throwable
     */
    private function _addToMethodTeaser(Assets $field): void
    {
        $entriesService = Craft::$app->getEntries();
        $entryType = $entriesService->getEntryTypeByUid(self::METHOD_TEASER_UID);

        if ($entryType === null) {
            echo "    > entry type methodTeaser not found, skipped\n";

            return;
        }

        $layout = $entryType->getFieldLayout();

        if ($layout->getFieldById($field->id) !== null) {
            echo "    > methodTeaser already has videoCaptions, skipped\n";

            return;
        }

        $tabs = $layout->getTabs();
        $target = $tabs[0];

        foreach ($tabs as $tab) {
            foreach ($tab->getElements() as $element) {
                if ($element->uid === self::VIDEO_ELEMENT_UID) {
                    $target = $tab;
                }
            }
        }

        $elements = [];
        $inserted = false;

        foreach ($target->getElements() as $element) {
            $elements[] = $element;

            if ($element->uid === self::VIDEO_ELEMENT_UID) {
                $elements[] = new CustomField($field, ['uid' => self::CAPTIONS_ELEMENT_UID, 'required' => false]);
                $inserted = true;
            }
        }

        if (!$inserted) {
            $elements[] = new CustomField($field, ['uid' => self::CAPTIONS_ELEMENT_UID, 'required' => false]);
        }

        $target->setElements($elements);
        $layout->setTabs($tabs);
        $entryType->setFieldLayout($layout);

        if (!$entriesService->saveEntryType($entryType)) {
            throw new \RuntimeException('Could not save methodTeaser: ' . implode(', ', $entryType->getFirstErrors()));
        }

        echo "    > videoCaptions added to methodTeaser after the video\n";
    }
}
