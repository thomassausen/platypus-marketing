<?php

namespace craft\contentmigrations;

use Craft;
use craft\db\Migration;
use craft\elements\Entry;
use craft\enums\PropagationMethod;
use craft\fieldlayoutelements\CustomField;
use craft\fields\Assets;
use craft\fields\Lightswitch;
use craft\fields\Matrix;
use craft\models\EntryType;
use craft\models\FieldLayout;
use craft\models\FieldLayoutTab;

/**
 * Adds the content builder block "Logowand" (`logoWall`): optional label,
 * heading and intro, a `logos` matrix of `logoItem` entries (logo image,
 * name, optional external URL) and the switch `logoOriginalColors`.
 *
 * Reuses the fields `plainText` (subtitle, heading, logoName), `text`
 * (intro) and `externalLink` (logoUrl). New are `logoImage`, `logos` and
 * `logoOriginalColors`.
 *
 * Idempotent: existing fields and entry types are left untouched. The entry
 * type is appended to the end of the content builder; the other entry types
 * keep their order, groups and layouts, and no entry is resaved.
 */
class m261205_120000_add_logo_wall_block extends Migration
{
    // Const Properties
    // =========================================================================

    /**
     * @var string UID of the image volume
     */
    public const VOLUME_UID = '69e761d0-4b16-45a6-92c3-b605c43e4545';

    /**
     * @var string UID of the reused field `plainText`
     */
    public const PLAIN_TEXT_UID = '394137d7-b17b-4bf5-9bc2-62dcc5d06808';

    /**
     * @var string UID of the reused rich text field `text`
     */
    public const TEXT_UID = '983f3c7c-a082-4298-bd61-06d175c7cba8';

    /**
     * @var string UID of the reused field `externalLink`
     */
    public const EXTERNAL_LINK_UID = '8045be83-d2a7-411a-915a-7c183ccb601d';

    /**
     * @var string UID of the content builder field
     */
    public const CONTENT_BUILDER_UID = '73fc6da3-d133-4a74-affd-c06ae2ca7c3c';

    /**
     * @var string Fixed UID of the field `logoImage`
     */
    public const LOGO_IMAGE_UID = '08a64353-a710-40de-8755-95927e9ef499';

    /**
     * @var string Fixed UID of the field `logoOriginalColors`
     */
    public const ORIGINAL_COLORS_UID = '39ff3615-d3c5-4638-b630-8c1650efdf43';

    /**
     * @var string Fixed UID of the matrix field `logos`
     */
    public const LOGOS_UID = '74a1313c-8b5c-4e2b-b5ba-069c4394e0fb';

    /**
     * @var string Fixed UID of the entry type `logoItem`
     */
    public const LOGO_ITEM_UID = '5e370288-87d9-45f2-b997-8f100769ffe3';

    /**
     * @var string Fixed UID of the entry type `logoWall`
     */
    public const LOGO_WALL_UID = 'aab96c5f-4250-4b65-aa7d-27e144ebb48d';

    /**
     * @var string Content builder group of the new block
     */
    public const GROUP = 'Medien';

    // Public Methods
    // =========================================================================

    /**
     * @inheritdoc
     * @throws \Throwable
     */
    public function safeUp(): bool
    {
        $logoImage = $this->_ensureLogoImageField();
        $originalColors = $this->_ensureOriginalColorsField();
        $logoItem = $this->_ensureLogoItemType($logoImage);
        $logos = $this->_ensureLogosField($logoItem);
        $logoWall = $this->_ensureLogoWallType($logos, $originalColors);
        $this->_appendToContentBuilder($logoWall);

        return true;
    }

    /**
     * @inheritdoc
     */
    public function safeDown(): bool
    {
        echo "m261205_120000_add_logo_wall_block cannot be reverted. Remove the block in the control panel.\n";

        return false;
    }

    // Private Methods
    // =========================================================================

    /**
     * Returns the assets field `logoImage`, creating it if it is missing.
     *
     * @return Assets
     * @throws \Throwable
     */
    private function _ensureLogoImageField(): Assets
    {
        $field = $this->_existingField('logoImage', Assets::class);

        if ($field instanceof Assets) {
            return $field;
        }

        $field = new Assets([
            'uid' => self::LOGO_IMAGE_UID,
            'name' => 'Logo',
            'handle' => 'logoImage',
            'instructions' => 'SVG, PNG, WebP oder JPG, transparenter Hintergrund.',
            'searchable' => false,
            'sources' => ['volume:' . self::VOLUME_UID],
            'restrictLocation' => false,
            'defaultUploadLocationSource' => 'volume:' . self::VOLUME_UID,
            'defaultUploadLocationSubpath' => 'Logos',
            'restrictFiles' => true,
            'allowedKinds' => ['image'],
            'maxRelations' => 1,
            'viewMode' => 'thumbs',
            'selectionLabel' => 'Logo auswählen',
        ]);

        return $this->_saveField($field);
    }

