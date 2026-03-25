<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestRequest as ReqRequest;
use App\Http\Requests\StatusRequest;
use App\Models\Request as ReqModel;
use App\Models\User;
use App\RequestStatus;
use App\Services\RequestService;
use App\UserRole;
use Illuminate\Support\Arr;

class RequestController extends Controller
{
    public function __construct(
        private RequestService $requestService,
    ) {}

    public function index(StatusRequest $request)
    {
        $data = $request->validated();
        $title = 'Заявки';
        
        $selectedStatus = Arr::get($data, 'status', '');
        $masters = User::where('role', UserRole::Master)->get();

        $filterStatuses = RequestStatus::values();
        $requests = $this->requestService->getForDispatcher($selectedStatus ?: null)->paginate(10);

        $statuses = RequestStatus::values();

        return view('requests.index', compact('requests', 'title',  'statuses', 'filterStatuses', 'selectedStatus', 'masters'));
    }

    public function my()
    {
        $title = 'Мои заявки';
        $user = auth()->user();

        $requests = $this->requestService->getForMaster($user)->paginate(10);

        $statuses = [RequestStatus::Assigned->value, RequestStatus::InProgress->value, RequestStatus::Done->value];

        return view('requests.index', compact('requests', 'title', 'statuses'));
    }

    public function create()
    {
        $title = 'Создание заявки';
        $method = 'POST';
        $route = route('dashboard.requests.store');
        
        return view('requests.edit', compact('title',  'route', 'method'));
    }

    public function store(ReqRequest $request)
    {
        $data = $request->validated();
        $createdRequest = $this->requestService->create($data);

        $queryParams = request('query_params', []);

        return redirect()->route('dashboard.requests.index', $queryParams)->with('success', 'Заявка №'.$createdRequest->id.' успешно создана');
    }

    public function edit(ReqModel $request)
    {
        $title = 'Редактирование заявки';
        $route = route('dashboard.requests.update', $request->id);        
        $method = 'PUT';

        return view('requests.edit', compact('request', 'title', 'route',  'method'));
    }

    public function update($id, StatusRequest $requestRequest)
    {
        $request = ReqModel::findOrFail($id);
        $data = $requestRequest->validated();

        $user = auth()->user();

        $updated = $this->requestService->update($request, $data, $user);

        if (!$updated) {
            return redirect()->back()->with('error', 'Не удалось взять заявку в работу.');
        }

        $queryParams = request('query_params', []);

        if ($user->role === UserRole::Master) {
            return redirect()->route('dashboard.requests.my', $queryParams)->with('success', 'Заявка №'.$request->id.' успешно сохранена');
        }

        return redirect()->route('dashboard.requests.index', $queryParams)->with('success', 'Заявка №'.$request->id.' успешно сохранена');
    }

    public function take($id)
    {
        $request = ReqModel::findOrFail($id);
        $user = auth()->user();

        if (!$this->requestService->take($request, $user)) {
            return redirect()->route('dashboard.requests.my')->with('error', 'Не удалось взять заявку в работу.');
        }

        return redirect()->route('dashboard.requests.my')->with('success', 'Заявка №'.$request->id.' взята в работу.');
    }

    public function complete($id)
    {
        $request = ReqModel::findOrFail($id);
        $user = auth()->user();

        if (!$this->requestService->complete($request, $user)) {
            return redirect()->back()->with('error', 'Не удалось завершить заявку.');
        }

        return redirect()->back()->with('success', 'Заявка №'.$request->id.' завершена.');
    }
}
