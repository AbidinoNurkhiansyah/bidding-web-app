<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

class QuotationController extends Controller
{
    protected $quotationService;

    public function __construct(\App\Services\QuotationService $quotationService)
    {
        $this->quotationService = $quotationService;
    }

    public function index(Request $request)
    {
        $viewType = $request->query('filter', 'open');
        $userId = Auth::id();

        // Special handling for legacy admin IDs that view all quotations
        $user = Auth::user();
        $isAdminView = in_array($userId, [9, 106, 108]) || ($user && $user->type === '1');

        $pendingCount = 0;
        if (!$isAdminView) {
            $pendingCount = \Illuminate\Support\Facades\Cache::remember('waiting_quo_count_' . $userId . '_user', 30, function () use ($userId) {
                return Product::where('bid_end_datetime', '<', now())
                    ->whereNotNull('id_winner')
                    ->where('id_winner', $userId)
                    ->where(function ($q) {
                        $q->whereNull('quotation_no')->orWhere('quotation_no', '');
                    })
                    ->count();
            });
        }
        if ($request->ajax()) {
            $input = $request->all();
            $result = $this->quotationService->getQuotationsForDataTables($input, $userId);
            return response()->json([
                'draw' => intval($request->input('draw')),
                'recordsTotal' => $result['recordsTotal'],
                'recordsFiltered' => $result['recordsFiltered'],
                'data' => $result['data'],
            ]);
        }

        // Get products won by user that need a quotation (for the modal)
        $products = collect();
        if (!$isAdminView) {
            $products = Product::whereDoesntHave('quotation')
                ->whereIn('status', ['OK', 'NEW'])
                ->where('id_winner', $userId)
                ->get();
        }

        return view('quotations.index', compact('viewType', 'pendingCount', 'products'));
    }

    public function exportQuotations(Request $request)
    {
        $viewType = $request->query('filter', 'open');
        $search = $request->query('search');

        $timestamp = now()->format('Y-m-d_H-i-s');
        return Excel::download(new \App\Exports\QuotationsExport($viewType, $search), "quotations-{$timestamp}.xlsx");
    }

