<?php

/**
 * @param int $id
 * @return string
 */
function trID($id)
{
    $html =
    '<td>
        <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select invoice" value="' . $id . '">
    </td>';

    return $html;
}

function userActions($user)
{
    if ($user->is_active == 1) {
        $html =
            '
            <div class="dropdown">
                <button class="btn dropdown-toggle align-text-top" data-bs-boundary="viewport" data-bs-toggle="dropdown">Actions</button>
                <div class="dropdown-menu dropdown-menu-end" >
                    <a class="dropdown-item"
                        data-durl="' . route('core.users.destroy', $user->id) . '"
                        data-bs-target="#delete-user"
                        data-bs-toggle="modal"
                        id="delete_user_btn">
                    <i class="ti ti-trash icon me-2"></i>Delete
                    </a>
                    <a class="dropdown-item"
                        data-first_name="' . $user->first_name . '"
                        data-last_name="' . $user->last_name . '"
                        data-suffix="' . $user->suffix . '"
                        data-email="' . $user->email . '"
                        data-birthday="' . $user->birthday . '"
                        data-role="' . $user->getRoleNames()->first() . '"
                        data-phone="' . $user->phone . '"
                        data-bio="' . $user->bio . '"
                        data-url="' . route('core.users.update', $user->id) . '"
                        data-bs-target="#update-user"
                        data-bs-toggle="modal"
                        id="update_user_btn">
                    <i class="ti ti-edit icon me-2"></i>Update
                    </a>
                    <a class="dropdown-item"
                        data-url="' . route('core.users.deactivate', $user->id) . '"
                        data-bs-target="#user-changeStatus"
                        data-bs-toggle="modal"
                        data-status="' . statusAction($user->is_active) . '"
                        id="changeStatus_btn">
                    <i class="ti ti-user-off icon me-2"></i>' . statusAction($user->is_active) . '
                    </a>
                    <form method="POST" action="' . route('password.email') . '">
                        <input type="hidden" name="_token" value="' . csrf_token() . '">
                        <input id="email" type="email" name="email" value="' . $user->email . '" hidden>
                    <button class="dropdown-item"
                        type="submit">
                        <i class="ti ti-mail-forward icon me-2"></i>Send Request Password
                    </button>
                    </form>
                    <form method="POST" action="' . route('core.users.sendRecover') . '">
                        <input type="hidden" name="_token" value="' . csrf_token() . '">
                        <input id="email" type="email" name="email" value="' . $user->email . '" hidden>
                    <button class="dropdown-item"
                        type="submit">
                        <i class="ti ti-mail-forward icon me-2"></i>Send Recovery Codes
                    </button>
                    </form>
                </div>
            </div>
            ';
    } else {
        $html =
            '
            <div class="dropdown">
                <button class="btn dropdown-toggle align-text-top" data-bs-boundary="viewport" data-bs-toggle="dropdown">Actions</button>
                <div class="dropdown-menu dropdown-menu-end" >
                    <a class="dropdown-item"
                        data-durl="' . route('core.users.destroy', $user->id) . '"
                        data-bs-target="#delete-user"
                        data-bs-toggle="modal"
                        id="delete_user_btn">
                    <i class="ti ti-trash icon me-2"></i>Delete
                    </a>
                    <a class="dropdown-item"
                        data-first_name="' . $user->first_name . '"
                        data-last_name="' . $user->last_name . '"
                        data-suffix="' . $user->suffix . '"
                        data-email="' . $user->email . '"
                        data-birthday="' . $user->birthday . '"
                        data-role="' . $user->getRoleNames()->first() . '"
                        data-phone="' . $user->phone . '"
                        data-bio="' . $user->bio . '"
                        data-url="' . route('core.users.update', $user->id) . '"
                        data-bs-target="#update-user"
                        data-bs-toggle="modal"
                        id="update_user_btn">
                    <i class="ti ti-edit icon me-2"></i>Update
                    </a>
                    <a class="dropdown-item"
                        data-url="' . route('core.users.activate', $user->id) . '"
                        data-bs-target="#user-changeStatus"
                        data-bs-toggle="modal"
                        data-status="' . statusAction($user->is_active) . '"
                        id="changeStatus_btn">
                    <i class="ti ti-user-off icon me-2"></i>' . statusAction($user->is_active) . '
                    </a>
                    <form method="POST" action="' . route('password.email') . '">
                        <input type="hidden" name="_token" value="' . csrf_token() . '">
                        <input id="email" type="email" name="email" value="' . $user->email . '" hidden>
                    <button class="dropdown-item"
                        type="submit">
                        <i class="ti ti-mail-forward icon me-2"></i>Send Request Password
                    </button>
                    </form>
                </div>
            </div>
            ';
    }

    return $html;
}

