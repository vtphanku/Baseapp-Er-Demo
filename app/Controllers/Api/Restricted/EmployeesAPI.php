<?php

namespace App\Controllers\Api\Restricted;

use App\Controllers\Abstracted\SAITRestController;
use App\Entities\EmployeeEntity;
use App\Models\EmployeeModel;
use App\Traits\LogTrait;
use CodeIgniter\Format\JSONFormatter;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use mysqli_sql_exception;
use Psr\Log\LoggerInterface;
use ReflectionException;

/**
 * Provides CRUD API endpoints for employee records.
 * @version 2.4.0_875_ea79e3f_2026-03-23_13:38:58
 * @package App\Controllers\Api\Restricted
 * @copyright Virginia Tech, All Rights Reserved.
 */
class EmployeesAPI extends SAITRestController
{
    use LogTrait;

    /** @var string[] The allowed response formats. */
    public array $supportedResponseFormats = [
        'application/json',
    ];

    /** @var string[] The list of allowed formatters. */
    public array $formatters = [
        'application/json' => JSONFormatter::class,
    ];

    /** @var array The allowed methods. */
    protected $methodsAllowed = [
        HTTP_METHOD_OPTIONS,
        HTTP_METHOD_GET,
        HTTP_METHOD_POST,
        HTTP_METHOD_PUT,
        HTTP_METHOD_DELETE,
    ];

    /** @var mixed|null The currentUser object. */
    private mixed $currentUser;

    /**
     * Controller Initializer.
     * @param  RequestInterface   $request  The request object.
     * @param  ResponseInterface  $response The response object.
     * @param  LoggerInterface    $logger   The application logger.
     * @return void
     */
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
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
    } // End _options

    /**
     * Handles API requests to create a new employee.
     * @return ResponseInterface The response.
     * @throws ReflectionException
     */
    protected function _create(): ResponseInterface
    {
        $this->logMessage("Employees create method called.");

        if (!$this->currentUser->hasPermission('er.employee.manage')) {
            $this->logAccessDenied($this->request);
            return $this->failForbidden();
        }

        $payload = $this->_readJSONPayload(self::JSON_PAYLOAD_RETURN_ARRAY);

        if (empty($payload)) {
            $this->logMessage("No payload provided.", LOG_LEVEL_NOTICE);
            return $this->failValidationErrors("No payload");
        }

        $this->logAccessGranted($this->request);

        $entity = new EmployeeEntity();
        $entity->fill($payload);
        $entity->created_by = $this->currentUser->pid;

        $model = new EmployeeModel();

        try {
            if (!$model->insert($entity)) {
                $errors = $model->errors();
                $this->logMessage(
                    "Database error while creating employee. Errors: " . print_r($errors, true),
                    LOG_LEVEL_ALERT
                );
                return $this->failServerError("Unexpected error.");
            }
        } catch (mysqli_sql_exception $e) {
            $this->logMessage(
                "Database exception caught.",
                LOG_LEVEL_EMERGENCY,
                ['code' => $e->getCode(), 'message' => $e->getMessage()]
            );
            throw $e;
        }

        return $this->respondCreated($model->find($model->getInsertID()));
    } // End _create

    /**
     * Handles API requests to read employee records.
     * @param  string  $id  The ID to read. (Optional)
     * @return ResponseInterface The response.
     */
    protected function _read(string $id = ''): ResponseInterface
    {
        $this->logMessage("Employees read method accessed.");

        $this->logAccessGranted($this->request);

        $model = new EmployeeModel();
        $id    = abs(intval($id));

        if (!empty($id)) {
            $entity = $model->find($id);
            if (empty($entity)) {
                return $this->failNotFound();
            }
            return $this->respond($entity);
        }

        return $this->respond($model->findAll());
    } // End _read

    /**
     * Handles API requests to update an employee record.
     * @param  string  $id  The ID of the resource to update.
     * @return ResponseInterface The response.
     * @throws ReflectionException
     */
    protected function _update(string $id = ''): ResponseInterface
    {
        $id = abs(intval($id));
        $this->logMessage("Employees update method called for id: $id");

        if (!$this->is_valid_id($id)) {
            return $this->failValidationErrors(lang('api.error.invalid.id'));
        }

        if (!$this->currentUser->hasPermission('er.employee.manage')) {
            $this->logAccessDenied($this->request);
            return $this->failForbidden();
        }

        $payload = $this->_readJSONPayload(self::JSON_PAYLOAD_RETURN_ARRAY);

        if (empty($payload)) {
            return $this->failValidationErrors("No payload");
        }

        $model  = new EmployeeModel();
        $entity = $model->find($id);

        if (empty($entity)) {
            return $this->failNotFound();
        }

        $this->logAccessGranted($this->request);

        $entity->fill($payload);
        $entity->updated_by = $this->currentUser->pid;

        try {
            if (!$model->save($entity)) {
                $errors = $model->errors();
                $this->logMessage(
                    "Database error while updating employee. Errors: " . print_r($errors, true),
                    LOG_LEVEL_ERROR
                );
                return $this->failServerError();
            }
        } catch (mysqli_sql_exception $e) {
            $this->logMessage(
                "Database exception caught.",
                LOG_LEVEL_ERROR,
                ['code' => $e->getCode(), 'message' => $e->getMessage()]
            );
            return $this->failServerError();
        }

        return $this->respondUpdated($model->find($id));
    } // End _update

    /**
     * Handles API requests to delete an employee record.
     * @param  string  $id  The ID of the resource to delete.
     * @return ResponseInterface The response.
     * @throws ReflectionException
     */
    protected function _delete(string $id = ''): ResponseInterface
    {
        $id = abs(intval($id));
        $this->logMessage("Employees delete method called for id: $id");

        if (!$this->currentUser->hasPermission('er.employee.manage')) {
            $this->logAccessDenied($this->request);
            return $this->failForbidden();
        }

        if (!$this->is_valid_id($id)) {
            return $this->failValidationErrors(lang('api.error.invalid.id'));
        }

        $model  = new EmployeeModel();
        $entity = $model->find($id);

        if (empty($entity)) {
            return $this->failNotFound();
        }

        $this->logAccessGranted($this->request);

        $entity->deleted_by = $this->currentUser->pid;
        $model->allowCallbacks(false)->save($entity);

        if (!$model->delete($id)) {
            $this->logMessage("Database error while deleting employee ID: $id", LOG_LEVEL_EMERGENCY);
            return $this->failServerError();
        }

        return $this->respondDeleted();
    } // End _delete
} // End EmployeesAPI

