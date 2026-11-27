<?php
/**
 * @author      Leonardo Natera
 * @package     VendorTest_HelloWorld
 * @copyright   Copyright (c) 2026
 */

declare(strict_types=1);

namespace VendorTest\HelloWorld\Controller\Index;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\Result\RawFactory;

class Index implements HttpGetActionInterface
{
    /**
     * Constructor
     *
     * @param RawFactory $rawFactory
     */
    public function __construct(
        private RawFactory $rawFactory,
    ) {
    }

    /**
     * View page action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $raw = $this->rawFactory->create();
        $raw->setContents('<h1>Hola Mundo desde mi módulo</h1>');
        return $raw;
    }
}