function statusAction($bool)
{
    if ($bool == 1) {
        return 'Deactivate';
    } else {
        return 'Activate';
    }
}

function userOnline($user)
{
    $status = $user->isOnline();
    $statuses = [
        'online' => '<td><span class="badge bg-success-lt">' . $status . '</span></td>',
        'offline' => '<td><span class="badge bg-secondary-lt">' . $status . '</span></td>',
    ];

    return $statuses[$status];
}

function lastLoggedIn($user)
{
    if (!isset($user->last_seen) || empty($user->last_seen) || is_null($user->last_seen)) {
        return '..';
    } else {
        return \Carbon\Carbon::parse($user->last_seen)->diffForHumans();
    }
}

function userStatus($user)
{
    $html = '
    <td><span class="badge badge-light-No">
    ' . status($user->is_active) . '</span></td>
    ';

    return $html;
}

function status($bool)
{
    if ($bool == 1) {
        return 'Active';
    } else {
        return 'Inactive';
    }
}

function queryName($query)
{
    $quill = new \DBlackborough\Quill\Render($query->description);
    $result = $quill->render();

    $html = '
    <td>
        <a href="' . route('deep.queries.show', $query->uuid) . '"><b>' . $query->query . '</b></a><br>
        <p class="d-inline-block text-truncate"  style="max-width: 150px;">' . Str::limit($result, 10, '...') . '</p>
    </td>';

    return $html;
}

function portalQueryName($query)
{
    $quill = new \DBlackborough\Quill\Render($query->description);
    $result = $quill->render();

    $html = '
    <td>
        <a href="' . route('portal.queries.show', $query->uuid) . '"><b>' . $query->query . '</b></a><br>
        <p class="d-inline-block text-truncate"  style="max-width: 150px;">' . Str::limit($result, 10, '...') . '</p>
    </td>';

    return $html;
}

