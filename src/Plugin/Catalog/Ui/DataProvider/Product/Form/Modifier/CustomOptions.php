<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionCode\Plugin\Catalog\Ui\DataProvider\Product\Form\Modifier;

use FeWeDev\Base\Arrays;
use Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions as CustomOptionsModifier;
use Magento\Ui\Component\Form\Element\DataType\Text;
use Magento\Ui\Component\Form\Element\Input;
use Magento\Ui\Component\Form\Field;

/**
 * Adds the field "Code" to the custom options of the product form and to their values.
 */
class CustomOptions
{
    /** Name of the field and of the columns in the database. */
    public const FIELD_CODE_NAME = 'code';

    /** The field is in front of the other fields. */
    private const SORT_ORDER = 5;

    /**
     * @param Arrays $arrays
     */
    public function __construct(protected Arrays $arrays)
    {
    }

    /**
     * Adds the fields.
     *
     * @param CustomOptionsModifier $subject
     * @param array $result
     * @phpstan-param array<string, mixed> $result
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterModifyMeta(CustomOptionsModifier $subject, array $result): array
    {
        $optionPath = [
            CustomOptionsModifier::GROUP_CUSTOM_OPTIONS_NAME,
            'children',
            CustomOptionsModifier::GRID_OPTIONS_NAME,
            'children',
            'record',
            'children',
            CustomOptionsModifier::CONTAINER_OPTION,
            'children'
        ];

        $result = $this->arrays->addDeepValue(
            $result,
            [...$optionPath, CustomOptionsModifier::CONTAINER_COMMON_NAME, 'children', self::FIELD_CODE_NAME],
            $this->getCodeFieldConfig()
        );

        return $this->arrays->addDeepValue(
            $result,
            [
                ...$optionPath,
                CustomOptionsModifier::GRID_TYPE_SELECT_NAME,
                'children',
                'record',
                'children',
                self::FIELD_CODE_NAME
            ],
            $this->getCodeFieldConfig()
        );
    }

    /**
     * Returns the configuration of the field.
     *
     * @return array<string, mixed>
     */
    private function getCodeFieldConfig(): array
    {
        return [
            'arguments' => [
                'data' => [
                    'config' => [
                        'label'         => __('Code'),
                        'componentType' => Field::NAME,
                        'formElement'   => Input::NAME,
                        'dataScope'     => self::FIELD_CODE_NAME,
                        'dataType'      => Text::NAME,
                        'sortOrder'     => self::SORT_ORDER,
                        'validation'    => ['max_text_length' => 255]
                    ]
                ]
            ]
        ];
    }
}
