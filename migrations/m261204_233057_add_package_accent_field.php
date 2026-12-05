<?php

namespace craft\contentmigrations;

use Craft;
use craft\db\Migration;
use craft\fieldlayoutelements\CustomField;
use craft\fields\Dropdown;

/**
 * Adds the `packageAccent` dropdown (step of a package hero, CD
 * "Unterscheiden über Abstufung": step1, step2, step3; colour-neutral values,
 * the colours live in app.css) and appends it to the
 * first tab of the `package` entry type.
 *
 * Idempotent: an existing field or layout element is left untouched, other
 * fields and tabs of the layout are kept, and no entry is resaved (the
 * layout keeps its ID, so Craft does not queue a resave). Entries without a
 * value fall back to the package's position in the template.
 *
 * Also renames the `heroColor` option `petrol` from "Petrol dunkel" to
 * "Petrol", because the case hero now shows CD petrol (#A3C5CB). The stored
 * value stays `petrol`.
 */
class m261204_233057_add_package_accent_field extends Migration
{
    // Const Properties
    // =========================================================================

    /**
     * @var string Fixed UID of the field, identical on every environment
     */
    public const FIELD_UID = '6f5c2588-63bb-415e-936a-91d5e7c08694';

    /**
     * @var string Fixed UID of the field layout element
     */
    public const ELEMENT_UID = '7a84c682-6615-4f94-baff-0dc67e1f5e90';

    // Public Methods
    // =========================================================================

    /**
     * @inheritdoc
     * @throws \Throwable
     */
    public function safeUp(): bool
    {
        $field = $this->_ensureField();
        $this->_ensureLayoutElement($field);
        $this->_renamePetrolOption();

        return true;
    }

    /**
     * @inheritdoc
     */
    public function safeDown(): bool
    {
        echo "m261204_233057_add_package_accent_field cannot be reverted. Remove the field in the control panel.\n";

        return false;
    }

    // Private Methods
    // =========================================================================

    /**
     * Returns the `packageAccent` field, creating it if it is missing.
     *
     * @return Dropdown
     * @throws \Throwable
     */
    private function _ensureField(): Dropdown
    {
        $fieldsService = Craft::$app->getFields();
        $field = $fieldsService->getFieldByHandle('packageAccent');

        if ($field instanceof Dropdown) {
            echo "    > field packageAccent exists, skipped\n";

            return $field;
        }

        if ($field !== null) {
            throw new \RuntimeException('A field with the handle "packageAccent" exists but is not a dropdown.');
        }

        $field = new Dropdown([
            'uid' => self::FIELD_UID,
            'name' => 'Paket-Farbe',
            'handle' => 'packageAccent',
            'instructions' => 'Stufe der Hero-Fläche (CD: Unterscheiden über Abstufung). Leer: nach Position, Paket 1 Stufe 1, Paket 2 Stufe 2, ab Paket 3 Stufe 3.',
            'searchable' => false,
            'translationMethod' => 'none',
            'options' => [
                ['label' => 'Automatisch (nach Position)', 'value' => '', 'default' => true],
                ['label' => 'Stufe 1 (hell)', 'value' => 'step1', 'default' => false],
                ['label' => 'Stufe 2 (mittel)', 'value' => 'step2', 'default' => false],
                ['label' => 'Stufe 3 (dunkel)', 'value' => 'step3', 'default' => false],
            ],
        ]);

        if (!$fieldsService->saveField($field)) {
            throw new \RuntimeException('Could not save packageAccent: ' . implode(', ', $field->getFirstErrors()));
        }

        echo "    > field packageAccent created\n";

        return $field;
    }

    /**
     * Appends the field to the first tab of the `package` entry type unless
     * the layout already contains it.
     *
     * @param Dropdown $field
     * @throws \Throwable
     */
    private function _ensureLayoutElement(Dropdown $field): void
    {
        $entriesService = Craft::$app->getEntries();
        $entryType = $entriesService->getEntryTypeByHandle('package');

        if ($entryType === null) {
            echo "    > entry type package not found, layout skipped\n";

            return;
        }

        $layout = $entryType->getFieldLayout();

        if ($layout->getFieldByHandle('packageAccent') !== null) {
            echo "    > package layout already has packageAccent, skipped\n";

            return;
        }

        $tabs = $layout->getTabs();

        if (empty($tabs)) {
            echo "    > package layout has no tabs, layout skipped\n";

            return;
        }

        $elements = $tabs[0]->getElements();
        $elements[] = new CustomField($field, [
            'uid' => self::ELEMENT_UID,
            'required' => false,
        ]);
        $tabs[0]->setElements($elements);
        $layout->setTabs($tabs);

        if (!$entriesService->saveEntryType($entryType)) {
            throw new \RuntimeException('Could not save the package entry type: ' . implode(', ', $entryType->getFirstErrors()));
        }

        echo "    > packageAccent appended to tab \"{$tabs[0]->name}\" of package\n";
    }

    /**
     * Renames the label of the `heroColor` option `petrol` if it still has the
     * old label. Values and other options stay as they are.
     *
     * @throws \Throwable
     */
    private function _renamePetrolOption(): void
    {
        $fieldsService = Craft::$app->getFields();
        $field = $fieldsService->getFieldByHandle('heroColor');

        if (!$field instanceof Dropdown) {
            echo "    > field heroColor not found, skipped\n";

            return;
        }

        $changed = false;
        $options = $field->options;

        foreach ($options as $i => $option) {
            if (($option['value'] ?? null) === 'petrol' && ($option['label'] ?? null) === 'Petrol dunkel') {
                $options[$i]['label'] = 'Petrol';
                $changed = true;
            }
        }

        if (!$changed) {
            echo "    > heroColor option petrol already renamed, skipped\n";

            return;
        }

        $field->options = $options;

        if (!$fieldsService->saveField($field)) {
            throw new \RuntimeException('Could not save heroColor: ' . implode(', ', $field->getFirstErrors()));
        }

        echo "    > heroColor option petrol renamed to \"Petrol\"\n";
    }
}
