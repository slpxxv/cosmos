# E-mails and Password Reset

```php
// etc/emails.php
return ['order_placed' => [
    'label' => 'Order placed', 'subject' => 'We got your order',
    'template' => 'Acme_Shop::email/order-placed',          // view/base/templates/email/order-placed.blade.php
    'variables' => ['name', 'order_url'], 'required' => ['order_url'],
]];
```

```php
$sender->send('order_placed', $email, ['name' => $name, 'order_url' => $url]);   // Cosmos\Email\Application\Service\EmailSender
```

A frontend theme overrides the template with `themes/frontend/<V>/<theme>/<Vendor_Module>/templates/email/<name>.blade.php` (wrapper: `Cosmos_Email/templates/email/layout.blade.php`). In the admin panel (*System → Configuration → E-mail templates*) you can replace the content with plain text using `{{ name }}` – it is not executed as a template – and send yourself a test.

Password reset: the "Forgot password?" button on the admin login page (customers: the `cosmos-customer` package); the link is valid for 60 minutes and works once. **Set `APP_URL` and `MAIL_*`** – links are built from `APP_URL`, and the default `MAIL_MAILER=log` only writes messages to the log.
