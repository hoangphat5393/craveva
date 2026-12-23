<?php

namespace App\Http\Controllers;

use App\Contracts\PricingResolverContract;
use App\DataTables\ProductsDataTable;
use App\Helper\Reply;
use App\Http\Requests\Admin\Employee\ImportProcessRequest;
use App\Http\Requests\Admin\Employee\ImportRequest;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Imports\ProductImport;
use App\Jobs\ImportProductChunkJob;
use App\Models\Order;
use App\Models\OrderCart;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\Tax;
use App\Models\UnitType;
use App\Services\ProductCatalogService;
use App\Traits\ImportExcel;
use Froiden\RestAPI\Exceptions\RelatedResourceNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

class ProductController extends AccountBaseController
{
    use ImportExcel;

    public function __construct()
    {
        parent::__construct();
        $this->pageTitle = 'app.menu.products';
        $this->middleware(
            function ($request, $next) {
                in_array('client', user_roles()) ? abort_403(! (in_array('orders', $this->user->modules) && user()->permission('add_order') == 'all')) : abort_403(! in_array('products', $this->user->modules));

                return $next($request);
            }
        );
    }

    /**
     * @return mixed|void
     */
    public function index(ProductsDataTable $dataTable)
    {
        $viewPermission = user()->permission('view_product');
        abort_403(! in_array($viewPermission, ['all', 'added']));

        if (config('ui.vue_modules.product') && ! request()->ajax()) {
            return $this->renderVueIndex($viewPermission);
        }

        if (app(ProductCatalogService::class)->shouldRedirectStaffToPurchaseProducts(request())) {
            return redirect()->route('purchase-products.index');
        }

        $productDetails = [];
        $productDetails = OrderCart::all();
        $this->productDetails = $productDetails;

        $this->totalProducts = Product::count();
        $this->cartProductCount = OrderCart::where('client_id', user()->id)->sum('quantity');

        $this->categories = ProductCategory::all();
        $this->subCategories = ProductSubCategory::all();
        $this->unitTypes = UnitType::all();

        return $dataTable->render('products.index', $this->data);
    }

    /**
     * Render Inertia Vue 3 product index page when feature flag is enabled.
     */
    private function renderVueIndex(string $viewPermission): \Inertia\Response
    {
        $search = trim((string) request('search', ''));
        $categoryId = trim((string) request('category_id', ''));

        $products = Product::with(['category:id,category_name', 'unit:id,unit_type'])
            ->when($viewPermission === 'added', fn ($q) => $q->where('added_by', user()->id))
            ->when($categoryId !== '', fn ($q) => $q->where('category_id', $categoryId))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (Product $product) => [
                'id' => $product->id,
                'sku' => $product->sku ?: '--',
                'name' => $product->name,
                'category_name' => $product->category?->category_name ?? '--',
                'unit_name' => $product->unit?->unit_type ?? '--',
                'price' => $product->price,
                'allow_purchase' => (bool) $product->allow_purchase,
            ]);

