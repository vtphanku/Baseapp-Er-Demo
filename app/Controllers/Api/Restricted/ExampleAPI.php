<?php
/**
 * Example API
 * @copyright Virginia Tech, All Rights Reserved.
 * @noinspection PhpUnused
 * @noinspection PhpMissingFieldTypeInspection
 * @noinspection DuplicatedCode
 * @noinspection PhpMultipleClassDeclarationsInspection
 */

namespace App\Controllers\Api\Restricted;

use App\Controllers\Abstracted\SAITRestController;
use App\Entities\ExampleEntity;
use App\Models\ExampleModel;
use App\Traits\LogTrait;
use CodeIgniter\Format\JSONFormatter;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use mysqli_sql_exception;
use Psr\Log\LoggerInterface;
use ReflectionException;

/**
 * Provides an starter API controller.
 * @version 2.3.1_621_d790be6_2025-08-19_16:40:29
 * @package App\Controllers\Api\Restricted
 * @copyright Virginia Tech, All Rights Reserved.
 */
class ExampleAPI extends SAITRestController
{
    // Using the log trait.
    use LogTrait;

    /**
     * Determines what the allowed response formats can be used in this endpoint.
     * @var string[] The allowed response formats.
     */
    public array $supportedResponseFormats = [
        'application/json',
    ];

    /**
     * Determines what formatters are allowed to be used by content negotiation.
     * @var string[] The list of allowed formatters.
     */
    public array $formatters = [
        'application/json' => JSONFormatter::class,
    ];

    /**
     * Sets the allowed methods for this API endpoint.
     * @var array The allowed methods.
     */
    protected $methodsAllowed = [
        // Options
        HTTP_METHOD_OPTIONS,
        // Create
        HTTP_METHOD_POST,
        // Read
        HTTP_METHOD_GET,
        // Update
        HTTP_METHOD_PUT,
        // Delete
        HTTP_METHOD_DELETE
    ];

