<?php

declare(strict_types=1);

namespace Rn\OrderComment\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class ConfigProvider
{
    private const string XML_PATH_ORDER_COMMENT = 'sales/order_comment/comment';

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    public function getComment(): string
    {
        return (string)$this->scopeConfig->getValue(self::XML_PATH_ORDER_COMMENT);
    }
}
