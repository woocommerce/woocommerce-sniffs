<?php

namespace WooCommerce\Sniffs\Functions;

use PHP_CodeSniffer\Util\Tokens;
use PHPCSUtils\Utils\Namespaces;
use PHPCSUtils\Utils\UseStatements;
use WordPressCS\WordPress\AbstractFunctionRestrictionsSniff;

/**
 * Encourage use of the WooCommerce cookie wrapper.
 */
class SetCookieSniff extends AbstractFunctionRestrictionsSniff
{
    public function getGroups()
    {
        return array(
            'NativeCookie' => array(
                'type'      => 'warning',
                'message'   => 'Consider using wc_setcookie() instead of setcookie() to centralize cookie handling.',
                'functions' => array( 'setcookie' ),
            ),
        );
    }

    // phpcs:ignore PSR1.Methods.CamelCapsMethodName.NotCamelCaps -- Overrides the WPCS method.
    public function is_targetted_token($stackPtr)
    {
        if (strcasecmp($this->phpcsFile->getTokens()[$stackPtr]['content'], 'setcookie') !== 0
            || !parent::is_targetted_token($stackPtr)
        ) {
            return false;
        }

        $file = $this->phpcsFile;
        $next = $file->findNext(Tokens::$emptyTokens, $stackPtr + 1, null, true);
        if ($next === false || $file->getTokens()[$next]['code'] !== T_OPEN_PARENTHESIS) {
            return false;
        }

        // An imported function can shadow setcookie(), but never \setcookie().
        $previous = $file->findPrevious(Tokens::$emptyTokens, $stackPtr - 1, null, true);
        if ($previous !== false && $file->getTokens()[$previous]['code'] !== T_NS_SEPARATOR) {
            $start = Namespaces::findNamespacePtr($file, $stackPtr) ?: 0;
            $use = $file->findPrevious(T_USE, $stackPtr - 1, $start);
            while ($use !== false) {
                if (UseStatements::isImportUse($file, $use)) {
                    $imports = UseStatements::splitImportUseStatement($file, $use);
                    foreach ($imports['function'] as $alias => $target) {
                        if (strcasecmp($alias, 'setcookie') === 0 && strcasecmp($target, 'setcookie') !== 0) {
                            return false;
                        }
                    }
                }
                $use = $file->findPrevious(T_USE, $use - 1, $start);
            }
        }

        // The global WooCommerce wrapper must call the native function itself.
        $function = $this->phpcsFile->getCondition($stackPtr, T_FUNCTION, false);
        return $function === false
            || strcasecmp($this->phpcsFile->getDeclarationName($function), 'wc_setcookie') !== 0
            || $this->phpcsFile->hasCondition($function, Tokens::$ooScopeTokens)
            || Namespaces::determineNamespace($this->phpcsFile, $function) !== '';
    }
}
