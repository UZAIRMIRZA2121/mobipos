<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    public function index()
    {
        return view('customers.index');
    }

    public function apiIndex()
    {
        $customers = Customer::where('user_id', Auth::id())->get();
        return response()->json($customers);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => [
                'nullable',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('customers')->where(function ($query) {
                    return $query->where('user_id', Auth::id());
                })
            ],
            'address' => 'nullable|string',
            'cnic_number' => [
                'nullable',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('customers')->where(function ($query) {
                    return $query->where('user_id', Auth::id());
                })
            ],
            'photo' => 'nullable|image|max:2048',
            'cnic_front' => 'nullable|image|max:2048',
            'cnic_back' => 'nullable|image|max:2048',
            'agreements_images.*' => 'nullable|image|max:2048',
        ], [
            'phone.unique' => 'This phone number already exists.',
            'cnic_number.unique' => 'This CNIC already exists.',
        ]);

        $validated['user_id'] = Auth::id();

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('customers', 'public');
        }
        if ($request->hasFile('cnic_front')) {
            $validated['cnic_front'] = $request->file('cnic_front')->store('cnic', 'public');
        }
        if ($request->hasFile('cnic_back')) {
            $validated['cnic_back'] = $request->file('cnic_back')->store('cnic', 'public');
        }

        $agreementsImages = [];
        if ($request->hasFile('agreements_images')) {
            foreach ($request->file('agreements_images') as $image) {
                $agreementsImages[] = $image->store('agreements', 'public');
            }
        }
        $validated['agreements_images'] = $agreementsImages;

        $customer = Customer::create($validated);

        return response()->json($customer, 201);
    }

    public function update(Request $request, Customer $customer)
    {
        if ($customer->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => [
                'nullable',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('customers')->where(function ($query) {
                    return $query->where('user_id', Auth::id());
                })->ignore($customer->id)
            ],
            'address' => 'nullable|string',
            'cnic_number' => [
                'nullable',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('customers')->where(function ($query) {
                    return $query->where('user_id', Auth::id());
                })->ignore($customer->id)
            ],
            'photo' => 'nullable|image|max:2048',
            'cnic_front' => 'nullable|image|max:2048',
            'cnic_back' => 'nullable|image|max:2048',
            'agreements_images.*' => 'nullable|image|max:2048',
        ], [
            'phone.unique' => 'This phone number already exists.',
            'cnic_number.unique' => 'This CNIC already exists.',
        ]);

        if ($request->hasFile('photo')) {
            if ($customer->photo) {
                Storage::disk('public')->delete($customer->photo);
            }
            $validated['photo'] = $request->file('photo')->store('customers', 'public');
        }

        if ($request->hasFile('cnic_front')) {
            if ($customer->cnic_front) {
                Storage::disk('public')->delete($customer->cnic_front);
            }
            $validated['cnic_front'] = $request->file('cnic_front')->store('cnic', 'public');
        }

        if ($request->hasFile('cnic_back')) {
            if ($customer->cnic_back) {
                Storage::disk('public')->delete($customer->cnic_back);
            }
            $validated['cnic_back'] = $request->file('cnic_back')->store('cnic', 'public');
        }

        $agreementsImages = $customer->agreements_images ?? [];
        if ($request->hasFile('agreements_images')) {
            foreach ($request->file('agreements_images') as $image) {
                $agreementsImages[] = $image->store('agreements', 'public');
            }
        }
        $validated['agreements_images'] = $agreementsImages;

        $customer->update($validated);

        return response()->json($customer);
    }

    public function destroy(Customer $customer)
    {
        if ($customer->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Check for active installments
        $activeInstallments = \App\Models\Installment::where('customer_id', $customer->id)
            ->where('status', '!=', 'Completed')
            ->exists();

        if ($activeInstallments) {
            return response()->json(['message' => 'Cannot delete customer because they have an active installment. Please clear or complete the installment first.'], 422);
        }

        // Check for outstanding balance
        $balance = $customer->balance;
        if (abs($balance) > 0.01) {
            return response()->json(['message' => 'Cannot delete customer because they have an outstanding balance (PKR ' . number_format($balance, 2) . '). Please settle the account first.'], 422);
        }

        if ($customer->photo) {
            Storage::disk('public')->delete($customer->photo);
        }
        if ($customer->cnic_front) {
            Storage::disk('public')->delete($customer->cnic_front);
        }
        if ($customer->cnic_back) {
            Storage::disk('public')->delete($customer->cnic_back);
        }
        
        if (!empty($customer->agreements_images)) {
            foreach ($customer->agreements_images as $img) {
                Storage::disk('public')->delete($img);
            }
        }

        $customer->delete();

        return response()->json(['message' => 'Customer deleted successfully']);
    }

    public function deleteAgreementImage(Customer $customer, $index)
    {
        if ($customer->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $images = $customer->agreements_images ?? [];
        if (isset($images[$index])) {
            Storage::disk('public')->delete($images[$index]);
            unset($images[$index]);
            $customer->update(['agreements_images' => array_values($images)]);
        }

        return response()->json($customer);
    }

    public function deleteCnicImage(Customer $customer, $type)
    {
        if ($customer->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($type === 'front' && $customer->cnic_front) {
            Storage::disk('public')->delete($customer->cnic_front);
            $customer->update(['cnic_front' => null]);
        } elseif ($type === 'back' && $customer->cnic_back) {
            Storage::disk('public')->delete($customer->cnic_back);
            $customer->update(['cnic_back' => null]);
        } elseif ($type === 'photo' && $customer->photo) {
            Storage::disk('public')->delete($customer->photo);
            $customer->update(['photo' => null]);
        }

        return response()->json($customer);
    }
}
