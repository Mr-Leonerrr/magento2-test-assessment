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

        if ($this->getData('at_code') === 'short_description') {
            $html .= '<p>' . __('Descripción modificada por módulo VendorTest_HelloWorld') . '</p>';
        }

        return $html;
    }
}
