<?php



class ComposerAutoloaderInit3cd3454817ffaaa90fa0e548aa9bbf88
{
    private static $loader;

    public static function loadClassLoader($class)
    {
        if ('Composer\Autoload\ClassLoader' === $class) {
            require __DIR__ . '/ClassLoader.php';
        }
    }

    


    public static function getLoader()
    {
        if (null !== self::$loader) {
            return self::$loader;
        }

        spl_autoload_register(array('ComposerAutoloaderInit3cd3454817ffaaa90fa0e548aa9bbf88', 'loadClassLoader'), true, true);
        self::$loader = $loader = new \Composer\Autoload\ClassLoader(\dirname(__DIR__));
        spl_autoload_unregister(array('ComposerAutoloaderInit3cd3454817ffaaa90fa0e548aa9bbf88', 'loadClassLoader'));

        require __DIR__ . '/autoload_static.php';
        call_user_func(\Composer\Autoload\ComposerStaticInit3cd3454817ffaaa90fa0e548aa9bbf88::getInitializer($loader));

        $loader->register(true);

        return $loader;
    }
}
