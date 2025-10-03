<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BrandController extends Controller
{
    //index
    public function index()
    {
        $brands = Brand::isActive()
        ->withProduct()
        ->latest()
        ->get();

        $data = [
            'status' => true,
            'message' => 'Brand retrieved successfully',
            'data' => $brands
        ];

        return response()->json($data);
    }

    // store
    public function store(Request $request)
    {
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo_url' => 'required|string',
            'brand_id' => 'required|integer|exists:brands,id',
            'is_active' => 'boolean'
        ]);

        // dd($validator->errors());

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        $brand = Brands::create($request->all());

        $data = [
            'status' => true,
            'message' => 'Brand created successfully',
            'data' => $brand
        ];

        return response()->json($data, 201);
    }

    // update

    public function update(Request $request, $id)
    {
        if(!is_numeric($id)){
            return response()->json([
                'status' => false,
                'message' => 'Invalid Brand ID'
            ], 400);
        }


        $brand = Brand::find($id);

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Brand not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'logo_url' => 'sometimes|required|string',
            'brand_id' => 'sometimes|required|integer|exists:brands,id',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        $brand->update($request->all());

        $data = [
            'status' => true,
            'message' => 'Brand updated successfully',
            'data' => $brand
        ];

        return response()->json($data);
    }


    // delete
    public function destroy($id)
    {
        if(!is_numeric($id)){
            return response()->json([
                'status' => false,
                'message' => 'Invalid brand ID'
            ], 400);
        }

        $brand = Brand::find($id);

        if (!$brand) {
            return response()->json([
                'status' => false,
                'message' => 'Brand not found'
            ], 404);
        }

        $brand->delete();

        $data = [
            'status' => true,
            'message' => 'Brand deleted successfully'
        ];

        return response()->json($data);
    }


}