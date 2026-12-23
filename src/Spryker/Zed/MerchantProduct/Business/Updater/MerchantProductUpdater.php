<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantProduct\Business\Updater;

use Generated\Shared\Transfer\DeferredEventTransfer;
use Generated\Shared\Transfer\MerchantProductCriteriaTransfer;
use Generated\Shared\Transfer\MerchantProductTransfer;
use Spryker\Zed\MerchantProduct\Dependency\Facade\MerchantProductToEventBehaviorFacadeInterface;
use Spryker\Zed\MerchantProduct\Dependency\Facade\MerchantProductToProductFacadeInterface;
use Spryker\Zed\MerchantProduct\Persistence\MerchantProductEntityManagerInterface;
use Spryker\Zed\MerchantProduct\Persistence\MerchantProductRepositoryInterface;

class MerchantProductUpdater implements MerchantProductUpdaterInterface
{
    /**
     * @uses \Spryker\Zed\Product\Dependency\ProductEvents::PRODUCT_ABSTRACT_PUBLISH
     */
    protected const string EVENT_PRODUCT_ABSTRACT_PUBLISH = 'Product.product_abstract.publish';

    /**
     * @uses \Spryker\Zed\Product\Dependency\ProductEvents::PRODUCT_CONCRETE_PUBLISH
     */
    protected const string EVENT_PRODUCT_CONCRETE_PUBLISH = 'Product.product_concrete.publish';

    public function __construct(
        protected MerchantProductEntityManagerInterface $entityManager,
        protected MerchantProductRepositoryInterface $repository,
        protected MerchantProductToEventBehaviorFacadeInterface $eventBehaviorFacade,
        protected MerchantProductToProductFacadeInterface $productFacade,
    ) {
    }

    public function updateMerchantProduct(MerchantProductTransfer $merchantProductTransfer): MerchantProductTransfer
    {
        $existingMerchantProduct = $this->repository->findMerchantProduct(
            (new MerchantProductCriteriaTransfer())->setIdProductAbstract($merchantProductTransfer->getIdProductAbstract()),
        );

        $newIdMerchant = $merchantProductTransfer->getIdMerchant();

        if ($existingMerchantProduct !== null && !$newIdMerchant) {
            $this->entityManager->delete($existingMerchantProduct);
            $this->createProductPublishEvents($merchantProductTransfer->getIdProductAbstractOrFail());

            return $merchantProductTransfer;
        }

        if ($existingMerchantProduct === null && $newIdMerchant) {
            $this->entityManager->create(
                (new MerchantProductTransfer())
                    ->setIdMerchant($newIdMerchant)
                    ->setIdProductAbstract($merchantProductTransfer->getIdProductAbstract()),
            );
            $this->createProductPublishEvents($merchantProductTransfer->getIdProductAbstractOrFail());

            return $merchantProductTransfer;
        }

        if ($existingMerchantProduct !== null && $existingMerchantProduct->getIdMerchant() !== (int)$newIdMerchant) {
            $this->entityManager->update(
                $existingMerchantProduct->setIdMerchant($newIdMerchant),
            );
            $this->createProductPublishEvents($merchantProductTransfer->getIdProductAbstractOrFail());
        }

        return $merchantProductTransfer;
    }

    protected function createProductPublishEvents(int $idProductAbstract): void
    {
        $this->eventBehaviorFacade->triggerDeferredEvent(
            (new DeferredEventTransfer())
                ->setEventName(static::EVENT_PRODUCT_ABSTRACT_PUBLISH)
                ->setEntityIds([$idProductAbstract]),
        );
        $this->eventBehaviorFacade->triggerDeferredEvent(
            (new DeferredEventTransfer())
                ->setEventName(static::EVENT_PRODUCT_CONCRETE_PUBLISH)
                ->setEntityIds($this->productFacade->findProductConcreteIdsByAbstractProductId($idProductAbstract)),
        );
    }
}
