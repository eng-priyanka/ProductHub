<?php

namespace App\Http\Controllers;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller 
{
    /**
     * Show Products List on Dashboard
     */
    public function index() {
        $products = Product::with('categories')->paginate(2);
        return view('welcome', compact('products'));
    }

    /**
     * Remove product on Frontend
     */
    public function list()
    {
        $products = Product::with('categories')->paginate(12);
        $categories = Category::all();
        return view('product.list', compact('products','categories'));
    }


    /**
     * Show Product Form
     */
    public function create() {
        $categories = Category::all();
        return view('product.create', compact('categories'));
    }

    /**
     * Submit Product Form
     */
    public function store(Request $request) {
        $request->validate([
            'title' => 'required',
            'cost' => 'required|numeric',
            'image' => 'required|image',
            'categories' => 'required|array',
        ]);

        $image = $request->file('image');
        $filename = time().'.'.$image->getClientOriginalExtension();

        $image->move(public_path('images/org'), $filename);
        Image::make(public_path('images/org/'.$filename))
            ->resize(300, 300)
            ->save(public_path('images/thumb/'.$filename));

        $product = Product::create([
            'title' => $request->title,
            'cost' => $request->cost,
            'image' => $filename
        ]);

        $product->categories()->attach($request->categories);

        return redirect()->route('welcome')->with('success', 'Product created.');
    }

    /**
     * Export Data in CSV Format
     */
    public function export(){
        $products = Product::with('categories')->get();
        $csvData = [];

        $csvData[] = ['ID', 'Title', 'Cost', 'Categories', 'Image URL'];

        foreach ($products as $product) {
            $imageUrl = $product->image 
                ? asset('images/thumb/' . $product->image) 
                : 'N/A';

            $csvData[] = [
                $product->id,
                $product->title,
                $product->cost,
                $product->categories->pluck('name')->implode(', ') ?: 'N/A',
                $imageUrl,
            ];
        }

        $filename = 'products_' . date('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'r+');
        foreach ($csvData as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $csvOutput = stream_get_contents($handle);
        fclose($handle);

        return Response::make($csvOutput, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ]);
    }

    /**
     * Import Data in CSV Format
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('file');
        $handle = fopen($file, 'r');
        $header = fgetcsv($handle); 

        while (($data = fgetcsv($handle, 1000, ',')) !== false) {
            $title = $data[0];
            $cost = $data[1];
            $categoryNames = explode(',', $data[2]);
            $image = $data[3];

            $product = Product::create([
                'title' => $title,
                'cost' => $cost,
                'image' => $image,
            ]);

            $categoryIds = [];
            foreach ($categoryNames as $catName) {
                $catName = trim($catName);
                $category = Category::firstOrCreate(['name' => $catName]);
                $categoryIds[] = $category->id;
            }

            $product->categories()->attach($categoryIds); // Many-to-many sync
        }

        fclose($handle);

        return back()->with('success', 'CSV Imported Successfully!');
    }
}
