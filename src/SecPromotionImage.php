<?php declare(strict_types=1);

namespace Sec\PromotionImage;

use Sec\PromotionImage\Service\CustomFieldInstaller;
use Shopware\Core\Kernel;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\Framework\Plugin\Context\UpdateContext;

class SecPromotionImage extends Plugin
{
    public const CUSTOM_FIELD_NAME = 'sec_promotion_image';
    public const CUSTOM_FIELD_SET_NAME = 'sec_promotion_image_set';
    public const LINE_ITEM_PAYLOAD_KEY = 'secPromotionImageMediaId';

    public function install(InstallContext $installContext): void
    {
        $this->createCustomFieldInstaller()->install($installContext->getContext());
    }

    public function update(UpdateContext $updateContext): void
    {
        $this->createCustomFieldInstaller()->install($updateContext->getContext());
    }

    public function uninstall(UninstallContext $uninstallContext): void
    {
        if ($uninstallContext->keepUserData()) {
            return;
        }

        $this->createCustomFieldInstaller()->uninstall($uninstallContext->getContext());
    }

    private function createCustomFieldInstaller(): CustomFieldInstaller
    {
        return new CustomFieldInstaller(
            $this->container->get('custom_field_set.repository'),
            Kernel::getConnection()
        );
    }
}
