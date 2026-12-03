<?php

declare(strict_types=1);

if (! defined('ARRAY_A')) {
    define('ARRAY_A', 'ARRAY_A');
}

if (! defined('OBJECT')) {
    define('OBJECT', 'OBJECT');
}

if (! class_exists('wpdb')) {
    /**
     * Minimal recording stand-in for the WordPress database handle.
     *
     * Its prepare() mirrors the real placeholder substitution closely enough
     * that tests can assert on the final statement text.
     */
    class wpdb
    {
        public string $prefix = 'wp_';

        public int $insert_id = 0;

        /** @var array<int, array{0: string, 1: array}> */
        public array $prepared = [];

        /** @var array<int, array{0: string, 1: string}> */
        public array $executed = [];

        public array $results = [];

        public $var = null;

        public array $col = [];

        public $query_return = 1;

        public $insert_return = 1;

        public function prepare($query, ...$args)
        {
            if (1 === count($args) && is_array($args[0])) {
                $args = $args[0];
            }

            $this->prepared[] = [$query, $args];
            $index = 0;

            return preg_replace_callback(
                '/%[dfs]/',
                static function (array $matches) use (&$index, $args): string {
                    $value = $args[$index] ?? null;
                    $index++;

                    return match ($matches[0]) {
                        '%d' => (string) (int) $value,
                        '%f' => (string) (float) $value,
                        default => "'" . str_replace("'", "\\'", (string) $value) . "'",
                    };
                },
                $query,
            );
        }

        public function get_results($query, $output = null)
        {
            $this->executed[] = ['get_results', $query];

            return $this->results;
        }

        public function get_var($query)
        {
            $this->executed[] = ['get_var', $query];

            return $this->var;
        }

        public function get_col($query)
        {
            $this->executed[] = ['get_col', $query];

            return $this->col;
        }

        public function query($query)
        {
            $this->executed[] = ['query', $query];

            return $this->query_return;
        }

        public function insert($table, $data, $format = null)
        {
            $this->executed[] = ['insert', $table];
            $this->inserted = [$table, $data, $format];

            return $this->insert_return;
        }

        public array $inserted = [];
    }
}
