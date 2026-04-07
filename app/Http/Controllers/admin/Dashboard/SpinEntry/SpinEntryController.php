<?php

namespace App\Http\Controllers\Admin\Dashboard\SpinEntry;

use App\DataTables\Admin\SpinEntry\SpinEntryDataTable;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\SpinEntry;
use App\Models\SpinEntryReward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpinEntryController extends Controller
{
    public function index(SpinEntryDataTable $dataTable)
    {
        return $dataTable->render('admin.dashboard.SpinEntry.index');
    }

    public function create()
    {
        $coupons = Coupon::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expire_at')
                    ->orWhere('expire_at', '>', now());
            })
            ->get();

        return view('admin.dashboard.SpinEntry.create', compact('coupons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label'      => 'required|string|max:255',
            'color'      => 'required|string|max:50',
            'weight'     => 'required|integer|min:1|max:255',
            'rewards'    => 'required|array|min:1',
            'rewards.*.type' => 'required|in:coupon,discount,free_shipping',
            'rewards.*.coupon_id' => 'nullable|required_if:rewards.*.type,coupon|exists:coupons,id',
            'rewards.*.discount_value' => 'nullable|required_if:rewards.*.type,discount|numeric|min:0',
            'rewards.*.discount_type' => 'nullable|required_if:rewards.*.type,discount|in:fixed,percent',
            'is_active'  => 'boolean',
            'quantity'   => 'required|integer|min:1|max:1000',
        ]);

        DB::beginTransaction();
        try {
            $quantity = $validated['quantity'];
            unset($validated['quantity']);
            $rewards = $validated['rewards'];
            unset($validated['rewards']);

            for ($i = 0; $i < $quantity; $i++) {
                $spin = SpinEntry::create($validated);

                foreach ($rewards as $reward) {
                    // Validation for percent discount
                    if ($reward['type'] === 'discount' && $reward['discount_type'] === 'percent' && $reward['discount_value'] > 100) {
                        throw new \Exception('قيمة الخصم بالنسبة المئوية يجب أن تكون أقل من أو تساوي 100');
                    }

                    $spin->rewards()->create($reward);
                }
            }

            DB::commit();
            return redirect()
                ->route('admin.spin_entries.index')
                ->with('success', "تم إضافة {$quantity} مكون بنجاح");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء إضافة المكونات: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $entry = SpinEntry::with('rewards')->findOrFail($id);

        if ($entry->user_id) {
            return redirect()
                ->route('admin.spin_entries.index')
                ->with('error', 'لا يمكن تعديل مكون مخصص لمستخدم');
        }

        $coupons = Coupon::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expire_at')
                    ->orWhere('expire_at', '>', now());
            })
            ->get();

        return view('admin.dashboard.SpinEntry.edit', compact('entry', 'coupons'));
    }

    public function update(Request $request, $id)
    {
        $entry = SpinEntry::findOrFail($id);

        if ($entry->user_id) {
            return redirect()
                ->route('admin.spin_entries.index')
                ->with('error', 'لا يمكن تعديل مكون مخصص لمستخدم');
        }

        $validated = $request->validate([
            'label'      => 'required|string|max:255',
            'color'      => 'required|string|max:50',
            'weight'     => 'required|integer|min:1|max:255',
            'rewards'    => 'required|array|min:1',
            'rewards.*.type' => 'required|in:coupon,discount,free_shipping',
            'rewards.*.coupon_id' => 'nullable|required_if:rewards.*.type,coupon|exists:coupons,id',
            'rewards.*.discount_value' => 'nullable|required_if:rewards.*.type,discount|numeric|min:0',
            'rewards.*.discount_type' => 'nullable|required_if:rewards.*.type,discount|in:fixed,percent',
            'is_active'  => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            $entry->update([
                'label' => $validated['label'],
                'color' => $validated['color'],
                'weight' => $validated['weight'],
                'is_active' => $validated['is_active'] ?? true,
            ]);

            // حذف المكافآت القديمة ثم إضافة الجديدة
            $entry->rewards()->delete();
            foreach ($validated['rewards'] as $reward) {
                if ($reward['type'] === 'discount' && $reward['discount_type'] === 'percent' && $reward['discount_value'] > 100) {
                    throw new \Exception('قيمة الخصم بالنسبة المئوية يجب أن تكون أقل من أو تساوي 100');
                }
                $entry->rewards()->create($reward);
            }

            DB::commit();
            return redirect()
                ->route('admin.spin_entries.index')
                ->with('success', 'تم تعديل المكون بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تعديل المكون: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $entry = SpinEntry::findOrFail($id);

        if ($entry->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف مكون مخصص لمستخدم',
            ], 422);
        }

        $entry->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المكون بنجاح',
        ]);
    }

    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'exists:spin_entries,id',
        ]);

        $assignedCount = SpinEntry::whereIn('id', $request->ids)
            ->whereNotNull('user_id')
            ->count();

        if ($assignedCount > 0) {
            return response()->json([
                'success' => false,
                'message' => "يوجد {$assignedCount} مكون مخصص لمستخدمين لا يمكن حذفها",
            ], 422);
        }

        $deletedCount = SpinEntry::whereIn('id', $request->ids)->delete();

        return response()->json([
            'success' => true,
            'message' => "تم حذف {$deletedCount} مكون بنجاح",
        ]);
    }

    public function toggleStatus($id)
    {
        $entry = SpinEntry::findOrFail($id);

        $entry->update([
            'is_active' => !$entry->is_active,
        ]);

        $status = $entry->is_active ? 'تفعيل' : 'إلغاء تفعيل';

        return response()->json([
            'success'   => true,
            'message'   => "تم {$status} المكون بنجاح",
            'is_active' => $entry->is_active,
        ]);
    }

    public function duplicate($id)
    {
        $entry = SpinEntry::with('rewards')->findOrFail($id);

        if ($entry->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن نسخ مكون مخصص لمستخدم',
            ], 422);
        }

        DB::beginTransaction();
        try {
            $newEntry = $entry->replicate();
            $newEntry->label = $entry->label . ' (نسخة)';
            $newEntry->user_id = null;
            $newEntry->is_used = false;
            $newEntry->save();

            foreach ($entry->rewards as $reward) {
                $newEntry->rewards()->create($reward->toArray());
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'تم نسخ المكون بنجاح',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء النسخ: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function userRewards()
    {
        $rewards = SpinEntry::whereNotNull('user_id')
            ->with(['user', 'rewards.coupon'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.dashboard.SpinEntry.user-rewards', compact('rewards'));
    }

    public function stats()
    {
        $stats = [
            'total_entries'      => SpinEntry::count(),
            'available_entries'  => SpinEntry::whereNull('user_id')->where('is_active', true)->count(),
            'assigned_entries'   => SpinEntry::whereNotNull('user_id')->count(),
            'used_rewards'       => SpinEntry::where('is_used', true)->count(),
            'unused_rewards'     => SpinEntry::whereNotNull('user_id')->where('is_used', false)->count(),
            'active_entries'     => SpinEntry::where('is_active', true)->count(),
            'inactive_entries'   => SpinEntry::where('is_active', false)->count(),
            'by_reward_type'     => SpinEntryReward::selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type')
                ->toArray(),
        ];

        return response()->json([
            'success' => true,
            'stats'   => $stats,
        ]);
    }
}
