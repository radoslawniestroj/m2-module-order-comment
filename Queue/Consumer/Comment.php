<?php

declare(strict_types=1);

namespace Rn\OrderComment\Queue\Consumer;

use Rn\OrderComment\Model\ConfigProvider;
use Exception;
use Magento\Sales\Api\OrderRepositoryInterface;
use Psr\Log\LoggerInterface;

class Comment
{
    public function __construct(
        private readonly ConfigProvider $configProvider,
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly LoggerInterface $logger
    ) {
    }

    public function execute(int $orderId): void
    {
        $comment = $this->configProvider->getComment();

        try {
            $order = $this->orderRepository->get($orderId);
        } catch (Exception $e) {
            $this->logger->error(
                sprintf('There is no order with id %s. %s.', $orderId, $e->getMessage()),
                ['exception' => $e]
            );
            return;
        }

        $order->addCommentToStatusHistory($comment);

        try {
            $this->orderRepository->save($order);
        } catch (Exception $e) {
            $this->logger->error(
                sprintf('Something went wrong while saving order with id %s. %s.', $orderId, $e->getMessage()),
                ['exception' => $e]
            );
        }
    }
}