        return Inertia::render('Company/Products/Index', [
            'products' => $products,
            'filters' => [
                'search' => $search,
                'category_id' => $categoryId,
            ],
            'categories' => ProductCategory::all(['id', 'category_name']),
            'permissions' => [
                'can_add' => in_array(user()->permission('add_product'), ['all', 'added']),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $this->pageTitle = __('app.menu.addProducts');

        $this->addPermission = user()->permission('add_product');
        abort_403(! in_array($this->addPermission, ['all', 'added']));

        if (app(ProductCatalogService::class)->shouldRedirectStaffToPurchaseProducts(request()) && Route::has('purchase-products.create')) {
            return redirect()->route('purchase-products.create');
        }
        $this->taxes = Tax::all();
        $this->categories = ProductCategory::all();

        $product = new Product;

        $this->unit_types = UnitType::all();

        $getCustomFieldGroupsWithFields = $product->getCustomFieldGroupsWithFields();

        if ($getCustomFieldGroupsWithFields) {
            $this->fields = $getCustomFieldGroupsWithFields->fields;
        }
        $this->view = 'products.ajax.create';

        if (request()->ajax()) {
            return $this->returnAjax($this->view);
        }

        return view('products.create', $this->data);
    }

    /**
     * @return void
     */
    public function store(StoreProductRequest $request)
    {
        $this->addPermission = user()->permission('add_product');
        abort_403(! in_array($this->addPermission, ['all', 'added']));

        $catalog = app(ProductCatalogService::class);
        $product = new Product;
        $catalog->fillSharedAttributes($product, $request);
        $product->price = $request->price;
        $product->unit_id = $request->unit_type;
        $catalog->handleDownloadableFile($product, $request);

        $product->save();

        // To add custom fields data
        $catalog->syncCustomFields($product, $request);

        $redirectUrl = urldecode($request->redirect_url);

        if ($redirectUrl == '') {
            $redirectUrl = route('products.index');
        }

        if ($request->add_more == 'true') {
            $html = $this->create();

            return Reply::successWithData(__('messages.recordSaved'), ['html' => $html, 'add_more' => true, 'productID' => $product->id, 'defaultImage' => $request->default_image ?? 0]);
        }

        return Reply::successWithData(__('messages.recordSaved'), ['redirectUrl' => $redirectUrl, 'productID' => $product->id, 'defaultImage' => $request->default_image ?? 0]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $this->product = Product::with('category', 'subCategory')->findOrFail($id)->withCustomFields();
        $this->viewPermission = user()->permission('view_product');
        abort_403(! ($this->viewPermission == 'all' || ($this->viewPermission == 'added' && $this->product->added_by == user()->id)));

        $this->taxes = Tax::withTrashed()->get();
        $this->pageTitle = $this->product->name;

        $this->taxValue = '';
        $taxes = [];

        foreach ($this->taxes as $tax) {
            if ($this->product && isset($this->product->taxes) && array_search($tax->id, json_decode($this->product->taxes)) !== false) {
                $taxes[] = $tax->tax_name.' : '.$tax->rate_percent.'%';
            }
        }

        $this->taxValue = implode(', ', $taxes);

        $getCustomFieldGroupsWithFields = $this->product->getCustomFieldGroupsWithFields();

        if ($getCustomFieldGroupsWithFields) {
            $this->fields = $getCustomFieldGroupsWithFields->fields;
        }

        $this->view = 'products.ajax.show';

        if (request()->ajax()) {
            return $this->returnAjax($this->view);
        }

        return view('products.create', $this->data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $this->product = Product::findOrFail($id)->withCustomFields();

        $this->editPermission = user()->permission('edit_product');
        abort_403(! ($this->editPermission == 'all' || ($this->editPermission == 'added' && $this->product->added_by == user()->id)));

        if (app(ProductCatalogService::class)->shouldRedirectStaffToPurchaseProducts(request()) && Route::has('purchase-products.edit')) {
            return redirect()->route('purchase-products.edit', [$this->product->id]);
        }

        $this->taxes = Tax::all();
        $this->categories = ProductCategory::all();
        $this->unit_types = UnitType::all();
        $this->subCategories = ! is_null($this->product->sub_category_id) ? ProductSubCategory::where('category_id', $this->product->category_id)->get() : [];
        $this->pageTitle = __('app.update').' '.__('app.menu.products');

        $images = [];

        if (isset($this->product) && isset($this->product->files)) {
            foreach ($this->product->files as $file) {
                $image['id'] = $file->id;
                $image['name'] = $file->filename;
                $image['hashname'] = $file->hashname;
                $image['file_url'] = $file->file_url;
                $image['size'] = $file->size;
                $images[] = $image;
            }
        }

        $this->images = json_encode($images);

        $getCustomFieldGroupsWithFields = $this->product->getCustomFieldGroupsWithFields();

        if ($getCustomFieldGroupsWithFields) {
            $this->fields = $getCustomFieldGroupsWithFields->fields;
        }

        $this->view = 'products.ajax.edit';

        if (request()->ajax()) {
            return $this->returnAjax($this->view);
        }

        return view('products.create', $this->data);
    }

    /**
     * @param  int  $id
     * @return array|void
     *
     * @throws RelatedResourceNotFoundException
     */
    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::findOrFail($id)->withCustomFields();
        $this->editPermission = user()->permission('edit_product');

        abort_403(! ($this->editPermission == 'all' || ($this->editPermission == 'added' && $product->added_by == user()->id)));

        $catalog = app(ProductCatalogService::class);
        $catalog->fillSharedAttributes($product, $request);
        $product->price = $request->price;
        $product->unit_id = $request->unit_type;
        $catalog->handleDownloadableFile($product, $request, isUpdate: true);

        // change default image
        if (! request()->hasFile('file')) {
            $product->default_image = request()->default_image;
        }

        $product->save();

        // To add custom fields data
        $catalog->syncCustomFields($product, $request);

        return Reply::successWithData(__('messages.updateSuccess'), ['redirectUrl' => route('products.index'), 'defaultImage' => $request->default_image ?? 0]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $products = Product::findOrFail($id);
        $this->deletePermission = user()->permission('delete_product');
        abort_403(! ($this->deletePermission == 'all' || ($this->deletePermission == 'added' && $products->added_by == user()->id)));

        $products->delete();

        return Reply::successWithData(__('messages.deleteSuccess'), ['redirectUrl' => route('products.index')]);
    }

    /**
     * XXXXXXXXXXX
     *
     * @return array
     */
    public function applyQuickAction(Request $request)
    {
        switch ($request->action_type) {
            case 'delete':
                $this->deleteRecords($request);

                return Reply::success(__('messages.deleteSuccess'));
            case 'change-purchase':
                $this->allowPurchase($request);

                return Reply::success(__('messages.updateSuccess'));
            default:
                return Reply::error(__('messages.selectAction'));
        }
    }

    protected function deleteRecords($request)
    {
        abort_403(user()->permission('delete_product') != 'all');

        Product::whereIn('id', explode(',', $request->row_ids))->forceDelete();
    }

    protected function allowPurchase($request)
    {
        abort_403(user()->permission('edit_product') != 'all');

        Product::whereIn('id', explode(',', $request->row_ids))->update(['allow_purchase' => $request->status]);
    }

    public function addCartItem(Request $request)
    {
        $newItem = $request->productID;

        $orderExist = OrderCart::where('product_id', '=', $newItem)->where('client_id', user()->id)->exists();
        $quantity = 1;

        if ($orderExist == true) {
            $orderCartUpdate = OrderCart::where('product_id', '=', $newItem)->where('client_id', user()->id)->first();

            $quantity = ($request->has('quantity')) ? $request->quantity : $orderCartUpdate->quantity + 1;

            $unitPrice = $orderCartUpdate->unit_price;

            if (in_array('client', user_roles())) {
                $unitPrice = app(PricingResolverContract::class)->resolveUnitPrice(
                    (int) $newItem,
                    (int) user()->id,
                    (float) $quantity,
                    (float) $unitPrice
                );
            }

            OrderCart::where('product_id', '=', $newItem)->where('client_id', user()->id)->update(
                [
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'amount' => $unitPrice * $quantity,
                ]
            );
            $productDetails = OrderCart::where('product_id', '=', $newItem)->where('client_id', user()->id)->first();
        } else {
            $productDetails = Product::where('id', $newItem)->first();

            if (! $productDetails) {
                return response(Reply::error(__('messages.productNotFound')));
            }

            $price = $productDetails->price ?? 0;

            if (in_array('client', user_roles())) {
                $price = app(PricingResolverContract::class)->resolveUnitPrice(
                    (int) $productDetails->id,
                    (int) user()->id,
                    (float) $quantity,
                    (float) $price
                );
            }

            $product = new OrderCart;
            $product->product_id = $productDetails->id;
            $product->client_id = user()->id;
            $product->item_name = $productDetails->name;
            $product->description = $productDetails->description;
            $product->type = 'item';
            $product->quantity = $quantity;
            $product->unit_price = $price;
            $product->amount = $price * $quantity;
            $product->taxes = $productDetails->taxes;
            $product->unit_id = $productDetails->unit_id;
            $product->hsn_sac_code = $productDetails->hsn_sac_code;
            $product->save();
            $productDetails = $product;
        }

        $cartProduct = OrderCart::where('client_id', user()->id)->sum('quantity');

        return response(Reply::successWithData(__('messages.recordSaved'), ['status' => 'success', 'cartProduct' => $cartProduct, 'productItems' => $productDetails]));
    }

    public function removeCartItem(Request $request, $id)
    {
        if ($request->type == 'all_data') {

            $products = OrderCart::where('client_id', $id)->delete();
            $productDetails = OrderCart::where('client_id', $id)->count();
        } else {

            $products = OrderCart::findOrFail($id);
            $products->delete();

            $productDetails = OrderCart::where('id', $id)->where('client_id', user()->id)->get();
        }

        return response(Reply::successWithData(__('messages.deleteSuccess'), ['status' => 'success', 'productItems' => $productDetails]))->cookie('productDetails', json_encode($productDetails));
    }

    public function emptyCart()
    {

        $this->view = 'products.ajax.empty_cart';

        if (request()->ajax()) {
            return $this->returnAjax($this->view);
        }

        return view('products.create', $this->data);
    }

    public function cart(Request $request)
    {
        abort_403(! in_array('client', user_roles()));

        $this->lastOrder = Order::lastOrderNumber() + 1;
        $this->invoiceSetting = invoice_setting();
        $this->taxes = Tax::all();

        $this->products = OrderCart::where('client_id', '=', user()->id)->get();

        $this->view = 'products.ajax.cart';

        if (request()->ajax()) {
            return $this->returnAjax($this->view);
        }

        return view('products.create', $this->data);
    }

    public function allProductOption()
    {
        $products = Product::all();

        $option = '';

        foreach ($products as $item) {
            $option .= '<option data-content="'.$item->name.'" value="'.$item->id.'"> '.$item->name.'</option>';
        }

        return Reply::dataOnly(['products' => $option]);
    }

    public function importProduct()
    {
        $this->pageTitle = __('app.importExcel').' '.__('app.menu.product');

        $this->addPermission = user()->permission('add_product');
        abort_403(! in_array($this->addPermission, ['all', 'added']));

        $this->view = 'products.ajax.import';

        if (request()->ajax()) {
            return $this->returnAjax($this->view);
        }

        return view('products.create', $this->data);
    }

    public function importStore(ImportRequest $request)
    {
        $this->addPermission = user()->permission('add_product');
        abort_403(! in_array($this->addPermission, ['all', 'added']));

        $rvalue = $this->importFileProcess($request, ProductImport::class);

        if ($rvalue == 'abort') {
            return Reply::error(__('messages.abortAction'));
        }

        $this->data['originalImportFilename'] = $request->import_file->getClientOriginalName();
        $this->data['unitTypes'] = UnitType::orderBy('id')->get();

        $view = view('products.ajax.import_progress', $this->data)->render();

        return Reply::successWithData(__('messages.importUploadSuccess'), ['view' => $view]);
    }

    public function importProcess(ImportProcessRequest $request)
    {
        $this->addPermission = user()->permission('add_product');
        abort_403(! in_array($this->addPermission, ['all', 'added']));

        // Default chunk 100: fewer jobs, less SKU load + queue overhead (see PRODUCT_IMPORT_SLOWNESS_ANALYSIS).
        // Override via request chunk_size if needed.
        $chunkSize = $request->filled('chunk_size') ? (int) $request->chunk_size : 100;
        $options = ['default_unit_id' => $request->input('default_unit_id') ? (int) $request->input('default_unit_id') : null];
        $batch = $this->importJobProcessChunked($request, ProductImport::class, ImportProductChunkJob::class, $chunkSize, $options);
        $batchId = data_get($batch, 'id');
        if ($batchId) {
            Cache::put('import_metrics_'.$batchId, [
                'created' => 0,
                'updated' => 0,
                'skipped' => 0,
                'skipped_missing_required' => 0,
                'invalid_status' => 0,
            ], now()->addHours(12));
        }

        return Reply::successWithData(__('messages.importProcessStart'), ['batch' => $batch]);
    }
}
