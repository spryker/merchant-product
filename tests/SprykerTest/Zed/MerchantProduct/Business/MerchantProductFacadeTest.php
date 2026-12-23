<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Spryker Marketplace License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\MerchantProduct\Business;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\CartChangeTransfer;
use Generated\Shared\Transfer\ItemTransfer;
use Generated\Shared\Transfer\MerchantProductCriteriaTransfer;
use Generated\Shared\Transfer\MerchantProductTransfer;
use Generated\Shared\Transfer\MerchantTransfer;
use Generated\Shared\Transfer\ShoppingListItemTransfer;
use Spryker\Shared\Kernel\Transfer\Exception\RequiredTransferPropertyException;
use Spryker\Zed\MerchantProduct\Business\Exception\MerchantProductExistsException;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group MerchantProduct
 * @group Business
 * @group Facade
 * @group MerchantProductFacadeTest
 *
 * Add your own group annotations below this line
 */
class MerchantProductFacadeTest extends Unit
{
    /**
     * @var string
     */
    protected const TEST_SKU = 'test-sku';

    /**
     * @var string
     */
    protected const TEST_PRODUCT_OFFER_REFERENCE = 'test-product-offer-reference';

    /**
     * @var string
     */
    protected const TEST_MERCHANT_REFERENCE = 'test-merchant-reference';

    protected const string EVENT_PRODUCT_ABSTRACT_PUBLISH = 'Product.product_abstract.publish';

    protected const string EVENT_PRODUCT_CONCRETE_PUBLISH = 'Product.product_concrete.publish';

    /**
     * @var \SprykerTest\Zed\MerchantProduct\MerchantProductBusinessTester
     */
    protected $tester;

