<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lookup;
use App\Models\MoneyTransfer;
use App\Services\Traits\Filter;
use App\Services\Traits\Search;
use App\Services\Traits\Sort;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class LookupController extends Controller
{
    use Sort;
    use Filter;
    use Search;

    /**
     * Display a listing of the resource.
     *
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {
        $lookups = Lookup::query();
        $lookups = $request->get('enable') ? $lookups->where('enable', 1) : $lookups;
        $lookups = $request->get('disable') ? $lookups->orWhere('enable', 0) : $lookups;

        $lookups = $this->search($lookups, ['id', 'type', 'value', 'slug', 'order']);
        if ($request->has('direction')) {
            $columns = $this->sortables($request);
            $lookups = $this->sort($lookups, $columns, $request->get('direction'));
        }

        $lookups = $lookups->orderBy('type', 'asc')->orderBy('value', 'asc')->paginate(100);

        $params = $request->all();
        $params['enable'] = $request->get('enable') == 'true' ? 'true' : '';
        $params['disable'] = $request->get('disable') == 'true' ? 'true' : '';
        return Inertia::render('Lookups/Index', [
            'lookups' => $lookups->withQueryString(),
            'params' => $params
        ]);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Inertia\Response
     */
    public function create()
    {
        return Inertia::render('Lookups/Create');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'type' => ['required', 'string'],
            'slug' => ['required', 'string'],
            'value' => ['required', 'string'],
            'order' => ['required', 'integer'],
            'enable' => ['required'],
        ]);
        Lookup::create($request->all());

        return Redirect::route('lookups.index')->with('success', 'Lookup created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Inertia\Response
     */
    public function edit($id)
    {
        $lookup = Lookup::find($id);
        return Inertia::render('Lookups/Create', [
            'lookup' => $lookup
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Lookup $lookup)
    {
        $this->validate($request, [
            'type' => ['required', 'string'],
            'slug' => ['required', 'string'],
            'value' => ['required', 'string'],
            'order' => ['required', 'integer'],

        ]);

        $lookup->update($request->all());

        return redirect()->route('lookups.index')->with('success', 'Lookup updated successfully.');
    }

    /**
     * @param Lookup $lookup
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function destroy(Request $request, Lookup $lookup)
    {
        if (!$lookup->moneyTransferBank && !$lookup->moneyTransferReason &&
            !$lookup->moneyTransferRelation && !$lookup->moneyTransferTitle &&
            !$lookup->moneyTransferType && !$lookup->moneyTransferRelTitle &&
            !$lookup->customerTitle) {
            $lookup->delete();

            return redirect()->route('lookups.index')->with('success', 'Lookup delete successfully.');
        } else {
            return redirect()->route('lookups.index')->with('is_disable',0);

        }
    }

    public function sortables(Request $request)
    {
        $sorts = [];
        foreach (['id', 'type', 'value', 'slug', 'order'] as $sort) {
            if ($request->get($sort)) {
                $sorts[] = $sort;
            }
        }

        return $sorts;
    }
}