function format($query)
{
    $html = '
    <?php
        try {
            $quill = new \DBlackborough\Quill\Render(' . $query . ');
            $result = $quill->render();
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
        echo $result;
    ?>';

    return $html;
}

function queryAction($query)
{
    $html = '
    <a
        data-bs-toggle="modal"
        data-bs-target="#modal-edit"
        data-query_type="' . $query->query_type_id . '"
        data-query="' . $query->query . '"
        data-status="' . $query->status . '"
        data-category="' . $query->category_id . '"
        data-url="' . route('deep.queries.update', $query->id) . '"
        style="cursor: pointer;">
        ...
    </a>';

    return $html;
}

function teamManager($team)
{
    $html = '
    <td><a href="' . route('core.teams.show', $team->id) . '">' . $team->manager->fullname . '</a></td>
    ';

    return $html;
}

function teamAction($team)
{
    $html = '
    <td>
        <div class="dropdown">
            <button class="btn dropdown-toggle align-text-top" data-bs-boundary="viewport" data-bs-toggle="dropdown">Actions</button>
            <div class="dropdown-menu dropdown-menu-end" >
                <a class="dropdown-item"
                    data-url="' . route('core.teams.destroy', $team->id) . '"
                    data-bs-target="#delete-team"
                    data-bs-toggle="modal"
                    id="delete_user_btn">
                    <i class="ti ti-trash me-2"></i> Delete
                </a>
                <a class="dropdown-item"
                    data-url="' . route('core.teams.update', $team->id) . '"
                    data-manager_id="' . $team->manager_id . '"
                    data-assoc_id="' . $team->assoc_id . '"
                    data-department="' . $team->department . '"
                    data-bs-target="#modal-update-team"
                    data-bs-toggle="modal"
                    id="update_client_btn">
                    <i class="ti ti-edit me-2"></i> Update
                </a>
            </div>
        </div>
    </td>';

    return $html;
}

function clientAction($cred)
{
    $html = '
        <td>
            <a
                data-bs-toggle="offcanvas"
                href="#update-credentials"
                role="button"
                aria-controls="updateCredentialLabel"
                data-url="' . route('deep.accesses.update', $cred->id) . '"
                data-durl="' . route('deep.accesses.destroy', $cred->id) . '"
                data-label_id = "' . $cred->label_id . '"
                data-platform = "' . $cred->platform . '"
                data-desc = "' . $cred->desc . '"
                data-link = "' . $cred->link . '"
                data-login = "' . $cred->login . '"
                data-password = "' . str_rot13($cred->password) . '"
                data-notes = "' . $cred->notes . '"
                id="update_link">
                ' . Str::limit($cred->platform, 20, '...') . '
            </a>
        </td>
    ';

    return $html;
}

function meetDate($minute)
{
    $html = '
    <td>
        ' . $minute->meet_date . '<br>
        <a class="btn-details"
        data-bs-toggle="offcanvas"
        href="#update-minutes"
        role="button"
        aria-controls="updateMinutesLabel"
        data-meet_date="' . $minute->date_format . '"
        data-status="' . $minute->status . '"
        data-participants="' . $minute->participants . '"
        data-summary="' . $minute->summary . '"
        data-status_remarks="' . $minute->status_remarks . '"
        data-url="' . route('deep.minutes.update', $minute->id) . '"
        data-delurl="' . route('deep.minutes.destroy', $minute->id) . '"
        id="update_link"
        >Edit</a> | <a href="' . route('deep.item.show', $minute->id) . '">View</a>
    </td>
    ';

    return $html;
}

function guideLink($guide)
{
    $html = '
        <td>
            <a href="' . $guide . '" target="_blank">' . Str::limit($guide, 20, '...') . '</a>
        </td>
    ';

    return $html;
}

function guideName($guide)
{
    $html = '
        <td>
            <a
                data-bs-toggle="offcanvas"
                href="#update-guide"
                role="button"
                aria-controls="updateGuidesLabel"
                data-client_id = "' . $guide->client_id . '"
                data-name = "' . $guide->name . '"
                data-link = "' . $guide->link . '"
                data-remarks = "' . $guide->remarks . '"
                data-url="' . route('deep.guides.update', $guide->id) . '"
                data-durl="' . route('deep.guides.destroy', $guide->id) . '"
                id="update_link">
                ' . $guide->name . '
            </a>
        </td>
    ';

    return $html;
}

function permissionsAction($permission)
{
    $html = '
    <td>
        <div class="dropdown">
            <button class="btn dropdown-toggle align-text-top" data-bs-boundary="viewport" data-bs-toggle="dropdown">Actions</button>
            <div class="dropdown-menu dropdown-menu-end" >
                <a class="dropdown-item"
                    data-url="' . route('core.permissions.destroy', $permission->id) . '"
                    data-bs-target="#modal-delete"
                    data-bs-toggle="modal"
                    id="delete_user_btn">
                    <i class="ti ti-trash me-2"></i> Delete
                </a>
                <a class="dropdown-item"
                    data-url="' . route('core.permissions.update', $permission->id) . '"
                    data-name="' . $permission->name . '"
                    data-bs-target="#modal-edit"
                    data-bs-toggle="modal"
                    id="update_client_btn">
                    <i class="ti ti-edit me-2"></i> Update
                </a>
            </div>
        </div>
    </td>';

    return $html;
}
