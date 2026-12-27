<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionCode\Test\Unit\Plugin\Catalog\Ui\DataProvider\Product\Form\Modifier;

use FeWeDev\Base\Arrays;
use Infrangible\CatalogProductOptionCode\Plugin\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions;
use Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions as CustomOptionsModifier;
use PHPUnit\Framework\TestCase;

/**
 * Tests the fields for the codes in the product form.
 */
class CustomOptionsTest extends TestCase
{
    /**
     * The options and their values have a field for the code, the other fields stay.
     *
     * @return void
     */
    public function testAddsTheFields(): void
    {
        $meta = (new CustomOptions(new Arrays()))->afterModifyMeta(
            $this->createStub(CustomOptionsModifier::class),
            ['other' => ['children' => []]]
        );

        $this->assertArrayHasKey('other', $meta);
        $this->assertSame(2, substr_count((string)json_encode($meta), '"dataScope":"code"'));
    }
}
