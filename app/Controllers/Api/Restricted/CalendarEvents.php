<?php
/**
 * Calendar events API
 * @copyright Virginia Tech, All Rights Reserved.
 * @noinspection PhpUnused
 * @noinspection PhpMissingFieldTypeInspection
 * @noinspection DuplicatedCode
 * @noinspection PhpMultipleClassDeclarationsInspection
 */

namespace App\Controllers\Api\Restricted;

use App\Controllers\Abstracted\SAITRestController;
use App\Traits\LogTrait;
use App\Models\CalendarEvents as CalendarEventsModel;
use App\Entities\CalendarEvent as CalendarEventEntity;
use CodeIgniter\Format\JSONFormatter;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use DateTime;
use Exception;
use mysqli_sql_exception;
use Psr\Log\LoggerInterface;
use ReflectionException;

/**
 * Provides the API end point for calendar events.
 * @version 1.3.0_156_9f12cdc_2023-04-28_15:43:18
 * @package App\Controllers\Api\Restricted
 * @copyright Virginia Tech, All Rights Reserved.
 */
class CalendarEvents extends SAITRestController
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
     * Reference to the calendar events model.
     * @var CalendarEventsModel
     */
    private CalendarEventsModel $calendarEventsModel;

    /**
     * Controller Initializer
     * @param  RequestInterface  $request  The request object.
     * @param  ResponseInterface  $response  The response object.
     * @param  LoggerInterface  $logger  The application logger.
     * @return void
     * @noinspection PhpMultipleClassDeclarationsInspection
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Calling parent init.
        parent::initController($request, $response, $logger);

        // Announcing controller init.
        $this->logMessage("Init controller method called.");

        // Establish models that will be global to this controller here.
        $this->calendarEventsModel = new CalendarEventsModel();

        // Announcing the initialization of the user groups model.
        $this->logMessage("Model(s) initialized.");
    } // End initController

    /**
     * Returns calendar events that start date is greater, or equal to, start date and less, or equal to, end date.
     * @param  string  $start  The start date.
     * @param  string  $end  The end date.
     * @return ResponseInterface The response.
     */
    public function readByDateRange(string $start = '', string $end = ''): ResponseInterface
    {
        try {
            $start = new DateTime($start);
            $end = new DateTime($end);
        } catch (Exception $e) {
            return $this->failValidationErrors(lang('api.error.validation.read'));
        }

        if ($start > $end) {
            return $this->failValidationErrors(lang('api.error.validation.read'));
        }

        $start = $this->calendarEventsModel->db->escape($start->format('Y-m-d'));
        $end = $this->calendarEventsModel->db->escape($end->format('Y-m-d'));

        return $this->respond(
            $this->calendarEventsModel
                ->where(
                    "
                    `deleted_at` IS NULL AND
                    (
                        (`end` BETWEEN $start AND $end)
                        OR
                        (`start` BETWEEN $start AND $end)
                        OR
                        (`start` <= $start AND `end` >= $end)
                    )
            "
                )
                ->findAll()
        );
    } // End _options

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
        $this->logMessage("Create method called for resource.");

        // Fetching and translating the payload.
        $payload = $this->_readJSONPayload(self::JSON_PAYLOAD_RETURN_ARRAY);

        // Announcing the payload content.
        $this->logMessage("Request payload.", LOG_LEVEL_DEBUG, ['payload' => $payload]);

        $calendarEntity = new CalendarEventEntity($payload);

        /** @noinspection PhpUndefinedFieldInspection */
        $calendarEntity->created_by = $this->request->currentUser->pid;

        // Setting try catch for any database exceptions thrown.
        try {
            $this->logMessage("Saving the resource entity.");

            // Attempting to save the data to the database.
            if (!$this->calendarEventsModel->insert($calendarEntity)) {
                // Fetching the errors from the user model.
                $errors = $this->calendarEventsModel->errors();

                // Logging the error message.
                $this->logMessage(
                    "A database error occurred while saving the resource entity.",
                    LOG_LEVEL_ERROR,
                    ['error' => print_r($errors, true)]
                );

                // Creating the user failed for some reason.
                // Executing the fail validation errors response.
                return $this->failValidationErrors($errors);
            }

            // Announcing the user creation.
            $this->logMessage("Resource created successfully.");
            $calendarEntity = $this->calendarEventsModel->find($this->calendarEventsModel->getInsertID());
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

            // An exception has been caught.
            // Checking to see if the exception is caused by a duplicate entry.
            if ($e->getCode() === DATABASE_DUPLICATE_ENTRY) {
                // The user requested to create a record that already exists.
                return $this->failResourceExists($e->getMessage());
            }

            return $this->fail($e->getMessage());
        }

        // Responding to the request and returning the new user.
        return $this->respondCreated($calendarEntity);
    } // End _read

    /**
     * Handles API requests to read this endpoint or a specific resource of this endpoint.
     * @param  string  $id  Optional ID to read the specified resource.
     * @return ResponseInterface The response.
     */
    protected function _read(string $id = ''): ResponseInterface
    {
        // Announcing the read method call.
        $this->logMessage("Read method accessed.");

        // Was an ID provided?
        if (!empty($id)) {
            // An ID was provided.
            $this->logMessage("ID given: ".$id);

            $calendarEventEntity = $this->calendarEventsModel->find($id);

            // Did the database find the user group?
            if (empty($calendarEventEntity)) {
                $this->logMessage("api.error.no.resource", LOG_LEVEL_INFO);
                return $this->failNotFound(lang('api.error.no.resource'));
            }

            // Returning the user group found.
            return $this->respond($calendarEventEntity);
        }

        $this->logMessage("No ID was given. Returning all entities.");

        return $this->respond($this->calendarEventsModel->findAll());
    } // End _update

    /**
     * Handles API requests to update a resource within this endpoint.
     * @return ResponseInterface The response.
     * @throws ReflectionException
     */
    protected function _update(string $id = ''): ResponseInterface
    {
        // Announcing the method call.
        $this->logMessage("Update method called for id: $id");

        if (!$this->is_valid_id($id)) {
            $this->logMessage(
                lang('api.error.invalid.id'),
                LOG_LEVEL_ERROR,
                ['id' => $id]
            );

            return $this->failValidationErrors(lang('api.error.invalid.id'));
        }

        $calendarEntity = $this->calendarEventsModel->find($id);

        // Validating the provided ID from the front end.
        if (empty($calendarEntity)) {
            // Announcing that there is no resource.
            $this->logMessage(
                lang('api.error.no.resource'),
                LOG_LEVEL_ERROR,
                ['id' => $id]
            );

            return $this->failNotFound(lang('api.error.no.resource'));
        }

        // Fetching the payload from the request.
        $payload = $this->_readJSONPayload(self::JSON_PAYLOAD_RETURN_ARRAY);

        // Filling the user entity with the new data.
        $calendarEntity->fill($payload);

        // Marking who updated the record.
        /** @noinspection PhpUndefinedFieldInspection */
        $calendarEntity->updated_by = $this->request->currentUser->pid;

        // Saving the user entity.
        if (!$this->calendarEventsModel->save($calendarEntity)) {
            // The model refused to update the user record.
            $this->logMessage(
                'A database error occurred while updating a resource.',
                LOG_LEVEL_ERROR,
                ['id' => $id, 'data' => $calendarEntity]
            );

            // Returning 500 response.
            return $this->failServerError(lang('api.error.server.error'));
        }

        // Responding with 200 and the data of the updated record.
        return $this->respond($this->calendarEventsModel->find($id));
    } // End _delete

    /**
     * Handles API requests to delete a resource within this endpoint.
     * @param  string  $id  The ID of the resource to delete.
     * @return ResponseInterface The response.
     * @throws ReflectionException If the database throws a reflection exception.
     */
    protected function _delete(string $id = ''): ResponseInterface
    {
        // Announcing the method call.
        $this->logMessage("Delete method called for id: $id");

        // Validating the provided ID from the front end.
        if (!$this->is_valid_id($id)) {
            $this->logMessage(lang('api.error.invalid.id'), LOG_LEVEL_ERROR, ['id' => $id]);
            return $this->failValidationErrors(lang('api.error.invalid.id'));
        }

        $calendarEventEntity = $this->calendarEventsModel->find($id);

        if (empty($calendarEventEntity)) {
            $this->logMessage(lang('api.error.invalid.id'), LOG_LEVEL_ERROR, ['id' => $id]);
            return $this->failResourceGone(lang('api.error.invalid.id'));
        }

        // Recording who deleted the event.
        /** @noinspection PhpUndefinedFieldInspection */
        $calendarEventEntity->deleted_by = $this->request->currentUser->pid;

        $this->calendarEventsModel->allowCallbacks(false)->save($calendarEventEntity);

        if (!$this->calendarEventsModel->delete($id)) {
            // The model refused to update the user record.
            $this->logMessage(
                'A database error occurred while deleting a resource.',
                LOG_LEVEL_ERROR,
                ['id' => $id]
            );

            return $this->failServerError(lang('api.error.server.error'));
        }

        // Returning the response.
        return $this->respondDeleted();
    } // End readByDateRange
} // End Users

/* Do not include closing PHP tag. */
