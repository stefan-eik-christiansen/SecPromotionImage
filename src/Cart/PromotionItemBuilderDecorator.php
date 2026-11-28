<?php declare(strict_types=1);

namespace Sec\PromotionImage\Cart;

use Sec\PromotionImage\SecPromotionImage;
use Shopware\Core\Checkout\Cart\LineItem\LineItem;
use Shopware\Core\Checkout\Cart\Price\Struct\CalculatedPrice;
use Shopware\Core\Checkout\Cart\Price\Struct\QuantityPriceDefinition;
use Shopware\Core\Checkout\Promotion\Aggregate\PromotionDiscount\PromotionDiscountEntity;
use Shopware\Core\Checkout\Promotion\Cart\PromotionItemBuilder;
use Shopware\Core\Checkout\Promotion\PromotionEntity;
use Shopware\Core\Content\Media\MediaEntity;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\Uuid\Uuid;

final class PromotionItemBuilderDecorator extends PromotionItemBuilder
{
    /**
     * @var array<string, MediaEntity|null>
     */
    private array $mediaCache = [];

    public function __construct(
        private readonly PromotionItemBuilder $inner,
        private readonly EntityRepository $mediaRepository
    ) {
    }

    public function buildDiscountLineItem(
        string $code,
        PromotionEntity $promotion,
        PromotionDiscountEntity $discount,
        string $currencyId,
        float $currencyFactor = 1.0
    ): LineItem {
        $lineItem = $this->inner->buildDiscountLineItem(
            $code,
            $promotion,
            $discount,
            $currencyId,
            $currencyFactor
        );

        $this->applyPromotionImage($lineItem, $promotion);

        return $lineItem;
    }

    public function buildDeliveryPlaceholderLineItem(
        LineItem $discount,
        QuantityPriceDefinition $priceDefinition,
        CalculatedPrice $price
    ): LineItem {
        $lineItem = $this->inner->buildDeliveryPlaceholderLineItem(
            $discount,
            $priceDefinition,
            $price
        );

        if ($discount->getCover() !== null) {
            $lineItem->setCover($discount->getCover());
        }

        return $lineItem;
    }

    private function applyPromotionImage(LineItem $lineItem, PromotionEntity $promotion): void
    {
        $mediaId = $promotion->getTranslatedCustomFieldsValue(SecPromotionImage::CUSTOM_FIELD_NAME);

        if (!\is_string($mediaId) || !Uuid::isValid($mediaId)) {
            $mediaId = $promotion->getCustomFieldsValue(SecPromotionImage::CUSTOM_FIELD_NAME);
        }

        if (!\is_string($mediaId) || !Uuid::isValid($mediaId)) {
            return;
        }

        $lineItem->setPayloadValue(SecPromotionImage::LINE_ITEM_PAYLOAD_KEY, $mediaId);

        $media = $this->loadMedia($mediaId);
        if ($media === null) {
            return;
        }

        $lineItem->setCover($media);
    }

    private function loadMedia(string $mediaId): ?MediaEntity
    {
        if (\array_key_exists($mediaId, $this->mediaCache)) {
            return $this->mediaCache[$mediaId];
        }

        $media = $this->mediaRepository
            ->search(new Criteria([$mediaId]), Context::createDefaultContext())
            ->getEntities()
            ->get($mediaId);

        $this->mediaCache[$mediaId] = $media instanceof MediaEntity ? $media : null;

        return $this->mediaCache[$mediaId];
    }
}
