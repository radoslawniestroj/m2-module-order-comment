<?php

declare(strict_types=1);

namespace Rn\OrderComment\Observer;

use Rn\OrderComment\Enum\QueueTopic;
use Exception;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\MessageQueue\PublisherInterface;
use Magento\Sales\Model\Order;
use Psr\Log\LoggerInterface;

class AddOrderComment implements ObserverInterface
{
    public function __construct(
        private readonly PublisherInterface $publisher,
        private readonly LoggerInterface $logger
    ) {
    }

    public function execute(Observer $observer): void
    {
        /** @var Order $order */
        $order = $observer->getEvent()->getOrder();
        $orderId = (int)$order->getEntityId();

        try {
            $this->publisher->publish(QueueTopic::ORDER_COMMENT_TOPIC, $orderId);
        } catch (Exception $e){
            $this->logger->error(sprintf(
                'Something went wrong while publishing order id %s to queue %s. %s.',
                $orderId,
                QueueTopic::ORDER_COMMENT_TOPIC,
                $e->getMessage()
            ));
        }
    }
}
