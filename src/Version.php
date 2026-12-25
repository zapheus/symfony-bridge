<?php

namespace Zapheus\Bridge\Symfony;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Version
{
    /**
     * Returns true if the installed Symfony version is 4.0 or higher.
     *
     * @return boolean
     */
    public static function isVersion2()
    {
        $class = 'Symfony\Component\HttpKernel\Kernel';

        $method = new \ReflectionMethod($class, '__construct');

        $params = $method->getParameters();

        $param = $params[0];

        $exists = method_exists($param, 'hasType');

        return $exists && $param->hasType();
    }

    /**
     * Registers the specified class based from the installed Symfony version.
     *
     * @param string      $name
     * @param string|null $namespace
     *
     * @return void
     */
    public static function register($name, $namespace = null)
    {
        $ns = $namespace === null ? __NAMESPACE__ : $namespace;

        $num = static::isVersion2() ? '\V2' : '\V1';

        $alias = $ns . '\Base' . $name;

        if (! class_exists($alias, false))
        {
            $orig = $ns . $num . '\\' . $name;

            class_alias($orig, $alias);
        }
    }
}
