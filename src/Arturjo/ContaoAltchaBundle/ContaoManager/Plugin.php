<?php
namespace Arturjo\ContaoAltchaBundle\ContaoManager;
use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;

class Plugin implements BundlePluginInterface
{
    public function getBundles(\Contao\ManagerPlugin\Bundle\BundlePluginCollection $collection)
    {
        $collection->addBundle(
            BundleConfig::create('Arturjo\\ContaoAltchaBundle\\ArturjoContaoAltchaBundle')
                ->setLoadAfter([ContaoCoreBundle::class])
        );
    }
}