    public function store(Request $request)
    {
        $request->validate([
            'quotation_no' => 'required|string',
            'product_ids' => 'required|array',
            'myfile' => 'required|file|mimes:pdf|max:10240', // 10MB limit
        ]);

        /** @var \App\Models\User $user */ // Added PHPDoc for $user
        $user = Auth::user();

        // Block Admin from uploading new quotations
        if ($user && $user->isAdmin()) {
            return back()->with('error', 'Administrator is not allowed to upload quotations.');
        }

        $userId = Auth::id();
        $file = $request->file('myfile');

        // Generate random unique filename
        $extension = $file->getClientOriginalExtension();
        $fileName = 'QUO-' . time() . '-' . \Illuminate\Support\Str::random(10) . '.' . $extension;

        // Store file in public/quotation
        $file->move(public_path('quotation'), $fileName);

        DB::transaction(function () use ($request, $userId, $fileName) {
            // Create Quotation Record
            $quotationData = [
                'Id_user' => $userId,
                'quotation_no' => $request->quotation_no,
                'u_files' => $fileName,
                'status' => 'NEW',
                'date_created' => now(),
            ];

            // Handle PO No if provided
            if ($request->has('po_no')) {
                $quotationData['po_no'] = $request->po_no;
            }

            // Handle PO File if provided
            if ($request->hasFile('po_file')) {
                $poFile = $request->file('po_file');
                $poExt = $poFile->getClientOriginalExtension();
                $poName = 'PO-' . time() . '-' . \Illuminate\Support\Str::random(10) . '.' . $poExt;
                $poFile->move(public_path('po'), $poName);
                $quotationData['poFiles'] = $poName;
            }

            Quotation::create($quotationData);

            // Update Products
            Product::whereIn('id', $request->product_ids)
                ->update([
                    'quotation_no' => $fileName,
                    'quo_temp' => $request->quotation_no,
                ]);
        });

        // Clear navigation cache
        Cache::forget('waiting_quo_count_' . $userId . '_user');
        Cache::forget('waiting_quo_count_' . $userId . '_admin');
        Cache::forget('waiting_quotation_count_admin');

        return redirect()->route('quotations.index')->with('success', 'Quotation uploaded successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quotation_no' => 'required|string',
            'product_ids' => 'nullable|array',
            'myfile' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $quotation = Quotation::findOrFail($id);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isAdmin = in_array(Auth::id(), [9, 106, 108]) || ($user && $user->type === '1');

        if ($quotation->Id_user != Auth::id() && !$isAdmin) {
            abort(403);
        }

        $userId = $quotation->Id_user; // Keep the original owner
        if ($isAdmin && $request->has('Id_user')) {
            $userId = $request->Id_user;
        }

        $oldFileName = $quotation->u_files;
        $fileName = $oldFileName;

        if ($request->hasFile('myfile')) {
            $file = $request->file('myfile');
            // Delete old file if exists
            $oldPath = public_path('quotation/' . $oldFileName);
            if ($oldFileName && file_exists($oldPath)) {
                unlink($oldPath);
            }

            // Generate random unique filename
            $extension = $file->getClientOriginalExtension();
            $fileName = 'QUO-' . time() . '-' . \Illuminate\Support\Str::random(10) . '.' . $extension;
            $file->move(public_path('quotation'), $fileName);
        }

        DB::transaction(function () use ($request, $quotation, $fileName, $oldFileName, $isAdmin) {
            // 1. Unlink Old Products ONLY if we are providing a new set of IDs (Vendor mode)
            if ($request->has('product_ids') && $oldFileName) {
                Product::where('quotation_no', $oldFileName)
                    ->update(['quotation_no' => '', 'quo_temp' => '']);
            }

            // 2. Prepare and Apply Quotation updates
            $updateData = ['quotation_no' => $request->quotation_no, 'u_files' => $fileName];
            if ($isAdmin) {
                if ($request->has('status')) $updateData['status'] = $request->status;
                if ($request->has('po_no')) $updateData['po_no'] = $request->po_no;
                if ($request->has('PR_No')) $updateData['PR_No'] = $request->PR_No;
                if ($request->hasFile('po_file')) {
                    $poFile = $request->file('po_file');
                    $poName = 'PO-' . time() . '-' . \Illuminate\Support\Str::random(10) . '.' . $poFile->getClientOriginalExtension();
                    $poFile->move(public_path('po'), $poName);
                    $updateData['poFiles'] = $poName;
                }
            }
            $quotation->update($updateData);

            // 3. Link or Update Products
            if ($request->has('product_ids')) {
                Product::whereIn('id', $request->product_ids)
                    ->update(['quotation_no' => $fileName, 'quo_temp' => $request->quotation_no]);
            } else {
                // Propagate changes to products currently linked to this quotation file
                Product::where('quotation_no', $oldFileName)
                    ->update(['quotation_no' => $fileName, 'quo_temp' => $request->quotation_no]);
            }
        });

        Cache::forget('waiting_quo_count_' . $userId . '_user');
        Cache::forget('waiting_quo_count_' . $userId . '_admin');
        Cache::forget('waiting_quotation_count_admin');

        return redirect()->route('quotations.index')->with('success', 'Quotation updated successfully.');
    }

    public function destroy(Quotation $quotation)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();

        // Regular users can only delete 'NEW' quotations. Admin can delete regardless of status.
        if (!$isAdmin && $quotation->status !== 'NEW') {
            return back()->with('error', 'Cannot delete a quotation that is already processed.');
        }

        if ($quotation->Id_user != Auth::id() && !$isAdmin) {
            return abort(403);
        }

        // Delete file
        $filePath = public_path('quotation/' . $quotation->u_files);
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Reset product fields linked to this quotation file
        Product::where('quotation_no', $quotation->u_files)
            ->update([
                'quotation_no' => '',
                'quo_temp' => '',
            ]);

        $quotation->delete();

        // Clear navigation cache
        Cache::forget('waiting_quo_count_' . Auth::id() . '_user');
        Cache::forget('waiting_quo_count_' . Auth::id() . '_admin');
        Cache::forget('waiting_quotation_count_admin');

        return redirect()->route('quotations.index')->with('success', 'Quotation deleted successfully.');
    }
}
