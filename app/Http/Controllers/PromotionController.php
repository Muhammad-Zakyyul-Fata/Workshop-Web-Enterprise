<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PromotionController extends Controller
{
    private function checkAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Anda tidak memiliki akses sebagai admin.'
        );
    }

    public function index()
    {
        $this->checkAdmin();

        $promotions = DB::table('promotions')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        $this->checkAdmin();

        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->merge([
            'code' => trim($request->code ?? ''),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'code' => 'required|string|max:50|unique:promotions,code',
            'discount' => 'required|numeric|min:1|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'nullable|boolean',
        ]);

        DB::table('promotions')->insert([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'discount' => $validated['discount'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'is_active' => $request->boolean('is_active'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promo berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $this->checkAdmin();

        $promotion = DB::table('promotions')
            ->where('id', $id)
            ->first();

        abort_if(!$promotion, 404, 'Promo tidak ditemukan.');

        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(Request $request, $id)
    {
        $this->checkAdmin();

        $promotion = DB::table('promotions')
            ->where('id', $id)
            ->first();

        abort_if(!$promotion, 404, 'Promo tidak ditemukan.');

        $request->merge([
            'code' => trim($request->code ?? ''),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('promotions', 'code')->ignore($id),
            ],
            'discount' => 'required|numeric|min:1|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'nullable|boolean',
        ]);

        DB::table('promotions')
            ->where('id', $id)
            ->update([
                'name' => $validated['name'],
                'code' => $validated['code'],
                'discount' => $validated['discount'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'is_active' => $request->boolean('is_active'),
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->checkAdmin();

        $promotion = DB::table('promotions')
            ->where('id', $id)
            ->first();

        abort_if(!$promotion, 404, 'Promo tidak ditemukan.');

        DB::table('promotions')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promo berhasil dihapus.');
    }
}