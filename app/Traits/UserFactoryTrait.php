<?php
/**
 * UserFactoryTrait
 */

namespace App\Traits;

use App\Libraries\CurrentUser;
use App\Models\UserGroupPermissions;
use App\Models\UserGroups;
use App\Models\UserLastLogin as UserLastLoginModel;
use App\Entities\UserLastLogin as UserLastLoginEntity;
use App\Models\Users;
use DateTime;
use InvalidArgumentException;
use ReflectionException;

/**
 * Provides the construction of the current user object for the application.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Traits
 * @copyright Virginia Tech, All Rights Reserved.
 */
trait UserFactoryTrait
{
    /**
     * Returns a current user object populated with information about the current user.
     * @returns CurrentUser The current user object.
     * @throws ReflectionException If a reflection exception occurs.
     */
    protected function userObjectFactory(string $pid = '', array $attributes = []): CurrentUser
    {
        // Establishing current user object.
        $currentUser = new CurrentUser();

        // No pid was provided.
        // This could indicate an error within the code and or that a user is
        // accessing a controller without being authenticated, DMZed.
        if (!$this->is_valid_string($pid)) {
            return $currentUser;
        }

        // Setting pid fetched from CAS.
        $currentUser->pid = $pid;
        // Setting CAS attributes fetched from CAS.
        $currentUser->casAttributes = $attributes;

        // Accessing the users model.
        $users = new Users();
        // Setting the limit of number of rows that should be returned.
        $findLimit = 1;

        // @todo Switch this DB call to use the first method from the model.
        // Searching the user table to identify if the user is allowed to access the application.
        $userEntity = $users->where('pid', $pid)->findAll($findLimit);

        // Did the database return a user record?
        if (empty($userEntity))
        {
            // The database did not return a user record.
            // The user does not exist in the users table.
            // Return the built current user object due to nothing else to do.
            return $currentUser;
        }

        // Fetching the user entity from the array returned from the model.
        $userEntity = $userEntity['0'];

        $userLastLogin = new UserLastLoginModel();
        $userLastLoginEntity = $userLastLogin->find($userEntity->id);

        if (empty($userLastLoginEntity)) {
            $userLastLoginEntity = new UserLastLoginEntity();
            /** @noinspection PhpUndefinedFieldInspection */
            $userLastLoginEntity->id = $userEntity->id;
        }

        // Updating the last login for the user.
        $userLastLoginEntity->last_login = (new DateTime())->format(DATE_ISO8601);
        // Saving the last login for the user.
        $userLastLogin->save($userLastLoginEntity);

        // Saving the last login to the user entity.
        $userEntity->last_login = $userLastLoginEntity->last_login;

        // Setting the fetched user entity to the current user object.
        $currentUser->userEntity = $userEntity;

        // Fetching the user group entity for the current user.
        $userGroup = new UserGroups();
        // Setting the user's user group entity to the user object.
        $currentUser->userGroupEntity =
            $userGroup->where('id', $userEntity->user_group_id)->findAll($findLimit)['0'];

        // Setting the user as privileged.
        $currentUser->isPrivilegedUser = TRUE;

        // Accessing the user group permissions model.
        $userGroupPermissions = new UserGroupPermissions();

        // Fetching and filtering the users current permissions.
        $currentUser->permissions = array_map(function($item)
            {
                return $item['permission'];
            },
            $userGroupPermissions->where('user_group_id', $userEntity->user_group_id)->findAll()
        );

        // Returning the built current user object.
        return $currentUser;
    } // End user_object_factory

} // End application_log
/* Do not include closing PHP tag. */
