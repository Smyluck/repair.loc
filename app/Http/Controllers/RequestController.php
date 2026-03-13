<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestRequest as ReqRequest;
use App\Models\Request as ReqModel;
use App\Models\User;
use App\RequestStatus;
use App\UserRole;

class RequestController extends Controller
{
    public function index()
    {
        $title = 'Заявки';
        $user = auth()->user();
        $requests = ReqModel::with('assignedMaster')->orderBy('created_at', 'desc')->paginate(10);

        return view('requests.index', compact('requests', 'title', 'user'));
    }

    public function my()
    {
        $title = 'Мои заявки';
        $user = auth()->user();
        $requests = ReqModel::where('assignedTo', $user->id)
            ->with('assignedMaster')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('requests.index', compact('requests', 'title', 'user'));
    }

    public function create()
    {
        $title = 'Создание заявки';
        $masters = User::where('role', UserRole::Master->value)->orderBy('name')->get();
        $statuses = RequestStatus::values();

        $route = route('dashboard.requests.store');
        $user = auth()->user();

        return view('requests.edit', compact('title', 'user', 'masters', 'statuses', 'route'));
    }

    public function store(ReqRequest $request)
    {
        $data = $request->validated();
        $createdRequest = ReqModel::create($data);

        return redirect()->route('dashboard.requests.index')->with('success', 'Заявка №'.$createdRequest->id.' успешно создана');
    }

    public function edit(ReqModel $request)
    {
        $title = 'Редактирование заявки';
        $route = route('dashboard.requests.update', $request->id);
        $user = auth()->user();
        $masters = User::where('role', UserRole::Master->value)->orderBy('name')->get();
        $statuses = RequestStatus::values();

        return view('requests.edit', compact('request', 'title', 'masters', 'route', 'statuses', 'user'));
    }

    public function update(ReqModel $reqModel, ReqRequest $request)
    {
        $data = $request->validated();
        $reqModel->update($data);

        return redirect()->route('dashboard.requests.index')->with('success', 'Заявка №'.$reqModel->id.' успешно сохранена');
    }
}
