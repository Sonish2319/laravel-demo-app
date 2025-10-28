<?php

namespace App\Services\System\User;

use App\Events\SetPasswordEvent;
use App\Exceptions\CustomExceptionHandler;
use App\Models\System\Document;
use App\Models\User;
use App\Services\Service;
use App\Models\System\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Jobs\SetPasswordEmail;

class UserService extends Service
{
    protected $role, $document;

    public function __construct(User $model, Role $role, Document $document)
    {
        parent::__construct($model);
        $this->role = $role;
        $this->model = $model;
        $this->document = $document;
    }

    public function getAllData($request)
    {
        $query = $this->query();

        if ($request->filled('keyword')) {
            $query->where('name', 'LIKE', '%' . $request->keyword . '%');
        }
        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        if (authUser()->role->slug == 'super_admin') {
            return $query->orderBy('updated_at', 'DESC')->paginate(PAGINATE);
        }

        return $query->orderBy('updated_at', 'DESC')->paginate(PAGINATE);
    }


    public function indexPageData(Request $request)
    {
        return  [
            'items' => $this->getAllData($request),
            'roles' => $this->getRoles(),
        ];
    }

    public function getRoles()
    {
        if (authUser()->role->name != 'Super Admin') {
            $roles = $this->role->pluck('name', 'id')->toArray();
            return array_diff($roles, ['Super Admin']);
        } else {
            return $this->role->pluck('name', 'id')->toArray();
        }
    }

    public function createPageData($request)
    {
        return [
            'status' => $this->status(),
            'roles' => $this->role->pluck('name', 'id'),
        ];
    }

    public function editPageData($id)
    {
        return [
            'item' => $this->getItemById($id),
            'roles' => $this->role->pluck('name', 'id'),
            'status' => $this->status()
        ];
    }



    public function store($request)
    {
        DB::transaction(function () use ($request) {
            try {
                $data = $request->except('_token');
                $password = generatePassword(6);
                $data['token'] = generateToken(10);
                $data['password'] = Hash::make($password);
                $user = $this->model->create($data);

                $this->sendPasswordLink($user, $password);
            } catch (\Exception $e) {
                $request->flash();
                dd($e->getMessage());
            }
        });
    }

    public function resendPassword($userId)
    {
        $user = $this->model->where('id', $userId)->first();
        $password = generatePassword(6);

        if ($user) {
            $user->update([
                'password' => Hash::make($password),
                'is_password_set' => 0,
                'failed_attempts' => 0,
                'last_failed_attempt' => null,

            ]);
            $this->sendPasswordLink($user, $password);
        }
    }

    public function sendPasswordLink($user, $password)
    {
        event(new SetPasswordEvent($user, $password));
        // SetPasswordEmail::dispatch($user, $password)->delay(now()->addSeconds(5));
    }


    public function delete($moduleName = null, $id)
    {
        $data = $this->getItemById($id);

        $documentExists = $this->document->where('created_by', $id)->exists();

        if ($documentExists) {
            // dd('here');
            return   response()->json(['error' => 'Cannot delete as the users related documents exist'], 403);
            // throw new CustomExceptionHandler('hello');
        }
        $data->delete();
    }
}
