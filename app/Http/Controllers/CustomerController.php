<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerContact;
use Illuminate\Http\Request;
use App\Support\SortsIndex;
use Illuminate\Support\Facades\DB;
use App\Traits\ExportsCsv;

class CustomerController extends Controller
{
    use ExportsCsv;

    public function index(Request $request)
    {
        $query = Customer::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'company');

        if (!empty($searchText)) {
            $allowedFields = ['company', 'code_customer_h', 'owner', 'email', 'website', 'contact_nos'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('company', 'LIKE', '%' . $searchText . '%');
            }
        }

        SortsIndex::apply($query, $request, [
            'code_customer_h' => 'code_customer_h',
            'company' => 'company',
            'address' => 'address',
            'contact_info' => 'contact_nos',
            'active' => 'active',
            'last_update' => 'last_update',
        ], 'last_update');

        $customers = $query->paginate(20)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_customer_h' => 'required|string|max:20|unique:customer_h,code_customer_h',
            'company' => 'required|string|max:100',
            'address' => 'required|string',
            'owner' => 'nullable|string',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|string|max:100',
            'contact_nos' => 'nullable|string',
            'tin_no' => 'nullable|string|max:20',
            'terms' => 'required|integer|min:0',
            'wtax_mult' => 'required|string|max:15',
            'active' => 'required|in:Y,N',
            // Contact person fields (optional)
            'contact_fname' => 'nullable|string|max:20',
            'contact_lname' => 'nullable|string|max:20',
            'contact_phone' => 'nullable|string',
            'contact_email' => 'nullable|email',
            'contact_position' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $customer = Customer::create([
                'code_customer_h' => $validated['code_customer_h'],
                'company' => $validated['company'],
                'address' => $validated['address'],
                'owner' => $validated['owner'] ?? null,
                'email' => $validated['email'] ?? null,
                'website' => $validated['website'] ?? null,
                'contact_nos' => $validated['contact_nos'] ?? null,
                'tin_no' => $validated['tin_no'] ?? null,
                'terms' => $validated['terms'],
                'wtax_mult' => $validated['wtax_mult'],
                'active' => $validated['active'],
                'updated_by' => $request->user()->id,
                'last_update' => now()->format('Y-m-d H:i:s'),
            ]);

            // Add contact person if provided
            if (!empty($validated['contact_fname']) && !empty($validated['contact_lname'])) {
                CustomerContact::create([
                    'fname' => $validated['contact_fname'],
                    'lname' => $validated['contact_lname'],
                    'contact_nos_d' => $validated['contact_phone'] ?? '',
                    'email_d' => $validated['contact_email'] ?? null,
                    'position' => $validated['contact_position'] ?? null,
                    'address_d' => $validated['address'],
                    'customer_h_id' => $customer->id,
                ]);
            }
        });

        return redirect('/customers')->with('success', 'Customer created successfully.');
    }

    public function edit(string $id)
    {
        $customer = Customer::with('contacts')->findOrFail($id);
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, string $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'code_customer_h' => 'required|string|max:20|unique:customer_h,code_customer_h,' . $id,
            'company' => 'required|string|max:100',
            'address' => 'required|string',
            'owner' => 'nullable|string',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|string|max:100',
            'contact_nos' => 'nullable|string',
            'tin_no' => 'nullable|string|max:20',
            'terms' => 'required|integer|min:0',
            'wtax_mult' => 'required|string|max:15',
            'active' => 'required|in:Y,N',
        ]);

        $customer->update([
            'code_customer_h' => $validated['code_customer_h'],
            'company' => $validated['company'],
            'address' => $validated['address'],
            'owner' => $validated['owner'] ?? null,
            'email' => $validated['email'] ?? null,
            'website' => $validated['website'] ?? null,
            'contact_nos' => $validated['contact_nos'] ?? null,
            'tin_no' => $validated['tin_no'] ?? null,
            'terms' => $validated['terms'],
            'wtax_mult' => $validated['wtax_mult'],
            'active' => $validated['active'],
            'updated_by' => $request->user()->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        return redirect('/customers')->with('success', 'Customer updated successfully.');
    }

    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);

        // Delete contacts first
        $customer->contacts()->delete();
        $customer->delete();

        return redirect('/customers')->with('success', 'Customer deleted successfully.');
    }

    // Dynamic contact management endpoints
    public function storeContact(Request $request, string $customerId)
    {
        $validated = $request->validate([
            'fname' => 'required|string|max:20',
            'lname' => 'required|string|max:20',
            'position' => 'nullable|string|max:100',
            'contact_nos_d' => 'required|string',
            'email_d' => 'nullable|email|max:100',
            'address_d' => 'required|string',
        ]);

        $validated['customer_h_id'] = $customerId;
        CustomerContact::create($validated);

        return back()->with('success', 'Contact added successfully.');
    }

    public function destroyContact(string $contactId)
    {
        $contact = CustomerContact::findOrFail($contactId);
        $contact->delete();

        return back()->with('success', 'Contact deleted successfully.');
    }

    public function exportCsv()
    {
        $rows = Customer::orderBy('company')->get(['code_customer_h', 'company', 'address', 'owner', 'email', 'contact_nos', 'tin_no', 'active']);
        return $this->streamCsv($rows, ['Code', 'Company', 'Address', 'Owner', 'Email', 'Contacts', 'TIN', 'Active'], 'customers.csv');
    }
}
