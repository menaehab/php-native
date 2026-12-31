<?php

if (!function_exists('view')) {
    function view(string $path): void
    {
        global $validations;
        $filePath = config('view.path') . '/' . str_replace('.', '/', $path) . '.php';

        if (file_exists($filePath)) {
            view_engine($filePath);
        }
    }
}

if (!function_exists('view_engine')) {
    function view_engine(string $view) {
        $file = file_get_contents($view);
        if ($file) {
            $file = str_replace('{{', '<?php echo ', $file);
            $file = str_replace('}}', ' ?>', $file);
            $file = str_replace('@php', '<?php', $file);
            $file = str_replace('@endphp', '?>', $file);
            $file = preg_replace('/@if\s*\((.*?)\)\s*:/s', '<?php if ($1): ?>', $file);
            $file = preg_replace('/@if\s*\((.*?)\)/s', '<?php if ($1): ?>', $file);
            $file = str_replace('@endif', '<?php endif; ?>', $file);
            $file = preg_replace('/@foreach\s*\(\s*(.*?)\s+as\s+(\$?\w+)\s*\)\s*:/s','<?php foreach ($1 as $2): ?>',$file);
            $file = str_replace('@endforeach', '<?php endforeach; ?>', $file);
            $file_path = explode('/', $view);
            $file_name = end($file_path);
            file_put_contents(base_path('storage/views/' . $file_name), $file);
        }
        include base_path('storage/views/' . $file_name);
    }
}