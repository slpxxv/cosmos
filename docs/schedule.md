# Scheduled Tasks

```php
// etc/schedule.php
return ['Acme_Blog::publish' => ['command' => 'blog:publish', 'cron' => '*/5 * * * *']];
```

The server needs one cron entry: `* * * * * php artisan schedule:run`; list the tasks with `php artisan schedule:list`. A run is skipped while the previous one is still in progress. A project changes the time or disables a task in `config/cosmos.php`: `'schedule' => ['Acme_Blog::publish' => false]`.
