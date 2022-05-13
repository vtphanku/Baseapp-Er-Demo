<?php
/**
 * Current User
 */

namespace App\Libraries;

use App\Entities\User;
use App\Entities\UserGroup;

/**
 * Provides an object that contains all the information pertaining to the current user.
 * @author Joseph Pahl <phanku@vt.edu>
 * @version 0.0.0.A_001_5737dfa_2022-05-13_14:54:56
 * @package App\Libraries
 * @copyright Virginia Tech, All Rights Reserved.
 */
class CurrentUser
{
    // The PID of the user.
    public string $pid = '';
    // The permissions of the user.
    public array $permissions = [];
    // The user entity of the user.
    public ?User $userEntity = NULL;
    // The user group entity of the user.
    public ?UserGroup $userGroupEntity = NULL;
    // The CAS attributes of the user.
    public array $casAttributes = [];
    // Determines if the user is privileged.
    public bool $isPrivilegedUser = FALSE;

    /**
     * Returns true if, and only if, the current user has the specified permission.
     * @param string $permission The permission.
     * @return bool True if, and only if, the current user has the specified permission.
     * @noinspection PhpUnused
     */
    public function hasPermission(string $permission = ''): bool
    {
        return in_array($permission, $this->permissions);
    } // End hasPermission

    /**
     * Returns true if, and only if, the current user has all the specified permissions.
     * @param array $permissions The list of permissions.
     * @return bool True if, and only if, the current user has all the specified permissions.
     * @noinspection PhpUnused
     */
    public function hasPermissions(array $permissions = []): bool
    {
        if (empty($permissions))
        {
            return FALSE;
        }

        return count($this->permissionsIntersect($permissions)) === count($permissions);
    } // End hasPermissions

    /**
     * Returns true if the current user has at least one of the specified permissions.
     * @param array $permissions The list of permissions.
     * @return bool True if the current user has at least one of the specified permissions.
     * @noinspection PhpUnused
     */
    public function hasOneOfPermissions(array $permissions = []): bool
    {
        if (empty($permissions))
        {
            return FALSE;
        }

        return (bool)count($this->permissionsIntersect($permissions));
    } // End hasOneOfPermissions

    /**
     * Returns an array of the specified permissions that match what permissions the current user has.
     * @param array $permissions The permissions.
     * @return array The array of specified permissions that matched the permissions of the current user.
     */
    public function permissionsIntersect(array $permissions = []): array
    {
        return array_intersect($permissions, $this->permissions);
    } // End permissionsIntersect

    /**
     * Returns true if, and only if, the current user has the specified EDU affiliation.
     * @param string $affiliation The EDU affiliation.
     * @return bool True if, and only if, the current user has the specified CAS attribute.
     * @noinspection PhpUnused
     */
    public function hasEduPersonAffiliation(string $affiliation = ''): bool
    {
        if (empty($affiliation))
        {
            return FALSE;
        }

        return in_array($affiliation, $this->readEduAffiliations());
    } // End hasEduPersonAffiliation

    /**
     * Returns true if, and only if, the current user has the specified VT affiliation.
     * @param string $affiliation The affiliation.
     * @return bool Ture if, and only if, the current user has the specified VT affiliation.
     * @noinspection PhpUnused
     */
    public function hasVTAffiliation(string $affiliation = ''): bool
    {
        if (empty($affiliation))
        {
            return FALSE;
        }

        return in_array($affiliation, $this->readVTAffiliations());
    } // End hasVTAffiliation

    /**
     * Returns an array populated with the current users VT affiliations.
     * @return array The current users VT affiliations.
     */
    public function readVTAffiliations(): array
    {
        $affiliations = $this->readCASAttribute('virginiaTechAffiliation');
        if (!is_array($affiliations))
        {
            return [];
        }

        return $affiliations;
    } // End readVTAffiliations

    /**
     * Returns an array populated with the current users EDU affiliations.
     * @return array The current users EDU affiliations.
     */
    public function readEduAffiliations(): array
    {
        $affiliations = $this->readCASAttribute('eduPersonAffiliation');
        if (!is_array($affiliations))
        {
            return [];
        }

        return $affiliations;
    } // End readVTAffiliations

    /**
     * Returns the specified CAS attribute.
     * @param string $attribute The attribute.
     * @return mixed The attribute.
     */
    public function readCASAttribute(string $attribute = '')
    {
        if (empty($attribute) || !isset($this->casAttributes[$attribute]))
        {
            return '';
        }

        return $this->casAttributes[$attribute];
    } // End readCASAttribute
} // End CurrentUser

/* Do not include closing PHP tag. */
