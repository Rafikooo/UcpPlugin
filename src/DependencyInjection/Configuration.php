<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    /**
     * @psalm-suppress UnusedVariable
     */
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('sylius_ucp');
        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
                ->scalarNode('default_channel_code')
                    ->defaultValue('FASHION_WEB')
                    ->cannotBeEmpty()
                ->end()
                ->scalarNode('default_locale_code')
                    ->defaultValue('en_US')
                    ->cannotBeEmpty()
                ->end()
                ->scalarNode('platform_profile_url')
                    ->defaultValue('')
                    ->info('URL to the platform profile for MCP binding. Leave empty if not using MCP.')
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
