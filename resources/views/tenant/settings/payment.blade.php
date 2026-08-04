@extends('layouts.tenant')

@section('header_title', 'Payment Settings')

@section('content')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if (session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('tenant.settings.payment.update') }}">
                        @csrf
                        
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Razorpay Configuration</h3>
                            <p class="text-sm text-gray-500 mb-4">Configure your Razorpay API credentials to accept payments at your POS.</p>
                            
                            <div class="mb-4">
                                <label for="razorpay_mode" class="block text-sm font-medium text-gray-700">Payment Mode</label>
                                <select id="razorpay_mode" name="razorpay_mode" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="testing" {{ old('razorpay_mode', $tenant->razorpay_mode ?? 'testing') == 'testing' ? 'selected' : '' }}>Testing / Sandbox</option>
                                    <option value="production" {{ old('razorpay_mode', $tenant->razorpay_mode ?? 'testing') == 'production' ? 'selected' : '' }}>Production</option>
                                </select>
                                @error('razorpay_mode')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="razorpay_key_id" class="block text-sm font-medium text-gray-700">Razorpay Key ID</label>
                                <input type="text" name="razorpay_key_id" id="razorpay_key_id" value="{{ old('razorpay_key_id', $tenant->razorpay_key_id ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('razorpay_key_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="razorpay_key_secret" class="block text-sm font-medium text-gray-700">Razorpay Key Secret</label>
                                <input type="password" name="razorpay_key_secret" id="razorpay_key_secret" value="{{ old('razorpay_key_secret', $tenant->razorpay_key_secret ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <p class="mt-1 text-xs text-gray-500">Leave blank if you don't want to change it. For security reasons, this is masked.</p>
                                @error('razorpay_key_secret')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="btn btn-primary">
                                Save Settings
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
