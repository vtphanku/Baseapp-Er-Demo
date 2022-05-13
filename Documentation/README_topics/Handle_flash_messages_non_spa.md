------------------------------------------------------------
How to handle flash messages for non-SPA in CIDSAF
------------------------------------------------------------

###### DV: @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]
#### @see app\Helpers\flash_message_helper.php


Examples
-------------

## Displaying success messages

#### Displaying a single success flash message
```php
// Fetching the session manager.
$session = session();
// Loading the flash message helper.
helper('flash_message_helper');
// Setting a flash message.
set_flash_message('Congrats! Your success flash message will display on the next render.');
```

#### Displaying a multiple success flash message
```php
// Fetching the session manager.
$session = session();
// Loading the flash message helper.
helper('flash_message_helper');
// Setting a flash message.
set_flash_message([
    'Congrats! Your success flash message will display on the next render.',
    'This is the second flash message.'
]);
```

#### Displaying a success flash message with a custom title.
```php
// Fetching the session manager.
$session = session();
// Loading the flash message helper.
helper('flash_message_helper');
// Setting a flash message.
set_flash_message('Congrats! Your success flash message will display on the next render.', 'success', 'Custom Title');
```

## Displaying error messages

#### Displaying a single error flash message
```php
// Fetching the session manager.
$session = session();
// Loading the flash message helper.
helper('flash_message_helper');
// Setting a flash message.
set_flash_message('This is the error message.', 'danger');
```

#### Displaying a multiple errors flash messages
```php
// Fetching the session manager.
$session = session();
// Loading the flash message helper.
helper('flash_message_helper');
// Setting a flash message.
set_flash_message([
    'This is the error message.',
    'This is the second error message.'
], 'danger');
```

#### Displaying an error flash message with a custom title.
```php
// Fetching the session manager.
$session = session();
// Loading the flash message helper.
helper('flash_message_helper');
// Setting a flash message.
set_flash_message('This is the error message.', 'danger', 'Custom error title');
```

[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[Joseph Pahl]: <phanku@vt.edu>
[Erik Wernecke]: <merk@vt.edu>
[Git]: <https://git-scm.com/>
[PHP]: <http://php.net/>
[CodeIgniter]: <https://codeigniter.com/>