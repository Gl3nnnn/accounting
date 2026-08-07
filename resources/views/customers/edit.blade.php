@extends('layouts.default')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    <!-- Breadcrumb & Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-sm text-slate-400">
            <a href="{{ url('/customers') }}" class="hover:text-white transition">Customers</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-slate-200">Edit Customer</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Edit Customer: {{ $customer->company }}</h1>
        <p class="text-sm text-slate-400">Update customer settings and manage contact persons list.</p>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Edit Form (2/3 width) -->
        <div class="lg:col-span-2 space-y-6">
            <form method="POST" action="{{ url('/customers/' . $customer->id) }}" class="bg-slate-900/60 border border-slate-800 rounded-xl p-6 shadow-xl space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <h3 class="text-lg font-semibold text-white">General Information</h3>
                    <p class="text-xs text-slate-400">Core company and billing information.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Customer No -->
                    <div class="space-y-2">
                        <label for="code_customer_h" class="block text-sm font-semibold text-slate-200">Customer Code</label>
                        <input type="text" name="code_customer_h" id="code_customer_h" value="{{ old('code_customer_h', $customer->code_customer_h) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 px-4 py-2.5 outline-none transition" required>
                    </div>

                    <!-- Company -->
                    <div class="space-y-2">
                        <label for="company" class="block text-sm font-semibold text-slate-200">Company Name</label>
                        <input type="text" name="company" id="company" value="{{ old('company', $customer->company) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 px-4 py-2.5 outline-none transition" required>
                    </div>

                    <!-- Owner -->
                    <div class="space-y-2">
                        <label for="owner" class="block text-sm font-semibold text-slate-200">Owner</label>
                        <input type="text" name="owner" id="owner" value="{{ old('owner', $customer->owner) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                    </div>

                    <!-- TIN -->
                    <div class="space-y-2">
                        <label for="tin_no" class="block text-sm font-semibold text-slate-200">TIN</label>
                        <input type="text" name="tin_no" id="tin_no" value="{{ old('tin_no', $customer->tin_no) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                    </div>

                    <!-- Email -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-semibold text-slate-200">Billing Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $customer->email) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                    </div>

                    <!-- Website -->
                    <div class="space-y-2">
                        <label for="website" class="block text-sm font-semibold text-slate-200">Website</label>
                        <input type="text" name="website" id="website" value="{{ old('website', $customer->website) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                    </div>

                    <!-- Phone -->
                    <div class="space-y-2">
                        <label for="contact_nos" class="block text-sm font-semibold text-slate-200">Contact Nos</label>
                        <input type="text" name="contact_nos" id="contact_nos" value="{{ old('contact_nos', $customer->contact_nos) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                    </div>

                    <!-- Active -->
                    <div class="space-y-2">
                        <label for="active" class="block text-sm font-semibold text-slate-200">Active Status</label>
                        <select name="active" id="active" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition" required>
                            <option value="Y" {{ old('active', $customer->active) === 'Y' ? 'selected' : '' }}>Active</option>
                            <option value="N" {{ old('active', $customer->active) === 'N' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <!-- Terms -->
                    <div class="space-y-2">
                        <label for="terms" class="block text-sm font-semibold text-slate-200">Terms (Days)</label>
                        <input type="number" name="terms" id="terms" value="{{ old('terms', $customer->terms) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition" required>
                    </div>

                    <!-- Wtax Multiplier -->
                    <div class="space-y-2">
                        <label for="wtax_mult" class="block text-sm font-semibold text-slate-200">WHT Tax Multiplier</label>
                        <input type="text" name="wtax_mult" id="wtax_mult" value="{{ old('wtax_mult', $customer->wtax_mult) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition" required>
                    </div>

                    <!-- Address -->
                    <div class="sm:col-span-2 space-y-2">
                        <label for="address" class="block text-sm font-semibold text-slate-200">Address</label>
                        <textarea name="address" id="address" rows="3" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition" required>{{ old('address', $customer->address) }}</textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-850">
                    <a href="{{ url('/customers') }}" class="px-4 py-2.5 rounded-xl border border-slate-800 text-slate-400 hover:text-slate-200 transition text-sm font-semibold">
                        Cancel
                    </a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm transition shadow-lg shadow-indigo-600/10">
                        Update Customer
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: Contact Persons List (1/3 width) -->
        <div class="space-y-6">
            <div class="bg-slate-900/60 border border-slate-800 rounded-xl p-5 shadow-xl space-y-5">
                <div>
                    <h3 class="text-base font-semibold text-white">Contact Persons</h3>
                    <p class="text-xs text-slate-400">Individuals linked to this company profile.</p>
                </div>

                <!-- Contact List -->
                <div class="space-y-3">
                    @forelse($customer->contacts as $contact)
                        <div class="p-3 rounded-lg border border-slate-800 bg-slate-950/40 relative group">
                            <div class="font-bold text-sm text-slate-100">{{ $contact->fname }} {{ $contact->lname }}</div>
                            <div class="text-xs text-indigo-400">{{ $contact->position ?? 'No Position Title' }}</div>
                            <div class="text-xs text-slate-400 mt-1 flex flex-col gap-0.5">
                                <span>📞 {{ $contact->contact_nos_d }}</span>
                                @if($contact->email_d)
                                    <span>✉️ {{ $contact->email_d }}</span>
                                @endif
                            </div>
                            
                            <!-- Delete Contact Form -->
                            <form method="POST" action="{{ url('/customers/contacts/' . $contact->id) }}" onsubmit="return confirm('Remove contact person?');" class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition duration-150">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-slate-500 hover:text-rose-400 transition" title="Delete contact">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-6 text-sm text-slate-500">
                            No contact persons added.
                        </div>
                    @endforelse
                </div>

                <hr class="border-slate-800">

                <!-- Add Contact Form -->
                <form method="POST" action="{{ url('/customers/' . $customer->id . '/contacts') }}" class="space-y-4">
                    @csrf
                    <div>
                        <h4 class="text-sm font-semibold text-slate-200">Add New Contact</h4>
                    </div>

                    <div class="space-y-3">
                        <div class="grid grid-cols-2 gap-3">
                            <input type="text" name="fname" placeholder="First Name" class="w-full text-xs rounded-lg bg-slate-950 border border-slate-800 text-slate-200 placeholder-slate-650 p-2.5 outline-none transition" required>
                            <input type="text" name="lname" placeholder="Last Name" class="w-full text-xs rounded-lg bg-slate-950 border border-slate-800 text-slate-200 placeholder-slate-650 p-2.5 outline-none transition" required>
                        </div>
                        <input type="text" name="position" placeholder="Position (e.g. Accountant)" class="w-full text-xs rounded-lg bg-slate-950 border border-slate-800 text-slate-200 placeholder-slate-650 p-2.5 outline-none transition">
                        <input type="text" name="contact_nos_d" placeholder="Phone Number" class="w-full text-xs rounded-lg bg-slate-950 border border-slate-800 text-slate-200 placeholder-slate-650 p-2.5 outline-none transition" required>
                        <input type="email" name="email_d" placeholder="Email Address" class="w-full text-xs rounded-lg bg-slate-950 border border-slate-800 text-slate-200 placeholder-slate-650 p-2.5 outline-none transition">
                        <input type="hidden" name="address_d" value="{{ $customer->address }}">
                        
                        <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs rounded-lg shadow-md transition">
                            Add Contact Person
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
