<?php

namespace Zapheus\Bridge\Symfony\Fixture\Bundles\V2;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class SlytherinRoleBundle extends Bundle
{
    /**
     * Builds the bundle.
     *
     * @param \Symfony\Component\DependencyInjection\ContainerBuilder $container
     *
     * @return void
     */
    public function build(ContainerBuilder $container): void
    {
        $role = 'Zapheus\Bridge\Symfony\Fixture\Controllers\RoleController';

        $container->register('role', $role);
    }
}
