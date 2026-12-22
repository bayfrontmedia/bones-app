# Configuration

The configuration files are located at `/config`.

- [App](#app)

## App

The `app.php` file includes [configuration required by Bones](https://github.com/bayfrontmedia/bones/blob/master/docs/usage/config.md),
and its optional values. These are set to their default value, except for `hide_exception_messages`, which is `true`.

In addition, this file also contains the following keys:

```php
[
    'version' => '1.0.0' // Current app version (string)
]
```