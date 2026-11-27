<?php
/**
 * @author      Leonardo Natera
 * @package     VendorTest_HelloWorld
 * @copyright   Copyright (c) 2026
 */

declare(strict_types=1);

namespace VendorTest\HelloWorld\Block\Product\View;

/**
 * Class DescriptionOverride - Modifies the product description block to add custom content.
 */
class DescriptionOverride extends \Magento\Catalog\Block\Product\View\Description
{
    /**
     * @inheritdoc
     */
    protected function _toHtml(): string
    {
        $html = parent::_toHtml();
        $html .= '<p>Hello World, this is a custom description!</p>';
        return $html;
    }
}
