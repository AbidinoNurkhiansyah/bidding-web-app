<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{
    public function index(Request $request)
    {
        $viewType = $request->query('filter', 'open');
        $userId = Auth::id();

        // Count pending products (won but no quotation)
        $pendingCount = Product::where('id_winner', $userId)
            ->where('bid_end_datetime', '<', now())
            ->where(function ($q) {
                $q->whereNull('quo_temp')->orWhere('quo_temp', '');
            })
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

        $quotations = $query->orderBy('date_created', 'desc')->get();

        // Get products won by user that need a quotation (for the modal)
        $products = Product::where('id_winner', $userId)
            ->where(function ($q) {
                $q->whereNull('quotation_no')->orWhere('quotation_no', '');
            })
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

        // Clean filename like the legacy code
        $originalName = $file->getClientOriginalName();
        $fileName = str_replace(' ', '', $originalName);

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

        return redirect()->route('quotations.index')->with('success', 'Quotation uploaded successfully.');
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
                'quotation_no' => null,
                'quo_temp' => null,
            ]);

        $quotation->delete();

        return redirect()->route('quotations.index')->with('success', 'Quotation deleted successfully.');
    }
}
