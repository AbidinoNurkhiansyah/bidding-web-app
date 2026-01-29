<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class QuotationController extends Controller
{
    public function index(Request $request)
    {
        $viewType = $request->query('filter', 'open');
        $userId = Auth::id();

        $pendingCount = Product::where('id_winner', $userId)
            ->where('bid_end_datetime', '<', now())
            ->whereDoesntHave('quotation')
            ->whereIn('status', ['OK', 'NEW'])
            ->count();

        // Special handling for legacy admin IDs that view all quotations
        $user = Auth::user();
        $isAdminView = in_array($userId, [9, 106, 108]) || ($user && $user->type === '1');
        $query = Quotation::query();

        if (!$isAdminView) {
            $query->where('Id_user', $userId);
        }

        if ($viewType === 'open') {
            $query->where(function ($q) {
                $q->whereRaw('UPPER(status) != ?', ['CLOSED'])
                    ->orWhereNull('status');
            });
        } elseif ($viewType === 'closed') {
            $query->whereRaw('UPPER(status) = ?', ['CLOSED']);
        }

        $quotations = $query->with(['products', 'user'])->orderBy('date_created', 'desc')->get();

        // Get products won by user that need a quotation (for the modal)
        $products = Product::where('id_winner', $userId)
            ->whereDoesntHave('quotation')
            ->whereIn('status', ['OK', 'NEW'])
            ->get();

        return view('quotations.index', compact('quotations', 'viewType', 'pendingCount', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'quotation_no' => 'required|string',
            'product_ids' => 'required|array',
            'myfile' => 'required|file|mimes:pdf|max:10240', // 10MB limit
        ]);

        $userId = Auth::id();
        $file = $request->file('myfile');

        // Generate random unique filename
        $extension = $file->getClientOriginalExtension();
        $fileName = 'QUO-' . time() . '-' . \Illuminate\Support\Str::random(10) . '.' . $extension;

        // Store file in public/quotation
        $file->move(public_path('quotation'), $fileName);

        DB::transaction(function () use ($request, $userId, $fileName) {
            // Create Quotation Record
            Quotation::create([
                'Id_user' => $userId,
                'quotation_no' => $request->quotation_no,
                'u_files' => $fileName,
                'status' => 'NEW',
                'date_created' => now(),
            ]);

            // Update Products
            Product::whereIn('id', $request->product_ids)
                ->update([
                    'quotation_no' => $fileName,
                    'quo_temp' => $request->quotation_no,
                ]);
        });

        // Clear navigation cache for the user
        Cache::forget('waiting_quotation_count_' . $userId);

        return redirect()->route('quotations.index')->with('success', 'Quotation uploaded successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quotation_no' => 'required|string',
            'product_ids' => 'required|array',
            'myfile' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $quotation = Quotation::findOrFail($id);

        if ($quotation->Id_user != Auth::id()) {
            abort(403);
        }

        $userId = Auth::id();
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

        DB::transaction(function () use ($request, $quotation, $fileName, $oldFileName) {
            // 1. Unlink Old Products using the OLD filename
            if ($oldFileName) {
                Product::where('quotation_no', $oldFileName)
                    ->update([
                        'quotation_no' => '',
                        'quo_temp' => '',
                    ]);
            }

            // 2. Update Quotation record
            $quotation->update([
                'quotation_no' => $request->quotation_no,
                'u_files' => $fileName,
            ]);

            // 3. Link New Products
            Product::whereIn('id', $request->product_ids)
                ->update([
                    'quotation_no' => $fileName,
                    'quo_temp' => $request->quotation_no,
                ]);
        });

        Cache::forget('waiting_quotation_count_' . $userId);

        return redirect()->route('quotations.index')->with('success', 'Quotation updated successfully.');
    }

    public function destroy(Quotation $quotation)
    {
        // Only allow deleting NEW status
        if ($quotation->status !== 'NEW') {
            return back()->with('error', 'Cannot delete a quotation that is already processed.');
        }

        if ($quotation->Id_user != Auth::id()) {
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

        // Clear navigation cache for the user
        Cache::forget('waiting_quotation_count_' . Auth::id());

        return redirect()->route('quotations.index')->with('success', 'Quotation deleted successfully.');
    }
}
