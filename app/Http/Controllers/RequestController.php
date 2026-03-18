<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestRequest as ReqRequest;
use App\Http\Requests\StatusRequest;
use App\Models\Request as ReqModel;
use App\Models\User;
use App\RequestStatus;
use App\UserRole;
use Illuminate\Support\Arr;

class RequestController extends Controller
{
    public function index(StatusRequest $request)
    {
        $data = $request->validated();
        $title = 'Заявки';
        $user = auth()->user();
        $selectedStatus = Arr::get($data, 'status', '');
        $masters = User::where('role', UserRole::Master)->get();

        $filterStatuses = RequestStatus::values();
        $requests = ReqModel::with('assignedMaster')
            ->when($selectedStatus !== '' && $selectedStatus !== null, function ($query) use ($selectedStatus) {
                return $query->where('status', $selectedStatus);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $statuses = [RequestStatus::New->value, RequestStatus::Assigned->value, RequestStatus::Canceled->value];

        return view('requests.index', compact('requests', 'title', 'user', 'statuses', 'filterStatuses', 'selectedStatus', 'masters'));
    }

    public function my()
    {
        $title = 'Мои заявки';
        $user = auth()->user();

        $requests = ReqModel::where('assignedTo', $user->id)
            ->with('assignedMaster')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $statuses = [RequestStatus::InProgress->value, RequestStatus::Done->value];

        return view('requests.index', compact('requests', 'title', 'user', 'statuses'));
    }

    public function create()
    {
        $title = 'Создание заявки';
        $method = 'POST';
        $route = route('dashboard.requests.store');
        $user = auth()->user();

        return view('requests.edit', compact('title', 'user', 'route', 'method'));
    }

    public function store(ReqRequest $request)
    {
        $data = $request->validated();
        $createdRequest = ReqModel::create($data);

        $queryParams = request('query_params', []);

        return redirect()->route('dashboard.requests.index', $queryParams)->with('success', 'Заявка №'.$createdRequest->id.' успешно создана');
    }

    public function edit(ReqModel $request)
    {
        $title = 'Редактирование заявки';
        $route = route('dashboard.requests.update', $request->id);
        $user = auth()->user();
        $method = 'PUT';

        return view('requests.edit', compact('request', 'title', 'route', 'user', 'method'));
    }

    public function update($id, StatusRequest $requestRequest)
    {
        $request = ReqModel::findOrFail($id);
        $data = $requestRequest->validated();
        $user = auth()->user();

        if ($user->role !== UserRole::Master) {
            // Admin can update any request
            $request->update($data);
        } else {
            // Master can only take unassigned requests or update their own
            $updated = ReqModel::where('id', $request->id)
                ->where(function ($q) use ($user) {
                    $q->where('assignedTo', null)
                        ->orWhere('assignedTo', $user->id);
                })
                ->update($data);

            if ($updated == 0) {
                return redirect()->back()->with('error', 'Заявка уже взята в работу другим мастером.');
            }
        }

        $queryParams = request('query_params', []);

        if ($user->role === UserRole::Master) {
            return redirect()->route('dashboard.requests.my', $queryParams)->with('success', 'Заявка №'.$request->id.' успешно сохранена');
        }

        return redirect()->route('dashboard.requests.index', $queryParams)->with('success', 'Заявка №'.$request->id.' успешно сохранена');
    }
}
