<?php declare(strict_types=1);

namespace Sec\PromotionImage\Service;

use Doctrine\DBAL\Connection;
use Sec\PromotionImage\SecPromotionImage;
use Shopware\Core\Checkout\Promotion\PromotionDefinition;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Core\System\CustomField\CustomFieldTypes;

class CustomFieldInstaller
{
    public function __construct(
        private readonly EntityRepository $customFieldSetRepository,
        private readonly Connection $connection
    ) {
    }

    public function install(Context $context): void
    {
        $this->removeCustomFieldSet($context);

        $this->customFieldSetRepository->create([
            [
                'name' => SecPromotionImage::CUSTOM_FIELD_SET_NAME,
                'global' => true,
                'config' => [
                    'label' => [
                        'de-DE' => 'Aktionsbild',
                        'en-GB' => 'Promotion Image',
                    ],
                ],
                'relations' => [
                    [
                        'entityName' => PromotionDefinition::ENTITY_NAME,
                    ],
                ],
                'customFields' => [
                    [
                        'name' => SecPromotionImage::CUSTOM_FIELD_NAME,
                        'type' => CustomFieldTypes::MEDIA,
                        'config' => [
                            'componentName' => 'sw-media-field',
                            'customFieldPosition' => 1,
                            'customFieldType' => CustomFieldTypes::MEDIA,
                            'label' => [
                                'de-DE' => 'Bild für Aktion',
                                'en-GB' => 'Promotion Image',
                            ],
                        ],
                    ],
                ],
            ],
        ], $context);
    }

    public function uninstall(Context $context): void
    {
        $this->connection->executeStatement(
            <<<'SQL'
UPDATE `promotion_translation`
SET `custom_fields` = JSON_REMOVE(`custom_fields`, '$.sec_promotion_image')
WHERE `custom_fields` IS NOT NULL
SQL
        );

        $this->removeCustomFieldSet($context);
    }

    private function removeCustomFieldSet(Context $context): void
    {
        $criteria = (new Criteria())
            ->addFilter(new EqualsFilter('name', SecPromotionImage::CUSTOM_FIELD_SET_NAME));

        $customFieldSetId = $this->customFieldSetRepository
            ->searchIds($criteria, $context)
            ->firstId();

        if ($customFieldSetId === null) {
            return;
        }

        $this->customFieldSetRepository->delete([
            [
                'id' => $customFieldSetId,
            ],
        ], $context);
    }
}