    /**
     * Returns the lightswitch `logoOriginalColors`, creating it if it is missing.
     *
     * @return Lightswitch
     * @throws \Throwable
     */
    private function _ensureOriginalColorsField(): Lightswitch
    {
        $field = $this->_existingField('logoOriginalColors', Lightswitch::class);

        if ($field instanceof Lightswitch) {
            return $field;
        }

        $field = new Lightswitch([
            'uid' => self::ORIGINAL_COLORS_UID,
            'name' => 'Originalfarben anzeigen',
            'handle' => 'logoOriginalColors',
            'instructions' => 'Aus: Logos erscheinen einheitlich in Graustufen. An: Logos erscheinen in ihren eigenen Farben.',
            'searchable' => false,
            'translationMethod' => 'none',
            'default' => false,
        ]);

        return $this->_saveField($field);
    }

    /**
     * Returns the entry type `logoItem`, creating it if it is missing.
     *
     * @param Assets $logoImage
     * @return EntryType
     * @throws \Throwable
     */
    private function _ensureLogoItemType(Assets $logoImage): EntryType
    {
        $entriesService = Craft::$app->getEntries();
        $entryType = $entriesService->getEntryTypeByHandle('logoItem');

        if ($entryType !== null) {
            echo "    > entry type logoItem exists, skipped\n";

            return $entryType;
        }

        $fieldsService = Craft::$app->getFields();
        $layout = new FieldLayout(['type' => Entry::class, 'uid' => 'f735fa76-891a-40d9-9917-f10f4899b23f']);
        $tab = new FieldLayoutTab(['layout' => $layout, 'name' => 'Inhalt', 'uid' => 'dfb6bf29-8e35-4e05-be79-6d933042ef6b']);
        $tab->setElements([
            new CustomField($logoImage, [
                'uid' => '5c25fb72-33c2-48fa-8b78-adbb5dd5a6de',
                'required' => true,
            ]),
            new CustomField($fieldsService->getFieldByUid(self::PLAIN_TEXT_UID), [
                'uid' => '9281560f-a487-46ed-b430-e7c50868d920',
                'handle' => 'logoName',
                'label' => 'Name',
                'instructions' => 'Name des Unternehmens. Wird als Alternativtext und für Screenreader als Linktext verwendet.',
                'required' => true,
            ]),
            new CustomField($fieldsService->getFieldByUid(self::EXTERNAL_LINK_UID), [
                'uid' => 'e0711002-320b-4485-867e-adbd205297a8',
                'handle' => 'logoUrl',
                'label' => 'URL',
                'instructions' => 'Optional. Website des Unternehmens, öffnet in einem neuen Tab.',
                'required' => false,
            ]),
        ]);
        $layout->setTabs([$tab]);
        $layout->thumbFieldKey = 'layoutElement:5c25fb72-33c2-48fa-8b78-adbb5dd5a6de';
        $layout->setCardView(['layoutElement:e0711002-320b-4485-867e-adbd205297a8']);

        $entryType = new EntryType([
            'uid' => self::LOGO_ITEM_UID,
            'name' => 'Logo',
            'handle' => 'logoItem',
            'icon' => 'image',
            'hasTitleField' => false,
            'titleFormat' => '{logoName}',
            'showSlugField' => false,
            'showStatusField' => true,
        ]);
        $entryType->setFieldLayout($layout);

        if (!$entriesService->saveEntryType($entryType)) {
            throw new \RuntimeException('Could not save logoItem: ' . implode(', ', $entryType->getFirstErrors()));
        }

        echo "    > entry type logoItem created\n";

        return $entryType;
    }

    /**
     * Returns the matrix field `logos`, creating it if it is missing.
     *
     * @param EntryType $logoItem
     * @return Matrix
     * @throws \Throwable
     */
    private function _ensureLogosField(EntryType $logoItem): Matrix
    {
        $field = $this->_existingField('logos', Matrix::class);

        if ($field instanceof Matrix) {
            return $field;
        }

        $field = new Matrix([
            'uid' => self::LOGOS_UID,
            'name' => 'Logos',
            'handle' => 'logos',
            'instructions' => 'Reihenfolge per Drag & Drop.',
            'searchable' => false,
            'minEntries' => 1,
            'viewMode' => Matrix::VIEW_MODE_CARDS_GRID,
            'createButtonLabel' => 'Logo hinzufügen',
            'propagationMethod' => PropagationMethod::All,
        ]);
        $field->setEntryTypes([$logoItem]);

        return $this->_saveField($field);
    }

