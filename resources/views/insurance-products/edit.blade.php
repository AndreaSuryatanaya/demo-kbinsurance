<x-app-layout>
    <x-slot name="header">
    <h2 class="text-xl font-semibold text-gray-800">
        Edit Insurance Product
    </h2>
    </x-slot>   

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">

            <div class="rounded-lg bg-white p-6 shadow-sm">

                <h2 class="mb-6 text-xl font-semibold">
                    Product Information
                </h2>

                <form
                    action="{{ route('insurance-products.update', $product->id) }}"
                    method="POST"
                    class="space-y-6"
                >
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        {{-- Product Code --}}
                        <div>
                            <x-input-label
                                for="code"
                                value="Product Code"
                            />

                            <x-text-input
                                id="code"
                                name="code"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('code', $product->code)"
                                placeholder="INS-002"
                                required
                            />

                            <x-input-error
                                :messages="$errors->get('code')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Product Name --}}
                        <div>
                            <x-input-label
                                for="name"
                                value="Product Name"
                            />

                            <x-text-input
                                id="name"
                                name="name"
                                type="text"
                                class="mt-1 block w-full"
:value="old('name', $product->name)"
                                required
                            />

                            <x-input-error
                                :messages="$errors->get('name')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Category --}}
                        <div>
                            <x-input-label
                                for="category"
                                value="Category"
                            />

                            <select
                                    id="category"
                                    name="category"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                    required
                                >
                                    <option value="">Select Category</option>

                                    @foreach (['Motor Vehicle', 'Property', 'Marine Cargo', 'Travel', 'Personal Accident'] as $category)
                                        <option
                                            value="{{ $category }}"
                                            @selected(old('category', $product->category) === $category)
                                        >
                                            {{ $category }}
                                        </option>
                                    @endforeach
                                </select>

                            <x-input-error
                                :messages="$errors->get('category')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Premium --}}
                        <div>
                            <x-input-label
                                for="premium"
                                value="Annual Premium (IDR)"
                            />

                            <x-text-input
                                id="premium"
                                name="premium"
                                type="number"
                                min="0"
                                step="0.01"
                                class="mt-1 block w-full"
                                :value="old('premium', $product->premium)"
                                required
                            />

                            <x-input-error
                                :messages="$errors->get('premium')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Coverage Amount --}}
                        <div>
                            <x-input-label
                                for="coverage_amount"
                                value="Coverage Amount (IDR)"
                            />

                            <x-text-input
                                id="coverage_amount"
                                name="coverage_amount"
                                type="number"
                                min="0"
                                step="0.01"
                                class="mt-1 block w-full"
                                :value="old('coverage_amount', $product->coverage_amount)"
                                required
                            />

                            <x-input-error
                                :messages="$errors->get('coverage_amount')"
                                class="mt-2"
                            />
                        </div>

                        {{-- Status --}}
                        <div>
                            <x-input-label
                                for="is_active"
                                value="Status"
                            />

                            <select
                                    id="is_active"
                                    name="is_active"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                >
                                    <option
                                        value="1"
                                        @selected(old('is_active', $product->is_active) == 1)
                                    >
                                        Active
                                    </option>

                                    <option
                                        value="0"
                                        @selected(old('is_active', $product->is_active) == 0)
                                    >
                                        Inactive
                                    </option>
                                </select>

                            <x-input-error
                                :messages="$errors->get('is_active')"
                                class="mt-2"
                            />
                        </div>

                    </div>

                    {{-- Description --}}
                    <div>
                        <x-input-label
                            for="description"
                            value="Description"
                        />

                        <textarea
                                id="description"
                                name="description"
                                rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            >{{ old('description', $product->description) }}</textarea>

                        <x-input-error
                            :messages="$errors->get('description')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Form Actions --}}
                    <div class="flex justify-end gap-3">

                        <a
                            href="{{ route('insurance-products.index') }}"
                            class="rounded-md border px-4 py-2 text-sm"
                        >
                            Cancel
                        </a>

                      <x-primary-button>
                            Update Product
                        </x-primary-button>

                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>