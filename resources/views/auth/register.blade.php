@extends('layouts.app')

@section('title', 'AgriLink - Register')

@section('content')
    <section class="py-12 md:py-20 px-4 md:px-10">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white dark:bg-background-dark rounded-xl shadow-lg p-8 md:p-12">
                <div class="text-center mb-8">
                    <h1 class="text-3xl md:text-4xl font-bold text-primary-dark dark:text-primary mb-2">Create Your Account
                    </h1>
                    <p class="text-text-light/80 dark:text-text-dark/80">Join our community of farmers and buyers.</p>
                </div>

                <form class="space-y-6" id="registrationForm" method="POST" action="{{ route('register') }}"
                    enctype="multipart/form-data">
                    @csrf
                    @if ($errors->any())
                        <div class="mb-4 rounded-md bg-red-50 p-4">
                            <p class="font-medium text-red-800">There were some problems with your input:</p>
                            <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-text-light dark:text-text-dark mb-2" for="name">Full
                            Name</label>
                        <input
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-background-light dark:bg-gray-800 focus:ring-primary focus:border-primary"
                            id="name" name="name" value="{{ old('name') }}" required type="text" />
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-text-light dark:text-text-dark mb-2" for="phone">Phone</label>
                        <input
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-background-light dark:bg-gray-800 focus:ring-primary focus:border-primary"
                            id="phone" name="phone" value="{{ old('phone') }}" required type="text" />
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-text-light dark:text-text-dark mb-2" for="address">Address</label>
                        <input
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-background-light dark:bg-gray-800 focus:ring-primary focus:border-primary"
                            id="address" name="address" value="{{ old('address') }}" required type="text" />
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-text-light dark:text-text-dark mb-2" for="language_preference">Language</label>
                        <select id="language_preference" name="language_preference" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-background-light dark:bg-gray-800 focus:ring-primary focus:border-primary">
                            <option value="en" {{ old('language_preference') === 'en' ? 'selected' : '' }}>English</option>
                            <option value="si" {{ old('language_preference') === 'si' ? 'selected' : '' }}>සිංහල</option>
                            <option value="ta" {{ old('language_preference') === 'ta' ? 'selected' : '' }}>தமிழ்</option>
                        </select>
                        @error('language_preference')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-text-light dark:text-text-dark mb-2" for="profile_photo">Profile Photo (optional)</label>
                        <div class="flex items-center gap-4">
                            <label for="profile_photo" class="inline-flex items-center gap-2 cursor-pointer rounded-md bg-white dark:bg-gray-800 px-3 py-2 border border-gray-300 dark:border-gray-600 hover:border-primary">
                                <svg class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a4 4 0 004 4h10a4 4 0 004-4V7M16 3v4M8 3v4"/></svg>
                                <span class="text-sm">Choose file</span>
                            </label>
                            <div class="flex-1">
                                <div id="profile_photo_name" class="text-sm text-gray-600 truncate">No file chosen</div>
                                <div id="profile_photo_preview" class="mt-2 hidden"><img src="" alt="Preview" class="h-24 rounded-md object-cover" /></div>
                            </div>
                        </div>
                        <input id="profile_photo" name="profile_photo" type="file" accept="image/*" class="sr-only" />
                        <p class="text-xs text-gray-500 mt-1">Accepted: PNG, JPG. Max size: 5 MB.</p>
                        <p class="mt-1 text-sm text-red-600" id="profile_photo_error">@error('profile_photo'){{ $message }}@enderror</p>
                        @if ($errors->has('files'))
                            <p class="mt-1 text-sm text-red-600">{{ $errors->first('files') }}</p>
                        @endif
                        <!-- Live size info / errors -->
                        <div id="files_total_info" class="text-xs text-gray-500 mt-1">Total selected: 0 KB</div>
                        <p id="files_total_error" class="mt-1 text-sm text-red-600 hidden"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-text-light dark:text-text-dark mb-2" for="email">Email
                            Address</label>
                        <input
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-background-light dark:bg-gray-800 focus:ring-primary focus:border-primary"
                            id="email" name="email" value="{{ old('email') }}" required type="email" />
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-text-light dark:text-text-dark mb-2"
                            for="password">Password</label>
                        <input
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-background-light dark:bg-gray-800 focus:ring-primary focus:border-primary"
                            id="password" name="password" required type="password" />
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-text-light dark:text-text-dark mb-2"
                            for="password_confirmation">Confirm Password</label>
                        <input
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-background-light dark:bg-gray-800 focus:ring-primary focus:border-primary"
                            id="password_confirmation" name="password_confirmation" required type="password" />
                        @error('password_confirmation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <span class="block text-sm font-medium text-text-light dark:text-text-dark mb-2">Select Your
                            Role</span>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label
                                class="flex items-center p-4 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:border-primary dark:hover:border-primary transition-colors">
                                <input class="form-radio text-primary focus:ring-primary" name="role"
                                    onchange="toggleKycUpload(this.value === 'farmer')" type="radio" value="farmer" {{ old('role') === 'farmer' ? 'checked' : '' }} />
                                <span class="ml-3 font-medium">Farmer</span>
                            </label>

                            <label
                                class="flex items-center p-4 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:border-primary dark:hover:border-primary transition-colors">
                                <input class="form-radio text-primary focus:ring-primary" name="role"
                                    onchange="toggleKycUpload(this.value === 'farmer')" type="radio" value="buyer" {{ old('role', 'buyer') === 'buyer' ? 'checked' : '' }} />
                                <span class="ml-3 font-medium">Buyer</span>
                            </label>
                        </div>
                    </div>

                    <div class="hidden" id="kycSection">
                        <!-- Buyer KYC upload -->
                        <div id="buyerKyc" class="space-y-4">
                            <label class="block text-sm font-medium text-text-light dark:text-text-dark mb-2" for="kyc">KYC
                                Document Upload</label>
                            <div
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-md">
                                    <div class="space-y-1 text-center w-full">
                                        <svg aria-hidden="true" class="mx-auto h-12 w-12 text-gray-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 48 48">
                                            <path
                                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                        </svg>

                                        <div class="flex items-center justify-center gap-3">
                                            <label
                                                    class="relative cursor-pointer bg-white dark:bg-background-dark rounded-md font-medium text-primary hover:text-primary-dark focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary px-3 py-2"
                                                    for="file-upload-kyc">
                                                    <span>Upload a file</span>
                                                    <input class="sr-only" id="file-upload-kyc" name="kyc" type="file" accept=".png,.jpg,.jpeg,.pdf" data-max-kb="20480" />
                                                </label>
                                                <div id="kyc_filename" class="text-sm text-gray-600 truncate">No file chosen</div>
                                                <p id="file-upload-kyc_error" class="mt-1 text-sm text-red-600">@error('kyc'){{ $message }}@enderror</p>
                                        </div>
                                        @error('kyc')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror

                            <p class="text-xs text-gray-500">PNG, JPG, PDF up to 20MB</p>
                                    </div>
                                </div>
                        </div>

                        <!-- Farmer KYC upload (ID, proof_of_address, optional farm_ownership) -->
                        <div id="farmerKyc" class="space-y-4 hidden">
                            <div>
                                <label class="block text-sm font-medium text-text-light dark:text-text-dark mb-2" for="id_document">ID Document</label>
                                <div class="flex items-center gap-4">
                                    <label for="id_document" class="inline-flex items-center gap-2 cursor-pointer rounded-md bg-white dark:bg-gray-800 px-3 py-2 border border-gray-300 dark:border-gray-600 hover:border-primary">
                                        <span class="text-sm">Choose file</span>
                                    </label>
                                    <div class="flex-1">
                                        <div id="id_document_name" class="text-sm text-gray-600 truncate">No file chosen</div>
                                    </div>
                                </div>
                                <input id="id_document" name="id_document" type="file" class="sr-only" accept=".png,.jpg,.jpeg,.pdf" data-max-kb="20480" />
                                @error('id_document')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p id="id_document_error" class="mt-1 text-sm text-red-600"></p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-light dark:text-text-dark mb-2" for="proof_of_address">Proof of Address</label>
                                <div class="flex items-center gap-4">
                                    <label for="proof_of_address" class="inline-flex items-center gap-2 cursor-pointer rounded-md bg-white dark:bg-gray-800 px-3 py-2 border border-gray-300 dark:border-gray-600 hover:border-primary">
                                        <span class="text-sm">Choose file</span>
                                    </label>
                                    <div class="flex-1">
                                        <div id="proof_of_address_name" class="text-sm text-gray-600 truncate">No file chosen</div>
                                    </div>
                                </div>
                                <input id="proof_of_address" name="proof_of_address" type="file" class="sr-only" accept=".png,.jpg,.jpeg,.pdf" data-max-kb="20480" />
                                @error('proof_of_address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p id="proof_of_address_error" class="mt-1 text-sm text-red-600"></p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-text-light dark:text-text-dark mb-2" for="farm_ownership">Farm Ownership (optional)</label>
                                <div class="flex items-center gap-4">
                                    <label for="farm_ownership" class="inline-flex items-center gap-2 cursor-pointer rounded-md bg-white dark:bg-gray-800 px-3 py-2 border border-gray-300 dark:border-gray-600 hover:border-primary">
                                        <span class="text-sm">Choose file</span>
                                    </label>
                                    <div class="flex-1">
                                        <div id="farm_ownership_name" class="text-sm text-gray-600 truncate">No file chosen</div>
                                    </div>
                                </div>
                                <input id="farm_ownership" name="farm_ownership" type="file" class="sr-only" accept=".png,.jpg,.jpeg,.pdf" data-max-kb="20480" />
                                @error('farm_ownership')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p id="farm_ownership_error" class="mt-1 text-sm text-red-600"></p>
                            </div>
                        </div>
                    </div>

                    <button
                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
                        type="submit">Register</button>

                    <p class="text-center text-sm text-text-light/80 dark:text-text-dark/80">Already have an account? <a
                            class="font-medium text-primary hover:text-primary-dark" href="#">Log in</a></p>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function toggleKycUpload(isFarmer) {
            const kycSection = document.getElementById('kycSection');
            const buyerKyc = document.getElementById('buyerKyc');
            const farmerKyc = document.getElementById('farmerKyc');
            if (isFarmer) {
                kycSection.classList.remove('hidden');
                buyerKyc.classList.add('hidden');
                farmerKyc.classList.remove('hidden');
            } else {
                kycSection.classList.remove('hidden');
                buyerKyc.classList.remove('hidden');
                farmerKyc.classList.add('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const oldRole = @json(old('role', 'buyer'));
            toggleKycUpload(oldRole === 'farmer');
        });
        
        // File input helpers
        function setFileName(inputId, displayId, previewSelector, maxKb) {
            const input = document.getElementById(inputId);
            const display = document.getElementById(displayId);
            const preview = previewSelector ? document.querySelector(previewSelector) : null;
            const errorEl = document.getElementById(inputId + '_error');

                if (!input) return;
            input.dataset.maxKb = maxKb || '';
            input.addEventListener('change', function () {
                const file = input.files && input.files[0];
                if (!file) {
                    display.textContent = 'No file chosen';
                    if (preview) preview.classList.add('hidden');
                    if (errorEl) errorEl.textContent = '';
                    return;
                }
                const kb = Math.round(file.size / 1024);
                display.textContent = file.name + ' (' + kb + 'KB)';

                if (maxKb && kb > maxKb) {
                    if (errorEl) errorEl.textContent = 'File is too large. Max ' + Math.round(maxKb/1024) + ' MB allowed.';
                    input.value = '';
                    if (preview) preview.classList.add('hidden');
                    return;
                } else {
                    if (errorEl) errorEl.textContent = '';
                }

                // re-validate totals whenever a file is changed
                validateTotals();

                // show image preview
                if (preview && file.type.startsWith('image/')) {
                    const img = preview.querySelector('img');
                    img.src = URL.createObjectURL(file);
                    preview.classList.remove('hidden');
                } else if (preview) {
                    preview.classList.add('hidden');
                }
            });
        }

        // initialize file inputs (limits in KB)
        // profile_photo: 5 MB (5120 KB)
        // others: 20 MB (20480 KB)
        setFileName('profile_photo','profile_photo_name','#profile_photo_preview', 5120);
        setFileName('file-upload-kyc','kyc_filename', null, 20480);
        setFileName('id_document','id_document_name', null, 20480);
        setFileName('proof_of_address','proof_of_address_name', null, 20480);
        setFileName('farm_ownership','farm_ownership_name', null, 20480);

        // live validation helpers: set dataset and validate totals
        function humanFileSize(bytes) {
            if (bytes === 0) return '0 B';
            const thresh = 1024;
            if (Math.abs(bytes) < thresh) return bytes + ' B';
            const units = ['KB','MB','GB','TB','PB','EB','ZB','YB'];
            let u = -1;
            do {
                bytes /= thresh;
                ++u;
            } while (Math.abs(bytes) >= thresh && u < units.length - 1);
            return bytes.toFixed(1) + ' ' + units[u];
        }

        function validateTotals() {
            const inputs = document.querySelectorAll('input[type=file]');
            let totalBytes = 0;
            let errorMessages = [];
            inputs.forEach(input => {
                if (!input.files || !input.files[0]) return;
                const file = input.files[0];
                totalBytes += file.size;
                const maxKb = parseInt(input.dataset.maxKb || '0', 10);
                if (maxKb && (file.size / 1024) > maxKb) {
                    const mb = Math.round(maxKb/1024);
                    const name = input.name || input.id || 'file';
                    errorMessages.push(`${name}: file too large (max ${mb} MB)`);
                }
            });

            const infoEl = document.getElementById('files_total_info');
            const errorEl = document.getElementById('files_total_error');
            const submitBtn = document.querySelector("#registrationForm button[type=submit]");

            infoEl.textContent = 'Total selected: ' + humanFileSize(totalBytes);

            // total limit (match client-side submit guard)
            const maxTotalBytes = 60 * 1024 * 1024; // 60 MB
            if (totalBytes > maxTotalBytes) {
                errorMessages.unshift('Total uploaded files size exceeds 60 MB.');
            }

            if (errorMessages.length) {
                errorEl.textContent = errorMessages.join('; ');
                errorEl.classList.remove('hidden');
                if (submitBtn) submitBtn.disabled = true;
                return false;
            } else {
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
                if (submitBtn) submitBtn.disabled = false;
                return true;
            }
        }

        // client-side pre-submit validation to prevent too-large posts
        document.getElementById('registrationForm').addEventListener('submit', function (e) {
            if (!validateTotals()) {
                e.preventDefault();
                // focus files area
                const err = document.getElementById('files_total_error');
                if (err) err.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
            return true;
        });

        // initial validation state
        document.addEventListener('DOMContentLoaded', function () {
            // run after init of oldRole
            setTimeout(validateTotals, 10);
        });
    </script>
@endpush