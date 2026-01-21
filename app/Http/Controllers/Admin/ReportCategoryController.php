<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportcategoryRequest;
use App\Http\Requests\StoreResidentRequest;
use App\Http\Requests\UpdateReportCategoryRequest;
use App\Interfaces\ReportCategoryRepositoryInterface;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert as Swal;

class ReportCategoryController extends Controller
{

    private ReportCategoryRepositoryInterface $reportCategory;

    public function __construct(ReportCategoryRepositoryInterface $reportCategory)
    {
        $this->reportCategory = $reportCategory;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = $this->reportCategory->getAllReportCategories();

        return view('pages.admin.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReportcategoryRequest $request)
    {
        $data = $request->validated();
        $data['image'] = $request->file('image')->store('assets/category/image', 'public');

        $this->reportCategory->createReportCategory($data);

        //alert
        Swal::success('Success', 'Report Category created successfully.')->timerProgressBar();
        return redirect()->route('admin.category.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = $this->reportCategory->findReportCategoryById($id);
        return view('pages.admin.category.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = $this->reportCategory->findReportCategoryById($id);
        
        return view('pages.admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReportCategoryRequest $request, string $id)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('assets/category/image', 'public');
        }

        $this->reportCategory->updateReportCategory($data, $id);

        //alert
        Swal::success('Success', 'Report Category updated successfully.')->timerProgressBar();
        return redirect()->route('admin.category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->reportCategory->deleteReportCategory($id);

        //alert
        Swal::success('Success', 'Report Category deleted successfully.')->timerProgressBar();
        return redirect()->route('admin.category.index');
    }
}
