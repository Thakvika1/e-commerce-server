<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;

abstract class BaseApiCrudController extends Controller
{
    protected $service;
    protected string $storeRequest;
    protected string $updateRequest;

    public function index(Request $request)
    {
        try {
            $data = $this->service->paginate($request->per_page ?? 15);
            // ?? $this->service->index();

            return response()->json([
                'status' => 'success',
                'data' => $data
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // create data
    public function store()
    {
        $validated = app($this->storeRequest)->validated();

        // if has file image, store it in public disk and save the path to database
        if (app($this->storeRequest)->hasFile('image')) {
            $validated['image'] =  $validated['image']->store('products', 'public');
        }

        $data = $this->service->create($validated);

        try {
            return response()->json([
                'status' => 'success',
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }

    // detail data
    public function show($id = null)
    {
        try {
            return response()->json([
                'status' => 'success',
                'data' => $this->service->find($id)
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }

    // update data
    public function update($id)
    {
        try {
            $validated = app($this->updateRequest)->validated();

            return response()->json([
                'status' => 'success',
                'data' => $this->service->update($id, $validated)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }

    // delete data
    public function destroy($id)
    {
        $this->service->delete($id);
        return response()->json([
            'status' => 'success',
            'message' => 'Deleted successful',
        ]);
    }
}
