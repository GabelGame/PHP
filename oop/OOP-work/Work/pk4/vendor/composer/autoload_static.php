<?php



namespace Composer\Autoload;

class ComposerStaticInit3cd3454817ffaaa90fa0e548aa9bbf88
{
    public static $prefixLengthsPsr4 = array (
        'A' =>
        array (
            'App\\' => 4,
        ),
    );

    public static $prefixDirsPsr4 = array (
        'App\\' =>
        array (
            0 => __DIR__ . '/../..' . '/src/App',
        ),
    );

    public static $classMap = array (
        'Composer\\InstalledVersions' => __DIR__ . '/..' . '/composer/InstalledVersions.php',
    );

    public static function getInitializer(ClassLoader $loader)
    {
        return \Closure::bind(function () use ($loader) {
            $loader->prefixLengthsPsr4 = ComposerStaticInit3cd3454817ffaaa90fa0e548aa9bbf88::$prefixLengthsPsr4;
            $loader->prefixDirsPsr4 = ComposerStaticInit3cd3454817ffaaa90fa0e548aa9bbf88::$prefixDirsPsr4;
            $loader->classMap = ComposerStaticInit3cd3454817ffaaa90fa0e548aa9bbf88::$classMap;

        }, null, ClassLoader::class);
    }
}
