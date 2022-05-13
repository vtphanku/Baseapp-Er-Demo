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
use CodeIgniter\HTTP\Response;
use CodeIgniter\HTTP\ResponseInterface;
use DateTime;
use Exception;
use mysqli_sql_exception;
use Psr\Log\LoggerInterface;
use ReflectionException;

/**
 * Provides the API end point for calendar events.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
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
     * @param RequestInterface $request The request object.
     * @param ResponseInterface $response The response object.
     * @param LoggerInterface $logger The application logger.
     * @return void
     * @noinspection PhpMultipleClassDeclarationsInspection
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Calling parent init.
        parent::initController($request, $response, $logger);

        // Announcing controller init.
        $this->_log_message("Init controller method called.");

        // Establish models that will be global to this controller here.
        $this->calendarEventsModel = new CalendarEventsModel();

        // Announcing the initialization of the user groups model.
        $this->_log_message("Model(s) initialized.");
    } // End initController

    /**
     * Handles API requests for the options of this endpoint.
     * @return Response The response.
     */
    protected function _options(): Response
    {
        $this->response->setHeader('Allow', implode(',', $this->methodsAllowed));
        return $this->respondNoContent();
    } // End _options

    /**
     * Handles API requests to create a new resource in this endpoint.
     * @return Response The response.
     * @throws ReflectionException
     */
    protected function _create(): Response
    {
        // Announcing the method called.
        $this->_log_message("Create method called for resource.");

        // Fetching and translating the payload.
        $payload = $this->_readJSONPayload(self::JSON_PAYLOAD_RETURN_ARRAY);

        // Announcing the payload content.
        $this->_log_message("Request payload.", LOG_LEVEL_DEBUG, ['payload' => $payload]);

        $calendarEntity = new CalendarEventEntity($payload);

        /** @noinspection PhpUndefinedFieldInspection */
        $calendarEntity->created_by = $this->request->currentUser->pid;

        // Setting try catch for any database exceptions thrown.
        try
        {
            $this->_log_message("Saving the resource entity.");

            // Attempting to save the data to the database.
            if (!$this->calendarEventsModel->insert($calendarEntity))
            {
                // Fetching the errors from the user model.
                $errors = $this->calendarEventsModel->errors();

                // Logging the error message.
                $this->_log_message(
                    "A database error occurred while saving the resource entity.",
                    LOG_LEVEL_ERROR,
                    ['error' => print_r($errors, TRUE)]
                );

                // Creating the user failed for some reason.
                // Executing the fail validation errors response.
                return $this->failValidationErrors($errors);
            }

            // Announcing the user creation.
            $this->_log_message("Resource created successfully.");
            $calendarEntity = $this->calendarEventsModel->find($this->calendarEventsModel->getInsertID());
        }
        catch (mysqli_sql_exception $e)
        {
            // A database exception has been caught.
            // Logging the message.
            $this->_log_message(
                "A database exception was caught.",
                LOG_LEVEL_ERROR,
                [
                    'code' => $e->getCode(),
                    'message' => $e->getMessage()
                ]
            );

            // An exception has been caught.
            // Checking to see if the exception is caused by a duplicate entry.
            if ($e->getCode() === DATABASE_DUPLICATE_ENTRY)
            {
                // The user requested to create a record that already exists.
                return $this->failResourceExists($e->getMessage());
            }

            return $this->fail($e->getMessage());
        }

        // Responding to the request and returning the new user.
        return $this->respondCreated($calendarEntity);
    } // End _create

    /**
     * Handles API requests to read this endpoint or a specific resource of this endpoint.
     * @param string $id Optional ID to read the specified resource.
     * @return Response The response.
     */
    protected function _read(string $id = ''): Response
    {
        // Announcing the read method call.
        $this->_log_message("Read method accessed.");

        // Was an ID provided?
        if (!empty($id))
        {
            // An ID was provided.
            $this->_log_message("ID given: " . $id);

            $calendarEventEntity = $this->calendarEventsModel->find($id);

            // Did the database find the user group?
            if (empty($calendarEventEntity))
            {
                $this->_log_message("api.error.no.resource", LOG_LEVEL_INFO);
                return $this->failNotFound(lang('api.error.no.resource'));
            }

            // Returning the user group found.
            return $this->respond($calendarEventEntity);
        }

        $this->_log_message("No ID was given. Returning all entities.");

        return $this->respond($this->calendarEventsModel->findAll());
    } // End _read

    /**
     * Handles API requests to update a resource within this endpoint.
     * @return Response The response.
     * @throws ReflectionException
     */
    protected function _update(string $id = ''): Response
    {
        // Announcing the method call.
        $this->_log_message("Update method called for id: $id");

        if (!$this->is_valid_id($id))
        {
            $this->_log_message(lang('api.error.invalid.id'),
                LOG_LEVEL_ERROR,
                ['id' => $id]
            );

            return $this->failValidationErrors(lang('api.error.invalid.id'));
        }

        $calendarEntity = $this->calendarEventsModel->find($id);

        // Validating the provided ID from the front end.
        if (empty($calendarEntity))
        {
            // Announcing that there is no resource.
            $this->_log_message(lang('api.error.no.resource'),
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
        if (!$this->calendarEventsModel->save($calendarEntity))
        {
            // The model refused to update the user record.
            $this->_log_message('A database error occurred while updating a resource.',
                LOG_LEVEL_ERROR,
                ['id' => $id, 'data' => $calendarEntity]
            );

            // Returning 500 response.
            return $this->failServerError(lang('api.error.server.error'));
        }

        // Responding with 200 and the data of the updated record.
        return $this->respond($this->calendarEventsModel->find($id));
    } // End _update

    /**
     * Handles API requests to delete a resource within this endpoint.
     * @param string $id The ID of the resource to delete.
     * @return Response The response.
     * @throws ReflectionException If the database throws a reflection exception.
     */
    protected function _delete(string $id = ''): Response
    {
        // Announcing the method call.
        $this->_log_message("Delete method called for id: $id");

        // Validating the provided ID from the front end.
        if (!$this->is_valid_id($id))
        {
            $this->_log_message(lang('api.error.invalid.id'), LOG_LEVEL_ERROR, ['id' => $id]);
            return $this->failValidationErrors(lang('api.error.invalid.id'));
        }

        $calendarEventEntity = $this->calendarEventsModel->find($id);

        if (empty($calendarEventEntity))
        {
            $this->_log_message(lang('api.error.invalid.id'), LOG_LEVEL_ERROR, ['id' => $id]);
            return $this->failResourceGone(lang('api.error.invalid.id'));
        }

        // Recording who deleted the event.
        /** @noinspection PhpUndefinedFieldInspection */
        $calendarEventEntity->deleted_by = $this->request->currentUser->pid;

        $this->calendarEventsModel->allowCallbacks(false)->save($calendarEventEntity);

        if (!$this->calendarEventsModel->delete($id))
        {
            // The model refused to update the user record.
            $this->_log_message('A database error occurred while deleting a resource.',
                LOG_LEVEL_ERROR,
                ['id' => $id]
            );

            return $this->failServerError(lang('api.error.server.error'));
        }

        // Returning the response.
        return $this->respondDeleted();
    } // End _delete

    /**
     * Returns calendar events that start date is greater, or equal to, start date and less, or equal to, end date.
     * @param string $start The start date.
     * @param string $end The end date.
     * @return Response The response.
     */
    public function readByDateRange(string $start = '', string $end = ''): Response
    {
        try
        {
            $start = new DateTime($start);
            $end = new DateTime($end);
        }
        catch (Exception $e)
        {
            return $this->failValidationErrors(lang('api.error.validation.read'));
        }

        if ($start > $end)
        {
            return $this->failValidationErrors(lang('api.error.validation.read'));
        }

        $start = $this->calendarEventsModel->db->escape($start->format('Y-m-d'));
        $end = $this->calendarEventsModel->db->escape($end->format('Y-m-d'));

        return $this->respond($this->calendarEventsModel
            ->where("
                    `deleted_at` IS NULL AND
                    (
                        (`end` BETWEEN {$start} AND {$end})
                        OR
                        (`start` BETWEEN {$start} AND {$end})
                        OR
                        (`start` <= {$start} AND `end` >= {$end})
                    )
            ")
            ->findAll());
    } // End readByDateRange
} // End Users

/* Do not include closing PHP tag. */