    public function testFindMerchantReturnsMerchant(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $expectedMerchantTransfer = $this->tester->haveMerchant();
        $productAbstractTransfer = $this->tester->haveProductAbstract();
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $expectedMerchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productAbstractTransfer->getIdProductAbstract(),
        ]);

        // Act
        $merchantTransfer = $this->tester->getFacade()->findMerchant(
            (new MerchantProductCriteriaTransfer())->setIdProductAbstract($productAbstractTransfer->getIdProductAbstract()),
        );

        // Assert
        $this->assertSame($expectedMerchantTransfer->getIdMerchant(), $merchantTransfer->getIdMerchant());
        $this->assertSame($expectedMerchantTransfer->getName(), $merchantTransfer->getName());
    }

    public function testFindMerchantForNotExistingMerchantProductReturnsNull(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();

        // Act
        $merchantTransfer = $this->tester->getFacade()->findMerchant(
            (new MerchantProductCriteriaTransfer())->setIdProductAbstract(1),
        );

        // Assert
        $this->assertNull($merchantTransfer);
    }

    public function testGetByIdProductAbstract(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $productConcreteTransfer = $this->tester->haveProduct();
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productConcreteTransfer->getFkProductAbstract(),
        ]);
        $merchantProductCriteriaTransfer = (new MerchantProductCriteriaTransfer())
            ->setIdProductAbstract($productConcreteTransfer->getFkProductAbstract());

        // Act
        $merchantProductCollectionTransfer = $this->tester->getFacade()->get($merchantProductCriteriaTransfer);

        // Assert
        $this->assertCount(1, $merchantProductCollectionTransfer->getMerchantProducts());
    }

    public function testGetByIdMerchantProductAbstracts(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $productConcreteTransfer1 = $this->tester->haveProduct();
        $productConcreteTransfer2 = $this->tester->haveProduct();
        $merchantProductTransfer1 = $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productConcreteTransfer1->getFkProductAbstract(),
        ]);
        $merchantProductTransfer2 = $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productConcreteTransfer2->getFkProductAbstract(),
        ]);
        $merchantProductCriteriaTransfer = (new MerchantProductCriteriaTransfer())
            ->addMerchantProductAbstractId($merchantProductTransfer1->getIdMerchantProductAbstract())
            ->addMerchantProductAbstractId($merchantProductTransfer2->getIdMerchantProductAbstract());

        // Act
        $merchantProductCollectionTransfer = $this->tester->getFacade()->get($merchantProductCriteriaTransfer);

        // Assert
        $this->assertCount(2, $merchantProductCollectionTransfer->getMerchantProducts());
    }

    public function testGetByIdMerchants(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $merchantTransfer2 = $this->tester->haveMerchant();
        $productConcreteTransfer1 = $this->tester->haveProduct();
        $productConcreteTransfer2 = $this->tester->haveProduct();
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productConcreteTransfer1->getFkProductAbstract(),
        ]);
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer2->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productConcreteTransfer2->getFkProductAbstract(),
        ]);
        $merchantProductCriteriaTransfer = (new MerchantProductCriteriaTransfer())
            ->addIdMerchant($merchantTransfer->getIdMerchant())
            ->addIdMerchant($merchantTransfer2->getIdMerchant());

        // Act
        $merchantProductCollectionTransfer = $this->tester->getFacade()->get($merchantProductCriteriaTransfer);

        // Assert
        $this->assertCount(2, $merchantProductCollectionTransfer->getMerchantProducts());
    }

    public function testGetBySkus(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $merchantTransfer2 = $this->tester->haveMerchant();
        $productConcreteTransfer = $this->tester->haveProduct();
        $productConcreteTransfer2 = $this->tester->haveProduct();

        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productConcreteTransfer->getFkProductAbstract(),
        ]);
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer2->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productConcreteTransfer2->getFkProductAbstract(),
        ]);
        $merchantProductCriteriaTransfer = (new MerchantProductCriteriaTransfer())
            ->addProductConcreteSku($productConcreteTransfer->getSku())
            ->addProductConcreteSku($productConcreteTransfer2->getSku());

        // Act
        $merchantProductCollectionTransfer = $this->tester->getFacade()->get($merchantProductCriteriaTransfer);

        // Assert
        $this->assertCount(2, $merchantProductCollectionTransfer->getMerchantProducts());
    }

    public function testValidateCartChangeIgnoresGenericProducts(): void
    {
        // Arrange
        $cartChangeTransfer = (new CartChangeTransfer())
            ->addItem(
                (new ItemTransfer())
                    ->setSku(static::TEST_SKU),
            );

        // Act
        $cartPreCheckResponseTransfer = $this->tester->getFacade()->validateCartChange($cartChangeTransfer);

        // Assert
        $this->assertTrue($cartPreCheckResponseTransfer->getIsSuccess());
        $this->assertEmpty($cartPreCheckResponseTransfer->getMessages());
    }

    public function testValidateCartChangeIgnoresItemsWithProductOfferReference(): void
    {
        // Arrange
        $cartChangeTransfer = (new CartChangeTransfer())
            ->addItem(
                (new ItemTransfer())
                    ->setSku(static::TEST_SKU)
                    ->setProductOfferReference(static::TEST_PRODUCT_OFFER_REFERENCE),
            );

        // Act
        $cartPreCheckResponseTransfer = $this->tester->getFacade()->validateCartChange($cartChangeTransfer);

        // Assert
        $this->assertTrue($cartPreCheckResponseTransfer->getIsSuccess());
        $this->assertEmpty($cartPreCheckResponseTransfer->getMessages());
    }

    public function testValidateCartChangeFailsForInvalidMerchantProducts(): void
    {
        // Arrange
        $cartChangeTransfer = (new CartChangeTransfer())
            ->addItem(
                (new ItemTransfer())
                    ->setSku(static::TEST_SKU)
                    ->setMerchantReference(static::TEST_MERCHANT_REFERENCE),
            );

        // Act
        $cartPreCheckResponseTransfer = $this->tester->getFacade()->validateCartChange($cartChangeTransfer);

        // Assert
        $this->assertFalse($cartPreCheckResponseTransfer->getIsSuccess());
        $this->assertNotEmpty($cartPreCheckResponseTransfer->getMessages());
    }

    public function testValidateCartChangeSuccessForValidMerchantProduct(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();

        $merchantTransfer = $this->tester->haveMerchant();
        $concreteProductTransfer = $this->tester->haveProduct();

        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $concreteProductTransfer->getFkProductAbstract(),
        ]);

        $cartChangeTransfer = (new CartChangeTransfer())
            ->addItem(
                (new ItemTransfer())
                    ->setAbstractSku($concreteProductTransfer->getAbstractSku())
                    ->setMerchantReference($merchantTransfer->getMerchantReference())
                    ->setSku($concreteProductTransfer->getSku()),
            );

        // Act
        $cartPreCheckResponseTransfer = $this->tester->getFacade()->validateCartChange($cartChangeTransfer);

        // Assert
        $this->assertTrue($cartPreCheckResponseTransfer->getIsSuccess());
        $this->assertEmpty($cartPreCheckResponseTransfer->getMessages());
    }

    public function testFindMerchantProductFindsExistingProductByIdProductAbstractAndIdMerchant(): void
    {
        // Arrange
        $merchantTransfer = $this->tester->haveMerchant();
        $expectedProductAbstractTransfer = $this->tester->haveProductAbstract();
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $expectedProductAbstractTransfer->getIdProductAbstract(),
        ]);

        // Act
        $merchantProductTransfer = $this->tester->getFacade()->findMerchantProduct(
            (new MerchantProductCriteriaTransfer())
                ->setIdProductAbstract($expectedProductAbstractTransfer->getIdProductAbstract())
                ->setIdMerchant($merchantTransfer->getIdMerchant()),
        );

        // Assert
        $this->assertNotNull($merchantProductTransfer);
        $this->assertNotNull($merchantProductTransfer->getProductAbstract());
        $this->assertSame(
            $expectedProductAbstractTransfer->getIdProductAbstract(),
            $merchantProductTransfer->getProductAbstract()->getIdProductAbstract(),
        );
    }

    public function testFindMerchantProductReturnsNullIfMerchantProductDoesNotExist(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $productAbstractTransfer = $this->tester->haveProductAbstract();

        // Act
        $merchantProductTransfer = $this->tester->getFacade()->findMerchantProduct(
            (new MerchantProductCriteriaTransfer())
                ->setIdProductAbstract($productAbstractTransfer->getIdProductAbstract())
                ->setIdMerchant($merchantTransfer->getIdMerchant()),
        );

        // Assert
        $this->assertNull($merchantProductTransfer);
    }

    public function testValidateMerchantProductIsSuccessful(): void
    {
        // Arrange
        $merchantTransfer = $this->tester->haveMerchant();
        $productAbstractTransfer = $this->tester->haveProductAbstract();
        $merchantProductTransfer = $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productAbstractTransfer->getIdProductAbstract(),
        ]);
        $merchantProductTransfer->setProductAbstract($productAbstractTransfer);

        // Act
        $validationResponseTransfer = $this->tester->getFacade()->validateMerchantProduct($merchantProductTransfer);

        // Assert
        $this->assertTrue($validationResponseTransfer->getIsSuccess());
    }

    public function testValidateMerchantProductFailsIfAbstractProductDoesNotBelongToMerchant(): void
    {
        // Arrange
        $merchantTransfer = $this->tester->haveMerchant();
        $productAbstractTransfer1 = $this->tester->haveProductAbstract();
        $productAbstractTransfer2 = $this->tester->haveProductAbstract();
        $merchantProductTransfer = $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productAbstractTransfer2->getIdProductAbstract(),
        ]);
        $merchantProductTransfer->setProductAbstract($productAbstractTransfer1);

        // Act
        $validationResponseTransfer = $this->tester->getFacade()->validateMerchantProduct($merchantProductTransfer);

        // Assert
        $this->assertFalse($validationResponseTransfer->getIsSuccess());
    }

    public function testGetProductConcreteCollectionByIdMerchant(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer1 = $this->tester->haveMerchant();
        $merchantTransfer2 = $this->tester->haveMerchant();
        $productConcreteTransfer1 = $this->tester->haveFullProduct();
        $productConcreteTransfer2 = $this->tester->haveFullProduct();
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer1->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productConcreteTransfer1->getFkProductAbstract(),
        ]);
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer2->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productConcreteTransfer2->getFkProductAbstract(),
        ]);
        $merchantProductCriteriaTransfer = (new MerchantProductCriteriaTransfer())->setIdMerchant($merchantTransfer1->getIdMerchant());

        // Act
        $productConcreteCollectionTransfer = $this->tester->getFacade()->getProductConcreteCollection($merchantProductCriteriaTransfer);

        // Assert
        $this->assertCount(1, $productConcreteCollectionTransfer->getProducts());
        $this->assertSame(
            $productConcreteCollectionTransfer->getProducts()[0]->getFkProductAbstract(),
            $productConcreteTransfer1->getFkProductAbstract(),
        );
    }

    public function testGetProductConcreteCollectionByIdMerchantAndIdProductAbstract(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $productConcreteTransfer1 = $this->tester->haveFullProduct();
        $productConcreteTransfer2 = $this->tester->haveFullProduct();
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productConcreteTransfer1->getFkProductAbstract(),
        ]);
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productConcreteTransfer2->getFkProductAbstract(),
        ]);
        $merchantProductCriteriaTransfer = (new MerchantProductCriteriaTransfer())
            ->setIdMerchant($merchantTransfer->getIdMerchant())
            ->setIdProductAbstract($productConcreteTransfer1->getFkProductAbstract());

        // Act
        $productConcreteCollectionTransfer = $this->tester->getFacade()->getProductConcreteCollection($merchantProductCriteriaTransfer);

        // Assert
        $this->assertCount(1, $productConcreteCollectionTransfer->getProducts());
        $this->assertSame(
            $productConcreteCollectionTransfer->getProducts()[0]->getFkProductAbstract(),
            $productConcreteTransfer1->getFkProductAbstract(),
        );
    }

    public function testGetProductConcreteCollectionByIdMerchantAndIdProductConcrete(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $productConcreteTransfer1 = $this->tester->haveFullProduct();
        $productConcreteTransfer2 = $this->tester->haveFullProduct();
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productConcreteTransfer1->getFkProductAbstract(),
        ]);
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productConcreteTransfer2->getFkProductAbstract(),
        ]);
        $merchantProductCriteriaTransfer = (new MerchantProductCriteriaTransfer())
            ->setIdMerchant($merchantTransfer->getIdMerchant())
            ->addIdProductConcrete($productConcreteTransfer1->getIdProductConcrete());

        // Act
        $productConcreteCollectionTransfer = $this->tester->getFacade()->getProductConcreteCollection($merchantProductCriteriaTransfer);

        // Assert
        $this->assertCount(1, $productConcreteCollectionTransfer->getProducts());
        $this->assertSame(
            $productConcreteCollectionTransfer->getProducts()[0]->getIdProductConcrete(),
            $productConcreteTransfer1->getIdProductConcrete(),
        );
    }

    public function testFindProductConcreteFindsConcreteProductByIdProductConcrete(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $productConcreteTransfer = $this->tester->haveFullProduct();
        $merchantTransfer = $this->tester->haveMerchant();
        $this->createMerchantProduct(
            $merchantTransfer->getIdMerchantOrFail(),
            $productConcreteTransfer->getFkProductAbstractOrFail(),
        );

        // Act
        $merchantProductConcreteTransfer = $this->tester->getFacade()->findProductConcrete(
            (new MerchantProductCriteriaTransfer())
                ->addIdProductConcrete($productConcreteTransfer->getIdProductConcreteOrFail())
                ->setIdMerchant($merchantTransfer->getIdMerchantOrFail()),
        );

        // Assert
        $this->assertNotNull($merchantProductConcreteTransfer);
        $this->assertEquals(
            $productConcreteTransfer->getIdProductConcreteOrFail(),
            $merchantProductConcreteTransfer->getIdProductConcreteOrFail(),
        );
    }

    public function testFindProductConcreteFindsConcreteProductByIdMerchantProductAbstract(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $productConcreteTransfer = $this->tester->haveFullProduct();
        $merchantTransfer = $this->tester->haveMerchant();
        $merchantProductTransfer = $this->createMerchantProduct(
            $merchantTransfer->getIdMerchantOrFail(),
            $productConcreteTransfer->getFkProductAbstractOrFail(),
        );

        $merchantProductCriteriaTransfer = (new MerchantProductCriteriaTransfer())
            ->setIdMerchant($merchantTransfer->getIdMerchantOrFail())
            ->addMerchantProductAbstractId($merchantProductTransfer->getIdMerchantProductAbstractOrFail())
            ->addIdProductConcrete($productConcreteTransfer->getIdProductConcreteOrFail());

        // Act
        $merchantProductConcreteTransfer = $this->tester
            ->getFacade()
            ->findProductConcrete($merchantProductCriteriaTransfer);

        // Assert
        $this->assertNotNull($merchantProductConcreteTransfer);
        $this->assertEquals(
            $productConcreteTransfer->getIdProductConcreteOrFail(),
            $merchantProductConcreteTransfer->getIdProductConcreteOrFail(),
        );
    }

    public function testFindProductConcreteFindsConcreteProductByFkProductAbstract(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $productConcreteTransfer = $this->tester->haveFullProduct();
        $merchantTransfer = $this->tester->haveMerchant();
        $this->createMerchantProduct(
            $merchantTransfer->getIdMerchantOrFail(),
            $productConcreteTransfer->getFkProductAbstractOrFail(),
        );

        $merchantProductCriteriaTransfer = (new MerchantProductCriteriaTransfer())
            ->setIdProductAbstract($productConcreteTransfer->getFkProductAbstractOrFail())
            ->addIdProductConcrete($productConcreteTransfer->getIdProductConcreteOrFail())
            ->setIdMerchant($merchantTransfer->getIdMerchantOrFail());

        // Act
        $merchantProductConcreteTransfer = $this->tester
            ->getFacade()
            ->findProductConcrete($merchantProductCriteriaTransfer);

        // Assert
        $this->assertNotNull($merchantProductConcreteTransfer);
        $this->assertEquals(
            $productConcreteTransfer->getIdProductConcreteOrFail(),
            $merchantProductConcreteTransfer->getIdProductConcreteOrFail(),
        );
    }

    public function testFindProductConcreteReturnsNullIfMerchantProductDoesNotExist(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $productConcreteTransfer = $this->tester->haveFullProduct();

        // Act
        $merchantProductConcreteTransfer = $this->tester->getFacade()->findProductConcrete(
            (new MerchantProductCriteriaTransfer())
                ->addIdProductConcrete($productConcreteTransfer->getIdProductConcreteOrFail())
                ->setIdMerchant($this->tester->haveMerchant()->getIdMerchantOrFail()),
        );

        // Assert
        $this->assertNull($merchantProductConcreteTransfer);
    }

    public function testIsProductConcreteOwnedByMerchantReturnsTrueIfMerchantOwnsTheProduct(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $productConcreteTransfer = $this->tester->haveFullProduct();
        $this->createMerchantProduct(
            $merchantTransfer->getIdMerchantOrFail(),
            $productConcreteTransfer->getFkProductAbstractOrFail(),
        );

        // Act
        $isProductConcreteOwnedByMerchant = $this->tester->getFacade()->isProductConcreteOwnedByMerchant(
            $productConcreteTransfer,
            $merchantTransfer,
        );

        // Assert
        $this->assertTrue($isProductConcreteOwnedByMerchant);
    }

    public function testIsProductConcreteOwnedByMerchantReturnsFalseIfMerchantDoesNotOwnTheProduct(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer1 = $this->tester->haveMerchant();
        $merchantTransfer2 = $this->tester->haveMerchant();
        $productConcreteTransfer1 = $this->tester->haveFullProduct();
        $productConcreteTransfer2 = $this->tester->haveFullProduct();
        $this->createMerchantProduct(
            $merchantTransfer1->getIdMerchantOrFail(),
            $productConcreteTransfer1->getFkProductAbstractOrFail(),
        );
        $this->createMerchantProduct(
            $merchantTransfer2->getIdMerchantOrFail(),
            $productConcreteTransfer2->getFkProductAbstractOrFail(),
        );

        // Act
        $isProductConcreteOwnedByMerchant = $this->tester->getFacade()->isProductConcreteOwnedByMerchant(
            $productConcreteTransfer2,
            $merchantTransfer1,
        );

        // Assert
        $this->assertFalse($isProductConcreteOwnedByMerchant);
    }

    public function testCreateCreatesRelationBetweenProductAbstractAndMerchantProduct(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $productConcreteTransfer = $this->tester->haveFullProduct();
        $merchantProductTransfer = (new MerchantProductTransfer())
            ->setIdMerchant($merchantTransfer->getIdMerchantOrFail())
            ->setIdProductAbstract($productConcreteTransfer->getFkProductAbstractOrFail());
        $merchantProductCriteriaTransfer = new MerchantProductCriteriaTransfer();

        // Act
        $createdMerchantProductTransfer = $this->tester->getFacade()->create($merchantProductTransfer);
        $merchantProductTransferFromDb = $this->tester->findMerchantProduct($merchantProductCriteriaTransfer->addMerchantProductAbstractId(
            $createdMerchantProductTransfer->getIdMerchantProductAbstractOrFail(),
        ));

        // Assert
        $this->assertSame(
            $merchantTransfer->getMerchantReference(),
            $createdMerchantProductTransfer->getMerchantReference(),
        );
        $this->assertSame(
            $createdMerchantProductTransfer->setMerchantReference(null)->setProducts(new ArrayObject())->toArray(),
            $merchantProductTransferFromDb->toArray(),
        );
    }

    public function testCreateThrowsExceptionWhenIdMerchantIsNotSet(): void
    {
        // Arrange
        $merchantProductTransfer = (new MerchantProductTransfer())
            ->setIdProductAbstract(1);

        //Assert
        $this->expectException(RequiredTransferPropertyException::class);

        // Act
        $this->tester->getFacade()->create($merchantProductTransfer);
    }

    public function testCreateThrowsExceptionWhenMerchantProductExists(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();

        $merchantTransfer = $this->tester->haveMerchant();
        $productConcreteTransfer = $this->tester->haveFullProduct();
        $merchantProductTransfer = (new MerchantProductTransfer())
            ->setIdMerchant($merchantTransfer->getIdMerchantOrFail())
            ->setIdProductAbstract($productConcreteTransfer->getFkProductAbstractOrFail());

        $this->tester->getFacade()->create($merchantProductTransfer);

        // Assert
        $this->expectException(MerchantProductExistsException::class);

        // Act
        $this->tester->getFacade()->create($merchantProductTransfer);
    }

    public function testCreateThrowsExceptionWhenIdProductAbstractIsNotSet(): void
    {
        // Arrange
        $merchantProductTransfer = (new MerchantProductTransfer())
            ->setIdMerchant(1);

        // Assert
        $this->expectException(RequiredTransferPropertyException::class);

        // Act
        $this->tester->getFacade()->create($merchantProductTransfer);
    }

    public function testIsProductAbstractOwnedByMerchantReturnsTrueIfMerchantOwnsTheProduct(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $productAbstractTransfer = $this->tester->haveProductAbstract();
        $this->createMerchantProduct(
            $merchantTransfer->getIdMerchantOrFail(),
            $productAbstractTransfer->getIdProductAbstractOrFail(),
        );

        // Act
        $isProductAbstractOwnedByMerchant = $this->tester->getFacade()->isProductAbstractOwnedByMerchant(
            $productAbstractTransfer,
            $merchantTransfer,
        );

        // Assert
        $this->assertTrue($isProductAbstractOwnedByMerchant);
    }

    public function testIsProductAbstractOwnedByMerchantReturnsFalseIfMerchantDoesNotOwnTheProduct(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer1 = $this->tester->haveMerchant();
        $merchantTransfer2 = $this->tester->haveMerchant();
        $productAbstractTransfer1 = $this->tester->haveProductAbstract();
        $productAbstractTransfer2 = $this->tester->haveProductAbstract();
        $this->createMerchantProduct(
            $merchantTransfer1->getIdMerchantOrFail(),
            $productAbstractTransfer1->getIdProductAbstractOrFail(),
        );
        $this->createMerchantProduct(
            $merchantTransfer2->getIdMerchantOrFail(),
            $productAbstractTransfer2->getIdProductAbstractOrFail(),
        );

        // Act
        $isProductAbstractOwnedByMerchant = $this->tester->getFacade()->isProductAbstractOwnedByMerchant(
            $productAbstractTransfer2,
            $merchantTransfer1,
        );

        // Assert
        $this->assertFalse($isProductAbstractOwnedByMerchant);
    }

    public function testCheckMerchantProductMerchantActiveAndApprovedSuccess(): void
    {
        // Arrange
        $shoppingListItemTransfer = $this->createShoppingListItem(true, 'approved');

        // Act
        $shoppingListPreAddItemCheckResponseTransfer = $this->tester->getFacade()->checkShoppingListItem($shoppingListItemTransfer);

        // Assert
        $this->assertTrue($shoppingListPreAddItemCheckResponseTransfer->getIsSuccess());
        $this->assertEmpty($shoppingListPreAddItemCheckResponseTransfer->getMessages());
    }

    public function testCheckMerchantProductMerchantInactiveAndApprovedFails(): void
    {
        // Arrange
        $shoppingListItemTransfer = $this->createShoppingListItem(false, 'approved');

        // Act
        $shoppingListPreAddItemCheckResponseTransfer = $this->tester->getFacade()->checkShoppingListItem($shoppingListItemTransfer);

        // Assert
        $this->assertFalse($shoppingListPreAddItemCheckResponseTransfer->getIsSuccess());
        $this->assertCount(1, $shoppingListPreAddItemCheckResponseTransfer->getMessages());
    }

    public function testCheckMerchantProductMerchantActiveAndUnapprovedFails(): void
    {
        // Arrange
        $shoppingListItemTransfer = $this->createShoppingListItem(true, 'declined');

        // Act
        $shoppingListPreAddItemCheckResponseTransfer = $this->tester->getFacade()->checkShoppingListItem($shoppingListItemTransfer);

        // Assert
        $this->assertFalse($shoppingListPreAddItemCheckResponseTransfer->getIsSuccess());
        $this->assertCount(1, $shoppingListPreAddItemCheckResponseTransfer->getMessages());
    }

    public function testCheckMerchantProductMerchantInactiveAndUnapprovedFails(): void
    {
        // Arrange
        $shoppingListItemTransfer = $this->createShoppingListItem(false, 'declined');

        // Act
        $shoppingListPreAddItemCheckResponseTransfer = $this->tester->getFacade()->checkShoppingListItem($shoppingListItemTransfer);

        // Assert
        $this->assertFalse($shoppingListPreAddItemCheckResponseTransfer->getIsSuccess());
        $this->assertCount(2, $shoppingListPreAddItemCheckResponseTransfer->getMessages());
    }

    public function testGetRetrievesMerchantProductsByProductAbstractIds(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();

        $firstProductConcreteTransfer = $this->tester->haveProduct();
        $secondProductConcreteTransfer = $this->tester->haveProduct();
        $thirdProductConcreteTransfer = $this->tester->haveProduct();

        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $firstProductConcreteTransfer->getFkProductAbstract(),
        ]);
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $secondProductConcreteTransfer->getFkProductAbstract(),
        ]);
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $thirdProductConcreteTransfer->getFkProductAbstract(),
        ]);

        $merchantProductCriteriaTransfer = (new MerchantProductCriteriaTransfer())
            ->addIdProductAbstract($firstProductConcreteTransfer->getFkProductAbstract())
            ->addIdProductAbstract($secondProductConcreteTransfer->getFkProductAbstract());

        // Act
        $merchantProductCollectionTransfer = $this->tester->getFacade()->get($merchantProductCriteriaTransfer);

        // Assert
        $this->assertCount(2, $merchantProductCollectionTransfer->getMerchantProducts());
    }

    public function testUpdateMerchantProductAbstractCreatesRelationWhenNoneExistsAndIdMerchantIsSet(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $productAbstractTransfer = $this->tester->haveProductAbstract();

        $merchantProductTransfer = (new MerchantProductTransfer())
            ->setIdProductAbstract($productAbstractTransfer->getIdProductAbstractOrFail())
            ->setIdMerchant($merchantTransfer->getIdMerchantOrFail());

        // Act
        $this->tester->getFacade()->updateMerchantProduct($merchantProductTransfer);

        // Assert
        $result = $this->tester->getFacade()->findMerchantProduct(
            (new MerchantProductCriteriaTransfer())->setIdProductAbstract($productAbstractTransfer->getIdProductAbstractOrFail()),
        );

        $this->assertNotNull($result);
        $this->assertSame($merchantTransfer->getIdMerchantOrFail(), $result->getIdMerchant());
    }

    public function testUpdateMerchantProductAbstractDeletesRelationWhenExistingAndIdMerchantIsNull(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $productAbstractTransfer = $this->tester->haveProductAbstract();
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productAbstractTransfer->getIdProductAbstract(),
        ]);

        $merchantProductTransfer = (new MerchantProductTransfer())
            ->setIdProductAbstract($productAbstractTransfer->getIdProductAbstractOrFail())
            ->setIdMerchant(null);

        // Act
        $this->tester->getFacade()->updateMerchantProduct($merchantProductTransfer);

        // Assert
        $result = $this->tester->getFacade()->findMerchantProduct(
            (new MerchantProductCriteriaTransfer())->setIdProductAbstract($productAbstractTransfer->getIdProductAbstractOrFail()),
        );

        $this->assertNull($result);
    }

    public function testUpdateMerchantProductAbstractUpdatesRelationWhenExistingAndDifferentIdMerchant(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer1 = $this->tester->haveMerchant();
        $merchantTransfer2 = $this->tester->haveMerchant();
        $productAbstractTransfer = $this->tester->haveProductAbstract();
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer1->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productAbstractTransfer->getIdProductAbstract(),
        ]);

        $merchantProductTransfer = (new MerchantProductTransfer())
            ->setIdProductAbstract($productAbstractTransfer->getIdProductAbstractOrFail())
            ->setIdMerchant($merchantTransfer2->getIdMerchantOrFail());

        // Act
        $this->tester->getFacade()->updateMerchantProduct($merchantProductTransfer);

        // Assert
        $result = $this->tester->getFacade()->findMerchantProduct(
            (new MerchantProductCriteriaTransfer())->setIdProductAbstract($productAbstractTransfer->getIdProductAbstractOrFail()),
        );

        $this->assertNotNull($result);
        $this->assertSame($merchantTransfer2->getIdMerchantOrFail(), $result->getIdMerchant());
    }

    public function testUpdateMerchantProductAbstractDoesNothingWhenNoRelationExistsAndIdMerchantIsNull(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $productAbstractTransfer = $this->tester->haveProductAbstract();

        $merchantProductTransfer = (new MerchantProductTransfer())
            ->setIdProductAbstract($productAbstractTransfer->getIdProductAbstractOrFail())
            ->setIdMerchant(null);

        // Act
        $this->tester->getFacade()->updateMerchantProduct($merchantProductTransfer);

        // Assert
        $result = $this->tester->getFacade()->findMerchantProduct(
            (new MerchantProductCriteriaTransfer())->setIdProductAbstract($productAbstractTransfer->getIdProductAbstractOrFail()),
        );

        $this->assertNull($result);
    }

    public function testGivenMerchantProductWhenMerchantChangesThenProductAbstractAndConcretesArePublished(): void
    {
        // Arrange
        $productConcreteTransfer = $this->tester->haveProduct();
        $this->haveMerchantProductForProductAbstract($productConcreteTransfer->getFkProductAbstractOrFail());
        $triggeredEventIds = $this->tester->mockEventFacade();

        // Act
        $this->tester->getFacade()->updateMerchantProduct(
            (new MerchantProductTransfer())
                ->setIdProductAbstract($productConcreteTransfer->getFkProductAbstractOrFail())
                ->setIdMerchant($this->tester->haveMerchant()->getIdMerchantOrFail()),
        );

        // Assert
        $this->assertCount(0, $triggeredEventIds);
        $this->tester->triggerRuntimeEvents();
        $this->assertSame([$productConcreteTransfer->getFkProductAbstractOrFail()], $triggeredEventIds[static::EVENT_PRODUCT_ABSTRACT_PUBLISH]);
        $this->assertSame([$productConcreteTransfer->getIdProductConcreteOrFail()], $triggeredEventIds[static::EVENT_PRODUCT_CONCRETE_PUBLISH]);
    }

    public function testGivenMerchantProductWhenMerchantIsRemovedThenProductAbstractAndConcretesArePublished(): void
    {
        // Arrange
        $productConcreteTransfer = $this->tester->haveProduct();
        $this->haveMerchantProductForProductAbstract($productConcreteTransfer->getFkProductAbstractOrFail());
        $triggeredEventIds = $this->tester->mockEventFacade();

        // Act
        $this->tester->getFacade()->updateMerchantProduct(
            (new MerchantProductTransfer())
                ->setIdProductAbstract($productConcreteTransfer->getFkProductAbstractOrFail())
                ->setIdMerchant(null),
        );

        // Assert
        $this->assertCount(0, $triggeredEventIds);
        $this->tester->triggerRuntimeEvents();
        $this->assertSame([$productConcreteTransfer->getFkProductAbstractOrFail()], $triggeredEventIds[static::EVENT_PRODUCT_ABSTRACT_PUBLISH]);
        $this->assertSame([$productConcreteTransfer->getIdProductConcreteOrFail()], $triggeredEventIds[static::EVENT_PRODUCT_CONCRETE_PUBLISH]);
    }

    public function testGivenMerchantProductWhenMerchantIsUnchangedThenNothingIsPublished(): void
    {
        // Arrange
        $productConcreteTransfer = $this->tester->haveProduct();
        $merchantTransfer = $this->haveMerchantProductForProductAbstract($productConcreteTransfer->getFkProductAbstractOrFail());
        $triggeredEventIds = $this->tester->mockEventFacade();

        // Act
        $this->tester->getFacade()->updateMerchantProduct(
            (new MerchantProductTransfer())
                ->setIdProductAbstract($productConcreteTransfer->getFkProductAbstractOrFail())
                ->setIdMerchant($merchantTransfer->getIdMerchantOrFail()),
        );

        // Assert
        $this->tester->triggerRuntimeEvents();
        $this->assertArrayNotHasKey(static::EVENT_PRODUCT_ABSTRACT_PUBLISH, $triggeredEventIds);
        $this->assertArrayNotHasKey(static::EVENT_PRODUCT_CONCRETE_PUBLISH, $triggeredEventIds);
    }

    /**
     * @dataProvider provideConcreteProductSkuMerchantReferenceMapData
     */
    public function testGetConcreteProductSkuMerchantReferenceMap(
        int $merchantProductCount,
        int $nonMerchantProductCount,
        bool $appendNonExistentSku,
        int $expectedMapSize,
    ): void {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();

        $merchantLinkedProducts = [];

        for ($i = 0; $i < $merchantProductCount; $i++) {
            $product = $this->tester->haveProduct();
            $this->tester->haveMerchantProduct([
                MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
                MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $product->getFkProductAbstract(),
            ]);
            $merchantLinkedProducts[] = $product;
        }

        $nonMerchantProducts = [];

        for ($i = 0; $i < $nonMerchantProductCount; $i++) {
            $nonMerchantProducts[] = $this->tester->haveProduct();
        }

        $skusToQuery = array_merge(
            array_map(static fn ($product) => $product->getSku(), $merchantLinkedProducts),
            array_map(static fn ($product) => $product->getSku(), $nonMerchantProducts),
        );

        if ($appendNonExistentSku) {
            $skusToQuery[] = 'non-existent-sku';
        }

        // Act
        $result = $this->tester->getFacade()->getConcreteProductSkuMerchantReferenceMap($skusToQuery);

        // Assert
        $this->assertCount($expectedMapSize, $result);

        foreach ($merchantLinkedProducts as $product) {
            $this->assertArrayHasKey($product->getSku(), $result);
            $this->assertSame($merchantTransfer->getMerchantReference(), $result[$product->getSku()]);
        }

        foreach ($nonMerchantProducts as $product) {
            $this->assertArrayNotHasKey($product->getSku(), $result);
        }
    }

    /**
     * @return array<string, array<mixed>>
     */
    public function provideConcreteProductSkuMerchantReferenceMapData(): array
    {
        return [
            'empty input returns empty map' => [0, 0, false, 0],
            'single merchant-linked sku returns one entry' => [1, 0, false, 1],
            'multiple merchant-linked skus return all entries' => [3, 0, false, 3],
            'non-existent sku is omitted from result' => [0, 0, true, 0],
            'non-merchant-linked skus are omitted from result' => [0, 2, false, 0],
            'mixed input returns only merchant-linked entries' => [2, 1, true, 2],
        ];
    }

    protected function createMerchantProduct(int $idMerchant, int $idProductAbstract): MerchantProductTransfer
    {
        return $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $idMerchant,
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $idProductAbstract,
        ]);
    }

    protected function createShoppingListItem(bool $isActiveStatus, string $merchantStatus): ShoppingListItemTransfer
    {
        $merchantTransfer = $this->tester->haveMerchant([
            MerchantTransfer::IS_ACTIVE => $isActiveStatus,
            MerchantTransfer::STATUS => $merchantStatus,
        ]);

        return (new ShoppingListItemTransfer())
            ->setMerchantReference($merchantTransfer->getMerchantReference());
    }

    public function testUpdateMerchantProductCreatesRelationWhenNoneExists(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $productAbstractTransfer = $this->tester->haveProductAbstract();

        $merchantProductTransfer = (new MerchantProductTransfer())
            ->setIdMerchant($merchantTransfer->getIdMerchant())
            ->setIdProductAbstract($productAbstractTransfer->getIdProductAbstract());

        // Act
        $this->tester->getFacade()->updateMerchantProduct($merchantProductTransfer);

        // Assert
        $storedRelation = $this->tester->findMerchantProduct(
            (new MerchantProductCriteriaTransfer())->setIdProductAbstract($productAbstractTransfer->getIdProductAbstract()),
        );
        $this->assertNotNull($storedRelation);
        $this->assertSame($merchantTransfer->getIdMerchant(), $storedRelation->getIdMerchant());
    }

    public function testUpdateMerchantProductDeletesRelationWhenIdMerchantIsNull(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $productAbstractTransfer = $this->tester->haveProductAbstract();
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productAbstractTransfer->getIdProductAbstract(),
        ]);

        $merchantProductTransfer = (new MerchantProductTransfer())
            ->setIdProductAbstract($productAbstractTransfer->getIdProductAbstract());

        // Act
        $this->tester->getFacade()->updateMerchantProduct($merchantProductTransfer);

        // Assert
        $storedRelation = $this->tester->findMerchantProduct(
            (new MerchantProductCriteriaTransfer())->setIdProductAbstract($productAbstractTransfer->getIdProductAbstract()),
        );
        $this->assertNull($storedRelation);
    }

    public function testUpdateMerchantProductReplacesRelationWhenDifferentMerchantAssigned(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $originalMerchantTransfer = $this->tester->haveMerchant();
        $newMerchantTransfer = $this->tester->haveMerchant();
        $productAbstractTransfer = $this->tester->haveProductAbstract();
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $originalMerchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productAbstractTransfer->getIdProductAbstract(),
        ]);

        $merchantProductTransfer = (new MerchantProductTransfer())
            ->setIdMerchant($newMerchantTransfer->getIdMerchant())
            ->setIdProductAbstract($productAbstractTransfer->getIdProductAbstract());

        // Act
        $this->tester->getFacade()->updateMerchantProduct($merchantProductTransfer);

        // Assert
        $storedRelation = $this->tester->findMerchantProduct(
            (new MerchantProductCriteriaTransfer())->setIdProductAbstract($productAbstractTransfer->getIdProductAbstract()),
        );
        $this->assertNotNull($storedRelation);
        $this->assertSame($newMerchantTransfer->getIdMerchant(), $storedRelation->getIdMerchant());
    }

    public function testUpdateMerchantProductDoesNothingWhenSameMerchantAlreadyAssigned(): void
    {
        // Arrange
        $this->tester->ensureMerchantProductAbstractTableIsEmpty();
        $merchantTransfer = $this->tester->haveMerchant();
        $productAbstractTransfer = $this->tester->haveProductAbstract();
        $existingRelation = $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $productAbstractTransfer->getIdProductAbstract(),
        ]);

        $merchantProductTransfer = (new MerchantProductTransfer())
            ->setIdMerchant($merchantTransfer->getIdMerchant())
            ->setIdProductAbstract($productAbstractTransfer->getIdProductAbstract());

        // Act
        $this->tester->getFacade()->updateMerchantProduct($merchantProductTransfer);

        // Assert
        $storedRelation = $this->tester->findMerchantProduct(
            (new MerchantProductCriteriaTransfer())->setIdProductAbstract($productAbstractTransfer->getIdProductAbstract()),
        );
        $this->assertNotNull($storedRelation);
        $this->assertSame($existingRelation->getIdMerchantProductAbstract(), $storedRelation->getIdMerchantProductAbstract());
    }

    protected function haveMerchantProductForProductAbstract(int $idProductAbstract): MerchantTransfer
    {
        $merchantTransfer = $this->tester->haveMerchant();
        $this->tester->haveMerchantProduct([
            MerchantProductTransfer::ID_MERCHANT => $merchantTransfer->getIdMerchant(),
            MerchantProductTransfer::ID_PRODUCT_ABSTRACT => $idProductAbstract,
        ]);

        return $merchantTransfer;
    }
}
