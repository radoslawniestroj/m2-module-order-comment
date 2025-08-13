# Rn order comment #

## Overview ##
The module is responsible for setting a comment on an order after it has been placed. The comment content is retrieved from the admin panel.


### Features ###
* After an order is placed, its ID is sent to a queue. It is then retrieved from the queue, and the comment is set using that ID.
The comment content is fetched from the configuration.


### Configuration ###
`Stores -> Configuration -> Sales -> Sales -> Order Comment`
* Comment - Field for entering the comment to be sent to the queue.


### Testing ###
To test this functionality, you need to set the message content and place an order.
When testing in a staging environment, you must wait for the consumer to start.
Locally, use the following command `bin/magento queue:consumer:start rn.order.`.
