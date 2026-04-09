<?php

/**
 * EXIT EARLY: This file is for IDE indexing purposes ONLY.
 * It provides stubs for external dependencies when the IDE fails to index the vendor folder.
 */
if (false) {
    namespace Illuminate\Support\ {
        abstract class ServiceProvider {
            /** @var \Illuminate\Foundation\Application */
            protected $app;
            public function register() {}
            public function boot() {}
            public function publishes(array $paths, $groups = null) {}
        }
    }

    namespace Illuminate\Support\Facades {
        abstract class Facade {
            public static function getFacadeAccessor() {}
        }
    }
}
