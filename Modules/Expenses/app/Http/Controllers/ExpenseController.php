<?php
namespace Modules\Expenses\App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Expenses\App\Http\Requests\StoreExpenseRequest;
use Modules\Expenses\App\Http\Requests\UpdateExpenseRequest;
use Modules\Expenses\App\Http\Resources\ExpenseCollection;
use Modules\Expenses\App\Http\Resources\ExpenseResource;
use Modules\Expenses\App\Services\ExpenseService;

class ExpenseController extends Controller
{
    public function __construct(private readonly ExpenseService $service) {}

    /**
     * List expenses (optional filters: category, from, to)
     */
    public function index(): ExpenseCollection
    {
        $page = (int) request('per_page', 15);
        $data = $this->service->list(
            category: request('category'),
            from: request('from'),
            to: request('to'),
            perPage: $page
        );

        return new ExpenseCollection($data);
    }

    /**
     * Create expense
     */
    public function store(StoreExpenseRequest $request): ExpenseResource
    {
        $expense = $this->service->create($request->validated());
        return (new ExpenseResource($expense))->additional(['message' => 'Expense created']);
    }

    /**
     * Show expense
     */
    public function show(string $id): ExpenseResource
    {
        return new ExpenseResource($this->service->show($id));
    }

    /**
     * Update expense
     */
    public function update(UpdateExpenseRequest $request, string $id): ExpenseResource
    {
        $expense = $this->service->update($id, $request->validated());
        return (new ExpenseResource($expense))
            ->additional(['message' => 'Expense updated']);
    }

    /**
     * Delete expense
     */
    public function destroy(string $id)
    {
        $this->service->delete($id);
        return response()->json(['message' => 'Expense deleted'], Response::HTTP_NO_CONTENT);
    }
}
