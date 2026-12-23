<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\MerchantProduct;

use ArrayObject;
use Codeception\Actor;
use Codeception\Stub;
use Generated\Shared\Transfer\MerchantProductCriteriaTransfer;
use Generated\Shared\Transfer\MerchantProductTransfer;
use Generated\Shared\Transfer\ProductAbstractTransfer;
use Orm\Zed\MerchantProduct\Persistence\SpyMerchantProductAbstractQuery;
use Orm\Zed\Product\Persistence\SpyProductAbstractQuery;
use Spryker\Zed\EventBehavior\Business\EventBehaviorBusinessFactory;
use Spryker\Zed\EventBehavior\Dependency\Facade\EventBehaviorToEventInterface;
use Spryker\Zed\EventBehavior\EventBehaviorDependencyProvider;

/**
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method void pause()
 * @method \Spryker\Zed\MerchantProduct\Business\MerchantProductFacadeInterface getFacade()
 *
 * @SuppressWarnings(PHPMD)
 */
class MerchantProductBusinessTester extends Actor
{
    use _generated\MerchantProductBusinessTesterActions;

    /**
     * @return \ArrayObject<string, list<int>>
     */
    public function mockEventFacade(): ArrayObject
    {
        $triggeredEventIds = new ArrayObject();
        $eventFacadeMock = Stub::makeEmpty(EventBehaviorToEventInterface::class, [
            'triggerBulk' => function (string $eventName, array $eventEntityTransfers) use ($triggeredEventIds): void {
                $eventIds = $triggeredEventIds[$eventName] ?? [];

                foreach ($eventEntityTransfers as $eventEntityTransfer) {
                    $eventIds[] = $eventEntityTransfer->getIdOrFail();
                }

                $triggeredEventIds[$eventName] = $eventIds;
            },
        ]);
        $this->setDependency(EventBehaviorDependencyProvider::FACADE_EVENT, $eventFacadeMock, EventBehaviorBusinessFactory::class);

        return $triggeredEventIds;
    }

    public function triggerRuntimeEvents(): void
    {
        $this->getLocator()->eventBehavior()->facade()->triggerRuntimeEvents();
    }

    public function ensureMerchantProductAbstractTableIsEmpty(): void
    {
        $merchantProductAbstractQuery = $this->getMerchantProductAbstractPropelQuery();
        $merchantProductAbstractQuery->deleteAll();
    }

    protected function getMerchantProductAbstractPropelQuery(): SpyMerchantProductAbstractQuery
    {
        return SpyMerchantProductAbstractQuery::create();
    }

    public function findProductAbstractById(int $productAbstractId): ?ProductAbstractTransfer
    {
        $productAbstractEntity = SpyProductAbstractQuery::create()->findOneByIdProductAbstract($productAbstractId);

        if (!$productAbstractEntity) {
            return null;
        }

        $productAbstractTransfer = (new ProductAbstractTransfer())->fromArray($productAbstractEntity->toArray(), true);

        return $productAbstractTransfer;
    }

    public function findMerchantProduct(
        MerchantProductCriteriaTransfer $merchantProductCriteriaTransfer
    ): ?MerchantProductTransfer {
        $merchantProductAbstractQuery = SpyMerchantProductAbstractQuery::create();
        if (count($merchantProductCriteriaTransfer->getMerchantProductAbstractIds())) {
            $merchantProductAbstractQuery->filterByIdMerchantProductAbstract_In(
                $merchantProductCriteriaTransfer->getMerchantProductAbstractIds(),
            );
        }

        $merchantProductAbstractEntity = $merchantProductAbstractQuery->findOne();

        if (!$merchantProductAbstractEntity) {
            return null;
        }

        $merchantProductTransfer = (new MerchantProductTransfer())->fromArray($merchantProductAbstractEntity->toArray(), true);
        $merchantProductTransfer->setIdProductAbstract($merchantProductAbstractEntity->getFkProductAbstract());
        $merchantProductTransfer->setIdMerchant($merchantProductAbstractEntity->getFkMerchant());

        return $merchantProductTransfer;
    }
}
