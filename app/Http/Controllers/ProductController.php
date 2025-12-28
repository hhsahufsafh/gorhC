<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductValidation;
use App\Http\Requests\UpdateProductValidation;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function store(ProductValidation $productValidation)
    {

        try {
            $product=Product::create($productValidation->except('imageURL'));
            $imageURL=Storage::putFile('/product',$productValidation->imageURL);
            $product->update(['imageURL' => $imageURL]);
            return  response()->json(['date'=>new ProductResource($product)]);
        }catch (\Exception $exception){
            return response()->json($exception->getMessage());
        }


    }


    public function index()
    {
        try {
            $products = Product::all();
            return response()->json([
                'data' => ProductResource::collection($products)
            ]);
        } catch (\Exception $exception) {
            return response()->json($exception->getMessage());
        }
    }


    public function show($id)
    {
        try {
            $product = Product::find($id);

            if(!$product){
                return response()->json('product not found',404);
            }
            return response()->json([
                'data' => new ProductResource($product)
            ]);
        } catch (\Exception $exception) {
            return response()->json($exception->getMessage());
        }
    }


    public function update(UpdateProductValidation $updateProductValidation, $id)
    {
        try {
            $product = Product::find($id);
            if(!$product){
                return response()->json('product not found',404);
            }
            $product->update($updateProductValidation->validate());



            return response()->json([
                'data' => new ProductResource($product),
                'message'=>"product updated successfuly"
            ]);
        } catch (\Exception $exception) {
            return response()->json($exception->getMessage());
        }
    }


    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);

            if ($product->imageURL && Storage::disk('public')->exists($product->imageURL)) {
                Storage::disk('public')->delete($product->imageURL);
            }

            $product->delete();

            return response()->json([
                'message' => 'Product deleted successfully'
            ]);
        } catch (\Exception $exception) {
            return response()->json($exception->getMessage());
        }
    }


}
