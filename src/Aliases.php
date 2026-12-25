<?php

/**
 * This file is only to be used for "PHPstan".
 * For its autoloading, kindly see "Version".
 */

// @codeCoverageIgnoreStart
use Zapheus\Bridge\Symfony\Version;

$number = Version::isVersion2() ? '\V2' : '\V1';

// Aliases for the bundle fixtures for unit tests ---
$ns = 'Zapheus\Bridge\Symfony\Fixture\Bundles';

$orig = $ns . $number . '\SlytherinAuthBundle';
class_alias($orig, $ns . '\BaseSlytherinAuthBundle');

$orig = $ns . $number . '\SlytherinRoleBundle';
class_alias($orig, $ns . '\BaseSlytherinRoleBundle');
// --------------------------------------------------

// Alias for the Symfony kernel ---------------
$ns = 'Zapheus\Bridge\Symfony';

$orig = $ns . $number . '\ZapheusKernel';
class_alias($orig, $ns . '\BaseZapheusKernel');
// --------------------------------------------
// @codeCoverageIgnoreEnd
