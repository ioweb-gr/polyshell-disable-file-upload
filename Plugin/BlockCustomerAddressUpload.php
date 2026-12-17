<?php

declare(strict_types=1);

namespace Ioweb\PolyshellDisableFileUpload\Plugin;

use Magento\Customer\Controller\Address\File\Upload;
use Magento\Framework\Controller\Result\Raw;
use Magento\Framework\Controller\Result\RawFactory;

class BlockCustomerAddressUpload
{
    private RawFactory $resultFactory;

    public function __construct(RawFactory $resultFactory)
    {
        $this->resultFactory = $resultFactory;
    }

    public function aroundExecute(Upload $subject, callable $proceed): Raw
    {
        $response = $this->resultFactory->create();
        $response->setHttpResponseCode(403);
        $response->setHeader('Content-Type', 'text/plain', true);
        $response->setContents('Customer address file uploads are disabled.');

        return $response;
    }
}