    /**
     * Returns the entry type `logoWall`, creating it if it is missing.
     *
     * @param Matrix $logos
     * @param Lightswitch $originalColors
     * @return EntryType
     * @throws \Throwable
     */
    private function _ensureLogoWallType(Matrix $logos, Lightswitch $originalColors): EntryType
    {
        $entriesService = Craft::$app->getEntries();
        $entryType = $entriesService->getEntryTypeByHandle('logoWall');

        if ($entryType !== null) {
            echo "    > entry type logoWall exists, skipped\n";

            return $entryType;
        }

        $fieldsService = Craft::$app->getFields();
        $plainText = $fieldsService->getFieldByUid(self::PLAIN_TEXT_UID);
        $layout = new FieldLayout(['type' => Entry::class, 'uid' => 'cf2e8778-c0c2-4684-9c23-180eed7712e4']);
        $tab = new FieldLayoutTab(['layout' => $layout, 'name' => 'Inhalt', 'uid' => '469b45a8-ba0e-4a9c-8384-881df912d38f']);
        $tab->setElements([
            new CustomField($plainText, [
                'uid' => 'fd646131-0879-46f1-b55a-f560f208a83e',
                'handle' => 'subtitle',
                'label' => 'Label',
                'required' => false,
            ]),
            new CustomField($plainText, [
                'uid' => '5455f94f-5d11-430f-8ee5-05dfebcd1702',
                'handle' => 'heading',
                'label' => 'Überschrift',
                'instructions' => 'Optional. *Wörter in Sternchen* erscheinen in Petrol.',
                'required' => false,
            ]),
            new CustomField($fieldsService->getFieldByUid(self::TEXT_UID), [
                'uid' => 'c545d1af-9f9a-40ad-a1f5-a3ec0438f7b0',
                'handle' => 'text',
                'label' => 'Intro',
                'instructions' => 'Optional. Steht rechts neben der Überschrift.',
                'required' => false,
            ]),
            new CustomField($logos, [
                'uid' => '50b2da4f-fca2-4147-8596-1b0a39b5eef1',
                'required' => true,
            ]),
            new CustomField($originalColors, [
                'uid' => '8867c01e-6b66-4bf3-bee3-535102035005',
            ]),
        ]);
        $layout->setTabs([$tab]);
        $layout->setCardView([
            'layoutElement:fd646131-0879-46f1-b55a-f560f208a83e',
            'layoutElement:5455f94f-5d11-430f-8ee5-05dfebcd1702',
        ]);

        $entryType = new EntryType([
            'uid' => self::LOGO_WALL_UID,
            'name' => 'Logowand',
            'handle' => 'logoWall',
            'icon' => 'grid',
            'hasTitleField' => false,
            'showSlugField' => false,
            'showStatusField' => true,
        ]);
        $entryType->setFieldLayout($layout);

        if (!$entriesService->saveEntryType($entryType)) {
            throw new \RuntimeException('Could not save logoWall: ' . implode(', ', $entryType->getFirstErrors()));
        }

        echo "    > entry type logoWall created\n";

        return $entryType;
    }

    /**
     * Appends `logoWall` to the end of the content builder unless it is
     * already there. The other entry types keep their order and groups.
     *
     * @param EntryType $logoWall
     * @throws \Throwable
     */
    private function _appendToContentBuilder(EntryType $logoWall): void
    {
        $fieldsService = Craft::$app->getFields();
        $field = $fieldsService->getFieldByUid(self::CONTENT_BUILDER_UID);

        if (!$field instanceof Matrix) {
            echo "    > content builder not found, skipped\n";

            return;
        }

        $configs = array_map(fn(EntryType $entryType) => $entryType->getUsageConfig(), $field->getEntryTypes());

        foreach ($configs as $config) {
            if ($config['uid'] === $logoWall->uid) {
                echo "    > content builder already has logoWall, skipped\n";

                return;
            }
        }

        $configs[] = ['uid' => $logoWall->uid, 'group' => self::GROUP];
        $field->setEntryTypes($configs);

        $this->_saveField($field);
        echo "    > logoWall appended to the content builder (group " . self::GROUP . ")\n";
    }

    /**
     * Returns an existing field of the given class, or null if there is none.
     *
     * @param string $handle
     * @param string $class
     * @return \craft\base\FieldInterface|null
     */
    private function _existingField(string $handle, string $class): ?\craft\base\FieldInterface
    {
        $field = Craft::$app->getFields()->getFieldByHandle($handle);

        if ($field === null) {
            return null;
        }

        if (!$field instanceof $class) {
            throw new \RuntimeException("A field with the handle \"$handle\" exists but is not a " . $class . '.');
        }

        echo "    > field $handle exists, skipped\n";

        return $field;
    }

    /**
     * Saves a field and returns it.
     *
     * @template T of \craft\base\FieldInterface
     * @param T $field
     * @return T
     * @throws \Throwable
     */
    private function _saveField(\craft\base\FieldInterface $field): \craft\base\FieldInterface
    {
        if (!Craft::$app->getFields()->saveField($field)) {
            throw new \RuntimeException("Could not save {$field->handle}: " . implode(', ', $field->getFirstErrors()));
        }

        echo "    > field {$field->handle} saved\n";

        return $field;
    }
}
