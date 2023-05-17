<?php
/**
 * Validation
 */

namespace Config;

use App\Libraries\SAITValidationRules;
use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\StrictRules\CreditCardRules;
use CodeIgniter\Validation\StrictRules\FileRules;
use CodeIgniter\Validation\StrictRules\FormatRules;
use CodeIgniter\Validation\StrictRules\Rules;

class Validation extends BaseConfig
{
    // --------------------------------------------------------------------
    // Setup
    // --------------------------------------------------------------------

    /**
     * Stores the classes that contain the
     * rules that are available.
     *
     * @var string[]
     */
    public array $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
        SAITValidationRules::class
    ];

    /**
     * Specifies the views that are used to display the
     * errors.
     *
     * @var array<string, string>
     */
    public array $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    // --------------------------------------------------------------------
    // Rules
    // --------------------------------------------------------------------


    public array $uploads = [
        'username' => 'required|isValidPid',
        'password' => 'required',
        'pass_confirm' => 'required|matches[password]',
        'email' => 'required|valid_email',
    ];

    //You can specify the group to use when you call the run() method:
    //$validation->run($data, 'signup');
    //$validation->withRequest($this->request)->run($data, 'signup');

    //You can also store custom error messages in this configuration file by naming the property the same as the group,
    //and appended with _errors. These will automatically be used for any errors when this group is used:
    public array $signup_errors = [
        'username' => [
            'required' => 'You must choose a username.',
        ],
        'email' => [
            'valid_email' => 'Please check the Email field. It does not appear to be valid.',
        ],
    ];

    //Or pass all settings in an array:
//    public $signup = [
//        'username' => [
//            'rules'  => 'required',
//            'errors' => [
//                'required' => 'You must choose a Username.',
//            ],
//        ],
//        'email'    => [
//            'rules'  => 'required|valid_email',
//            'errors' => [
//                'valid_email' => 'Please check the Email field. It does not appear to be valid.',
//            ],
//        ],
//    ];

    //To use translated strings from language files, we can simply use the dot syntax. Let’s say we have a file with
    //translations located here: app/Languages/en/Rules.php. We can simply use the language lines defined in this file,
    //like this:
//    $validation->setRules([
//        'username' => [
//            'label'  => 'Rules.username',
//            'rules'  => 'required|is_unique[users.username]',
//            'errors' => [
//            'required' => 'Rules.username.required',
//        ],
//        ],
//        'password' => [
//            'label'  => 'Rules.password',
//            'rules'  => 'required|min_length[10]',
//            'errors' => [
//            'min_length' => 'Rules.password.min_length',
//        ],
//    ],
//    ]
//    );
}