    /**
     * The currentUser object.
     * @var mixed|null
     */
    private mixed $currentUser;
    /**
     * Controller Initializer
     * @param  RequestInterface  $request  The request object.
     * @param  ResponseInterface  $response  The response object.
     * @param  LoggerInterface  $logger  The application logger.
     * @return void
     * @noinspection PhpMultipleClassDeclarationsInspection
     */
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        // Calling parent init.
        parent::initController($request, $response, $logger);
        // Checking to see if the current user object is in the request object.
        // Default to the global function for fetching the current user object from the session if
        // the current user object does not exist in the request object.
        // This has been done to prepare for PHP 8.4+ when the language prevents dynamic properties to be added
        // to an instantiated object.
        $this->currentUser = $this->request->currentUser ?? getCurrentUser();
    } // End initController

    /**
     * Handles API requests for the options of this endpoint.
     * @return ResponseInterface The response.
     */
    protected function _options(): ResponseInterface
    {
        $this->response->setHeader('Allow', implode(',', $this->methodsAllowed));
        return $this->respondNoContent();
    } // End _create

    /**
     * Handles API requests to create a new resource in this endpoint.
     * @return ResponseInterface The response.
     * @throws ReflectionException
     */
    protected function _create(): ResponseInterface
    {
        // Announcing the method called.
        $this->logMessage("Create method called.");

        // Fetching and translating the payload.
        $payload = $this->_readJSONPayload(self::JSON_PAYLOAD_RETURN_ARRAY);

        // Announcing the payload content.
        $this->logMessage("Request payload. Payload: ".print_r($payload, true));

        if (empty($payload)) {
            $this->logMessage("No payload provided.", LOG_LEVEL_NOTICE);
            return $this->failValidationErrors("No payload");
        }

//        // User permission checks need to be done before performing any action on any data.
//        /** @noinspection PhpUndefinedFieldInspection */
//        if (!$this->currentUser->hasPermission('some.permission')) {
//            $this->logAccessDenied($this->request);
//            return $this->failForbidden();
//        }

        $this->logAccessGranted($this->request);

        $entity = new ExampleEntity();
        $entity->fill($payload);
        /** @noinspection PhpUndefinedFieldInspection */
        $entity->created_by = $this->currentUser->pid;

        $model = new ExampleModel();

        // Setting try catch for any database exceptions thrown.
        try {
            // Attempting to save the data to the database.
            if (!$model->insert($entity)) {
                // Fetching the errors from the user model.
                $errors = $model->errors();
                // Logging the error message.
                $this->logMessage(
                    "A database error occurred while saving the entity."
                    ." Errors: ".print_r($errors, true)
                    ." Entity: ".print_r($entity, true),
                    LOG_LEVEL_ALERT
                );

                return $this->failServerError("Unexpected error.");
            }
        } catch (mysqli_sql_exception $e) {
            // A database exception has been caught.
            // Logging the message.
            $this->logMessage(
                "A database exception was caught.",
                LOG_LEVEL_EMERGENCY,
                [
                    'code' => $e->getCode(),
                    'message' => $e->getMessage()
                ]
            );

            throw $e;
        }

        return $this->respondCreated($model->find($model->getInsertID()));
    } // End _read

    /**
     * Handles API requests to read this endpoint or a specific resource of this endpoint.
     * @param  string  $id  ID to read the specified resource. (Optional)
     * @return ResponseInterface The response.
     */
    protected function _read(string $id = ''): ResponseInterface
    {
        // Announcing the read method call.
        $this->logMessage("Read method accessed.");
        // Ensuring the ID is an int.
        $id = abs(intval($id));
        $this->logMessage("ID provided: $id");

//        // User permission checks need to be done before performing any action on any data.
//        /** @noinspection PhpUndefinedFieldInspection */
//        if (!$this->currentUser->hasPermission('some.permission')) {
//            $this->logAccessDenied($this->request);
//            return $this->failForbidden();
//        }

        $this->logAccessGranted($this->request);

        $model = new ExampleModel();

        // Was an ID provided?
        if (!empty($id)) {
            $entity = $model->find($id);

            if (empty($entity)) {
                $this->logMessage("No resource found for ID: $id");
                return $this->failNotFound();
            }

            return $this->respond($entity);
        }

        $this->logMessage("No ID was given. Returning all entities.");

        return $this->respond($model->findAll());
    } // End _update

    /**
     * Handles API requests to update a resource within this endpoint.
     * @return ResponseInterface The response.
     * @throws ReflectionException
     */
    protected function _update(string $id = ''): ResponseInterface
    {
        // Ensuring the ID is an int.
        $id = abs(intval($id));

        // Announcing the method call.
        $this->logMessage("Update method called for id: $id");

        if (!$this->is_valid_id($id)) {
            $this->logMessage("Invalid ID provided.", LOG_LEVEL_NOTICE);
            return $this->failValidationErrors(lang('api.error.invalid.id'));
        }

        //         Fetching the payload from the request.
        $payload = $this->_readJSONPayload(self::JSON_PAYLOAD_RETURN_ARRAY);

        if (empty($payload)) {
            $this->logMessage("Attempt to update resource ID $id but no payload provided.", LOG_LEVEL_NOTICE);
            return $this->failValidationErrors("No payload");
        }

        $model = new ExampleModel();
        $entity = $model->find($id);

        if (empty($entity)) {
            $this->logMessage("No resource found for update request on ID $id.", LOG_LEVEL_NOTICE);
            return $this->failNotFound();
        }

//        // User permission checks need to be done before performing any action on any data.
//        /** @noinspection PhpUndefinedFieldInspection */
//        if (!$this->currentUser->hasPermission('some.permission')) {
//            $this->logAccessDenied($this->request);
//            return $this->failForbidden();
//        }

        $this->logAccessGranted($this->request);

        $entity->fill($payload);
        /** @noinspection PhpUndefinedFieldInspection */
        $entity->updated_by = $this->currentUser->pid;

        // Setting try catch for any database exceptions thrown.
        try {
            // Attempting to save the data to the database.
            if (!$model->save($entity)) {
                // Fetching the errors from the user model.
                $errors = $model->errors();
                // Logging the error message.
                $this->logMessage(
                    "A database error occurred while saving the entity."
                    ." Errors: ".print_r($errors, true)
                    ." Entity: ".print_r($entity, true),
                    LOG_LEVEL_ERROR
                );

                return $this->failServerError();
            }
        } catch (mysqli_sql_exception $e) {
            // A database exception has been caught.
            // Logging the message.
            $this->logMessage(
                "A database exception was caught.",
                LOG_LEVEL_ERROR,
                [
                    'code' => $e->getCode(),
                    'message' => $e->getMessage()
                ]
            );

            return $this->failServerError();
        }

        return $this->respondUpdated($model->find($id));
    } // End _delete

    /**
     * Handles API requests to delete a resource within this endpoint.
     * @param  string  $id  The ID of the resource to delete.
     * @return ResponseInterface The response.
     * @throws ReflectionException If the database throws a reflection exception.
     */
    protected function _delete(string $id = ''): ResponseInterface
    {
        // Ensuring the ID is an int.
        $id = abs(intval($id));

        // Announcing the method call.
        $this->logMessage("Delete method called for id: $id");

//        // User permission checks need to be done before performing any action on any data.
//        /** @noinspection PhpUndefinedFieldInspection */
//        if (!$this->currentUser->hasPermission('some.permission')) {
//            $this->logAccessDenied($this->request);
//            return $this->failForbidden();
//        }

        $this->logAccessGranted($this->request);

        // Validating the provided ID from the front end.
        if (!$this->is_valid_id($id)) {
            $this->logMessage(lang('api.error.invalid.id')." ID: $id", LOG_LEVEL_NOTICE);
            return $this->failValidationErrors(lang('api.error.invalid.id'));
        }

        $model = new ExampleModel();
        $entity = $model->find($id);

        if (empty($entity)) {
            $this->logMessage("No resource found for delete request on ID $id.", LOG_LEVEL_NOTICE);
            return $this->failNotFound();
        }

        // Recording who deleted the event.
        /** @noinspection PhpUndefinedFieldInspection */
        $entity->deleted_by = $this->currentUser->pid;
        $model->allowCallbacks(false)->save($entity);

        if (!$model->delete($id)) {
            // The model refused to update the user record.
            $this->logMessage(
                'A database error occurred while deleting a resource. ID: $id',
                LOG_LEVEL_EMERGENCY
            );

            return $this->failServerError();
        }

        // Returning the response.
        return $this->respondDeleted();
    } // End readByDateRange
} // End Users

/* Do not include closing PHP tag. */
